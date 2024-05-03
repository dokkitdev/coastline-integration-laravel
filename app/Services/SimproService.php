<?php

namespace App\Services;

use App\ApiClients\ServiceConnectApiClient;
use App\ApiClients\SimproApiClient;
use App\Exceptions\BadResponseExceedsVariationLimitException;
use App\Exceptions\BadResponseException;
use App\Exceptions\BadResponseIncorrectSubcontractOrderId;
use App\Exceptions\BadResponseOrderDoesNotExist;
use App\Exceptions\EmptyAssetTypeException;
use App\Exceptions\BeforeLoggedJobDoesntExistException;
use App\Exceptions\UnknownCodeExternalIdException;
use App\Jobs\SendMailJob;
use App\Mails\CannonOrderDoesNotExistMail;
use App\Mails\CannonOrderExceedsVariationLimitMail;
use App\Mails\CP12AttachmentsMail;
use App\Mails\PostAuditAttachmentsEmail;
use App\Models\TransactionLog;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RonasIT\Support\Services\EntityService;
use Symfony\Component\HttpFoundation\Response;

/**
 * @property ServiceConnectApiClient $serviceConnectApiClient
 * @property TransactionLogService $transactionLogService
 * @property SimproApiClient $apiClient
 */
class SimproService extends EntityService
{
    const COMPLETED_STATUSES = [61, 145];
    const JOB_CANCELLED = 134;
    const CP12_JOB_STATUSES = [59, 61, 145, 163, 181, 185];
    const WORK_COMPLETED_STATUSES = [56, 137, 142, 144, 147, 148, 150, 152, 158, 162, 171];
    const POST_AUDIT_REPORT_STATUSES = [56, 162, 142, 201, 59];
    const COST_CENTER_ID_ELECTRIC_PLANNED_MAINTENANCE = 65;

    public const WEBHOOK_TYPE_JOB_CREATED = 'job.created';
    public const WEBHOOK_TYPE_JOB_UPDATED = 'job.updated';
    public const WEBHOOK_TYPE_JOB_STATUS = 'job.status';
    public const WEBHOOK_TYPE_JOB_STAGE_INVOICED = 'job.stage.invoiced';
    public const WEBHOOK_TYPE_JOB_DELETED = 'job.deleted';
    public const WEBHOOK_TYPE_SCHEDULE_CREATED = 'job.schedule.created';

    protected const CATEGORY_EXTERNAL_ID_ORDER_ACKNOWLEDGEMENT = '01 Order acknowledgement';
    protected const CATEGORY_EXTERNAL_ID_APPOINTMENT_MADE = '02 Appointment made';
    protected const CATEGORY_EXTERNAL_ID_NO_ACCESS = '03 No access';
    protected const CATEGORY_EXTERNAL_ID_WORK_COMPLETED = '04 Work Completed';
    protected const CATEGORY_EXTERNAL_ID_CANCEL_ORDER = '06 Cancel Order';
    protected const CATEGORY_EXTERNAL_ID_READY_TO_INVOICE = '07 Ready To Invoice';
    protected const CATEGORY_EXTERNAL_ID_ADD_COST = '08 Add Costs';
    protected const CATEGORY_EXTERNAL_ID_INVOICE_TOTAL_ADJUSTED = 'invoice_total_adjusted';

    protected const WEBHOOK_DESCRIPTION_PATTERN_INVOICE_TOTAL_ADJUSTED = '/^.*Status.*Invoice total Adjusted.*$/i';

    protected $apiClient;
    protected $serviceConnectApiClient;
    protected $transactionLogService;
    protected $sentPostAuditAttachmentService;

    protected $simproCompanyId;

    public function __construct()
    {
        $this->serviceConnectApiClient = app(ServiceConnectApiClient::class);
        $this->transactionLogService = app(TransactionLogService::class);
        $this->sentPostAuditAttachmentService = app(SentPostAuditAttachmentService::class);
        $this->apiClient = app(SimproApiClient::class);

        $this->simproCompanyId = config('app.simpro_company_id');
    }

    public function requestVerification($header, $body)
    {
        return hash_equals($header, hash_hmac('sha1', $body, config('app.simpro_webhook_secret')));
    }

    public function saveWebhook($data)
    {
        $this->transactionLogService->create([
            'job_id' => Arr::get($data, 'reference.jobID'),
            'response' => $data,
            'status' => Response::HTTP_OK,
            'handler' => 'SimproWebhook',
            'handle_status' => TransactionLogService::HANDLE_STATUS_NEW
        ]);
    }

    public function doCP12Job($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        $job = $this->apiClient->getJob($companyId, $jobId);

        $siteId = $job['Site']['ID'];

        $assets = $this->getAsset($companyId, $jobId, $siteId);

        $status = false;

        $collectedAssets = collect($assets);

        $noTestJob = false;

        $collectedAssets->each(function ($asset) use (&$noTestJob, $data) {
            if (Arr::get($asset, 'LastTest.Result') === 'No Test') {
                $this->transactionLogService->repository->update($data['id'], [
                    'cp12_job_result' => ['error' => 'No Test job']
                ]);

                $noTestJob = true;
            }
        });

        if ($noTestJob) {
            return false;
        }

        $collectedAssets->each(function ($asset) use ($companyId, $jobId, $siteId, $job, $data, &$status) {
            $lastTestDate = $asset['LastTest']['Date'];
            $assetId = $asset['ID'];
            $lastServiceDateCustomField = $this->getLastServiceDateCustomField($asset['CustomFields']);
            $lastServiceDate = $lastServiceDateCustomField['Value'];

            if ($this->isCP12Job($job, $lastTestDate, $lastServiceDate)) {
                $serviceLevelId = $this->getServiceLevelId($companyId, $jobId, $siteId, $assetId);

                $isCp12Job = true;
                $existServiceLevels = isset($serviceLevelId);
            } else {
                $isCp12Job = false;
                $existServiceLevels = null;
            }

            if ($isCp12Job && isset($serviceLevelId)) {
                $status = true;

                $lastYearsMOTDateCustomField = $this->getLastYearsMOTDate($asset['CustomFields']);
                $lastYearsMOTDate = Arr::get($lastYearsMOTDateCustomField, 'Value');

                $this->patchServiceDate($companyId, $jobId, $siteId, $job, $data, $assetId, $lastTestDate, $lastServiceDate, $lastYearsMOTDate, $serviceLevelId);
            } else {
                $this->saveCp12FalseResult($job, $lastTestDate, $lastServiceDate, $data, $assetId, $existServiceLevels);
            }
        });

        return $status;
    }

    protected function saveCp12FalseResult($job, $lastTestDate, $lastServiceDate, $data, $assetId, $existServiceLevels)
    {
        $customField = $this->filterCP12CustomField($job['CustomFields']);
        $customFieldValue = $customField['Value'];
        $costCenter = $this->filterCP12CostCenter($job['Sections']);

        $falseMessage = [];

        if (!in_array($job['Status']['ID'], self::CP12_JOB_STATUSES)) {
            $falseMessage['errors']['job_status'] = $job['Status']['ID'];
        }

        if ($job['Type'] !== 'Service') {
            $falseMessage['errors']['job_type'] = $job['Type'];
        }

        if (empty($costCenter)) {
            $falseMessage['errors']['cp12_cost_center'] = null;
        }

        if (empty($customField)) {
            $falseMessage['errors']['cp12_custom_field'] = null;
        }

        if (!empty($customFieldValue) && ($customFieldValue === $lastTestDate)) {
            $falseMessage['errors']['cp12_custom_field_value'] = $customFieldValue;
            $falseMessage['errors']['last_test_date'] = $lastTestDate;
        }

        if ($lastTestDate === $lastServiceDate) {
            $falseMessage['errors']['last_test_date'] = $lastTestDate;
            $falseMessage['errors']['last_service_date'] = $lastServiceDate;
        }

        if ($existServiceLevels === false) {
            $falseMessage['errors']['no_service_levels'] = true;
        }

        $transactionLog = $this->transactionLogService->repository->find($data['id']);

        $cp12JobResult = $transactionLog['cp12_job_result'];
        $cp12JobResult[$assetId] = $falseMessage;

        $this->transactionLogService->repository->update($data['id'], [
            'cp12_job_result' => $cp12JobResult
        ]);
    }

    public function checkJobDescription($job)
    {
        $lowerDescription = Str::lower($job['Description']);

        return Str::contains($lowerDescription, 'total loss of heating and/or hot water');
    }

    public function checkJobsCustomer($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        if ($data['response']['ID'] === 'job.deleted') {
            $beforeLogged = $this->transactionLogService->repository->getBeforeLoggedJob($jobId);

            if (!$beforeLogged) {
                throw new BeforeLoggedJobDoesntExistException();
            }

            $job = $beforeLogged['response'];
        } else {
            $job = $this->apiClient->getJob($companyId, $jobId);

            if ($data['response']['ID'] === self::WEBHOOK_TYPE_JOB_CREATED) {
                if ($this->checkJobDescription($job)) {
                    $this->apiClient->patchJob($companyId, $jobId, [
                        'Tags' => [110]
                    ]);
                }
            }
        }

        $customerId = $job['Customer']['ID'];

        return $customerId == config('app.simpro_customer_id');
    }

    public function webhookHandler($data)
    {
        $this->apiClient->refreshToken();
        $this->serviceConnectApiClient->refreshToken();

        $webhookType = $data['response']['ID'];

        switch ($webhookType) {
            case self::WEBHOOK_TYPE_JOB_CREATED:
                $this->jobCreated($data);
                break;
            case self::WEBHOOK_TYPE_JOB_STATUS:
                if (preg_match(self::WEBHOOK_DESCRIPTION_PATTERN_INVOICE_TOTAL_ADJUSTED, Arr::get($data, 'response.description', ''))) {
                    $this->jobInvoiceAdjusted($data);
                } else {
                    $this->jobUpdated($data, $webhookType);
                }
                break;
            case self::WEBHOOK_TYPE_JOB_UPDATED:
            case self::WEBHOOK_TYPE_JOB_STAGE_INVOICED:
                $this->jobUpdated($data, $webhookType);
                break;
            case self::WEBHOOK_TYPE_JOB_DELETED:
                $this->jobDeleted($data);
                break;
            case self::WEBHOOK_TYPE_SCHEDULE_CREATED:
                $this->scheduleCreated($data);
                break;
        }
    }

    public function findFiles($attachments, $needles)
    {
        return collect($attachments)->filter(function ($attachment) use ($needles) {
            $lowerFilename = Str::lower($attachment['Filename']);

            return Str::startsWith($lowerFilename, $needles);
        });
    }

    protected function scheduleCreated($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        if ($this->isReadyToInvoiceSent($jobId)) {
            return;
        }

        $job = $this->apiClient->getJob($companyId, $jobId);

        $data = $this->prepareBookSubcontractorOrderPatchData($jobId, $job, self::CATEGORY_EXTERNAL_ID_APPOINTMENT_MADE);
        $this->bookSubcontractorOrderPatch($data, $jobId, false);
    }

    protected function isReadyToInvoiceSent($jobId): bool
    {
        return $this->transactionLogService->isDoubleSCPatch(
            $jobId,
            'BookSubcontractorOrderPatch',
            self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE
        );
    }

    protected function jobDeleted($data)
    {
        $jobId = $data['job_id'];

        $beforeLogged = $this->transactionLogService->repository->getBeforeLoggedJob($jobId);

        if (!$beforeLogged) {
            throw new BeforeLoggedJobDoesntExistException();
        }

        $beforeLoggedJob = $beforeLogged['response'];

        $data = $this->prepareBookSubcontractorOrderPatchData($jobId, $beforeLoggedJob, self::CATEGORY_EXTERNAL_ID_CANCEL_ORDER);
        $this->bookSubcontractorOrderPatch($data, $jobId);

        $data = [
            'PrimaryOrderNumber' => $beforeLoggedJob['OrderNo'],
            'ContractExternalId' => 'CHL BlueFlame',
            'OrderStatus' => 11,
            'CancelReason' => 'Job Cancelled',
            'CancelDescription' => 'Job Cancelled'
        ];

        $this->serviceConnectApiClient->salesOrderPatch($data, $jobId);
    }

    protected function jobInvoiceAdjusted(TransactionLog $transactionLog)
    {
        $companyId = $transactionLog['response']['reference']['companyID'];
        $simproJobId = $transactionLog['response']['reference']['jobID'];

        $job = $this->apiClient->getJob($companyId, $simproJobId);

        $quantity = Arr::get($job, 'Total.ExTax', 0);

        if ($quantity >= 500) {
            return;
        }

        $data = $this->prepareBookSubcontractorOrderPatchData($simproJobId, $job, self::CATEGORY_EXTERNAL_ID_INVOICE_TOTAL_ADJUSTED);

        if ($data['Codes'][0]['Quantity'] !== 0) {
            $this->bookSubcontractorOrderPatch($data, $simproJobId);
        }

        $data = $this->prepareBookSubcontractorOrderPatchData($simproJobId, $job, self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE);
        $this->bookSubcontractorOrderPatch($data, $simproJobId);
    }

    protected function jobUpdated($data, $webhookType)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        $job = $this->apiClient->getJob($companyId, $jobId);

        $date = Carbon::createFromFormat('Y-m-d\TH:i:s+', Arr::get($job, 'DateModified'))
            ->format('Y-m-d H:i:s');

        $beforeLogged = $this->transactionLogService->repository->getLastModifiedJob($data['job_id'], $date);

        if (!$beforeLogged) {
            throw new BeforeLoggedJobDoesntExistException();
        }

        $beforeLoggedJob = $beforeLogged['response'];

        if ($webhookType === self::WEBHOOK_TYPE_JOB_UPDATED) {
            $this->jobOrderUpdatePriority($job, $beforeLoggedJob);
        } else {
            if (
                in_array($job['Status']['ID'], self::COMPLETED_STATUSES)
                || $this->isJobStatusChanged($job['Status'], $beforeLoggedJob['Status'])
            ) {
                $siteId = $job['Site']['ID'];

                $this->jobOrderUpdate($job, $jobId, $companyId, $siteId, $webhookType);
            }

            if ($webhookType === self::WEBHOOK_TYPE_JOB_STAGE_INVOICED) {
                $this->transactionLogService->createProcessedJobStageInvoicedWebhook($jobId);
            }
        }
    }

    protected function isJobStatusChanged($jobStatus, $beforeLoggedJobStatus)
    {
        $jobIsComplete = stripos($jobStatus['Name'], 'complete') !== false;
        $jobIsNoAccess = stripos($jobStatus['Name'], 'no access') !== false;
        $jobIsCompleted = in_array($jobStatus['ID'], self::COMPLETED_STATUSES);
        $jobIsCancelled = $jobStatus['ID'] === self::JOB_CANCELLED;
        $jobIsWorkCompleted = in_array($jobStatus['ID'], self::WORK_COMPLETED_STATUSES);

        $beforeLoggedJobIsNotComplete = stripos($beforeLoggedJobStatus['Name'], 'complete') === false;
        $beforeLoggedJobIsNotNoAccess = stripos($beforeLoggedJobStatus['Name'], 'no access') === false;
        $beforeLoggedJobIsNotCompleted = !in_array($beforeLoggedJobStatus['ID'], self::COMPLETED_STATUSES);
        $beforeLoggedJobIsNotCancelled = $beforeLoggedJobStatus['ID'] !== self::JOB_CANCELLED;
        $beforeLoggedJobIsNotWorkCompleted = !in_array($beforeLoggedJobStatus['ID'], self::WORK_COMPLETED_STATUSES);

        return ($jobIsComplete && $beforeLoggedJobIsNotComplete) || ($jobIsNoAccess && $beforeLoggedJobIsNotNoAccess) ||
            ($jobIsCompleted && $beforeLoggedJobIsNotCompleted) || ($jobIsCancelled && $beforeLoggedJobIsNotCancelled) ||
            ($jobIsWorkCompleted && $beforeLoggedJobIsNotWorkCompleted);
    }

    protected function jobOrderUpdate($job, $jobId, $companyId, $siteId, $webhookType)
    {
        if (in_array($job['Status']['ID'], self::COMPLETED_STATUSES)) {
            $categoryExternalId = self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE;
        } elseif ($job['Status']['ID'] === self::JOB_CANCELLED) {
            $categoryExternalId = self::CATEGORY_EXTERNAL_ID_CANCEL_ORDER;
        } elseif (Str::contains(Str::lower($job['Status']['Name']), 'complete') || in_array($job['Status']['ID'], self::WORK_COMPLETED_STATUSES)) {
            $isCP12Job = $this->isOneOfAssetsCp12Job($job, $jobId, $companyId, $siteId);

            $categoryExternalId = ($isCP12Job === true)
                ? self::CATEGORY_EXTERNAL_ID_NO_ACCESS
                : self::CATEGORY_EXTERNAL_ID_WORK_COMPLETED;
        } else {
            $categoryExternalId = self::CATEGORY_EXTERNAL_ID_NO_ACCESS;
        }

        if ($categoryExternalId === self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE) {
            switch ($webhookType) {
                case self::WEBHOOK_TYPE_JOB_CREATED:
                case self::WEBHOOK_TYPE_JOB_STATUS:
                    if ($this->isReadyToInvoiceSent($jobId)) {
                        return;
                    }
                    break;
                case self::WEBHOOK_TYPE_JOB_STAGE_INVOICED:
                    if ($this->isReadyToInvoiceSent($jobId) && !$this->transactionLogService->existProcessedJobStageInvoicedWebhook($jobId)) {
                        return;
                    }
                    break;
                default:
                    throw new Exception('Unexpected webhook type for job updating');
            }
        }

        $data = $this->prepareBookSubcontractorOrderPatchData($jobId, $job, $categoryExternalId);

        if (in_array($job['Status']['ID'], self::POST_AUDIT_REPORT_STATUSES)) {
            $this->sendPostAuditAttachments($job, $companyId, $data['CustomerExternalId']);
        }

        if (!$this->transactionLogService->isDoubleSCPatch($jobId, 'BookSubcontractorOrderPatch', $categoryExternalId) || ($categoryExternalId === self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE)) {
            $this->bookSubcontractorOrderPatch($data, $jobId);

            switch ($categoryExternalId) {
                case self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE:
                    $this->sendCP12Attachment($job, $data['CustomerExternalId'], $companyId);
                    break;
                case self::CATEGORY_EXTERNAL_ID_CANCEL_ORDER:
                    $this->serviceConnectApiClient->salesOrderPatch([
                        'PrimaryOrderNumber' => $job['OrderNo'],
                        'ContractExternalId' => 'CHL BlueFlame',
                        'OrderStatus' => 11,
                        'CancelReason' => 'Job Cancelled',
                        'CancelDescription' => 'Job Cancelled'
                    ], $jobId);
                    break;
                default:
                    //DO NOTHING
            }
        }

        if (in_array($job['Status']['ID'], self::COMPLETED_STATUSES)) {
            $this->transactionLogService->createUpdateNumberOfVisits($jobId);
        }
    }

    protected function persistAttachments($simproJobId, $simproCompanyId, $fileNamePattern, $changeFileNameCallback, $ignoreIds = [])
    {
        $jobAttachments = $this->apiClient->getJobAttachments($simproCompanyId, $simproJobId);

        $foundAttachments = $this->findFiles($jobAttachments, $fileNamePattern);

        if ($foundAttachments) {
            foreach ($foundAttachments as $attachment) {
                if (in_array($attachment['ID'], $ignoreIds)) {
                    continue;
                }

                $file = $this->apiClient->downloadJobAttachment($simproCompanyId, $simproJobId, $attachment['ID']);

                $fileName = $changeFileNameCallback($file);

                Storage::put($fileName, base64_decode($file['Base64Data']));

                yield [$fileName, $attachment['ID']];
            }
        }
    }

    protected function sendPostAuditAttachments($simproJob, $simproCompanyId, $siteUprnFromSalesOrder)
    {
        $sentAttachmentIds = Arr::pluck(
            $this->sentPostAuditAttachmentService->get([
                'simpro_job_id' => $simproJob['ID']
            ]),
            'simpro_attachment_id'
        );

        $persistedFiles = $this->persistAttachments(
            $simproJob['ID'],
            $simproCompanyId,
            "{$simproJob['ID']} qa questionnaire",
            function ($simproFile) use ($siteUprnFromSalesOrder, $simproJob) {
                if ($this->isElectricPlanedMaintenanceCostCenter($simproJob['Sections'])) {
                    $pregResult = preg_match_all('/^([0-9]+) (qa questionnaire.*)$/i', $simproFile['Filename'], $matches);

                    if ($pregResult && isset($matches[1]) && isset($matches[2])) {
                        return "{$siteUprnFromSalesOrder} {$matches[1][0]} ELEC {$matches[2][0]}";
                    }
                } else {
                    return "{$siteUprnFromSalesOrder} {$simproFile['Filename']}";
                }
            },
            $sentAttachmentIds
        );

        foreach ($persistedFiles as list($fileName, $simproAttachmentId)) {
            dispatch(
                new SendMailJob(
                    new PostAuditAttachmentsEmail(config('app.post_audit_attachments_emails'), [
                        'name' => $fileName,
                    ])
                )
            );

            $this->sentPostAuditAttachmentService->create([
                'simpro_job_id' => $simproJob['ID'],
                'simpro_attachment_id' => $simproAttachmentId,
            ]);
        }
    }

    protected function sendCP12Attachment($job, $siteUprnFromSalesOrder, $companyId)
    {
        $costCenter = $this->filterCostCenterForSendingAttachments($job['Sections']);

        if ($costCenter) {
            $persistedFiles = $this->persistAttachments(
                $job['ID'],
                $companyId,
                "record_for_job_no_{$job['ID']}_",
                function ($simproFile) use ($siteUprnFromSalesOrder) {
                    $explodedFilename = explode('.', $simproFile['Filename']);
                    $extension = last($explodedFilename);
                    $date = \Illuminate\Support\Carbon::parse($simproFile['DateAdded'])->format('Ymd');
                    return "{$siteUprnFromSalesOrder}-{$date}-CP12.{$extension}";
                }
            );

            foreach ($persistedFiles as list($fileName,)) {
                dispatch(
                    new SendMailJob(
                        new CP12AttachmentsMail(config('app.cp12_attachment_emails'), [
                            'name' => $fileName,
                        ])
                    )
                );
            }
        }
    }

    protected function zeroValueOrderComplete($quantity, $codeExternalId)
    {
        if ($codeExternalId === 'BLF011') {
            $codeExternalId = 'BLF044';
            $quantity = 1;
        }

        if ($codeExternalId === 'BLF012') {
            $codeExternalId = 'BLF045';
            $quantity = 1;
        }

        return [$quantity, $codeExternalId];
    }

    protected function jobCreated($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        $job = $this->apiClient->getJob($companyId, $jobId);

        $quantity = Arr::get($job, 'Total.ExTax', 0);

        if (!Str::startsWith($job['OrderNo'], 'BF') && !Str::startsWith($job['OrderNo'], 'CHL')) {
            if (($job['Type'] === 'Project') && ($quantity > 500)) {
                return;
            }
            $this->requiringAuthorizationJobWorkflow($jobId, $companyId, $job);
        } else {
            $this->authorizedJobWorkflow($jobId, $job, $companyId);
        }
    }

    protected function requiringAuthorizationJobWorkflow($jobId, $companyId, $job)
    {
        $siteId = $job['Site']['ID'];

        $site = $this->apiClient->getSite($companyId, $siteId, $jobId);

        $salesOrder = $this->serviceConnectApiClient->salesOrderPost($job, $site, $jobId);

        $bookSubContractorOrderResponse = $this->serviceConnectApiClient->bookSubcontractorOrderPost($salesOrder['PrimaryOrderNumber'], $jobId);

        $existsSchedule = $this->apiClient->existsJobSchedule($companyId, $jobId);

        if ($existsSchedule) {
            $bookSubContractorOrderResponse['CategoryExternalId'] = self::CATEGORY_EXTERNAL_ID_APPOINTMENT_MADE;
            $bookSubContractorOrderResponse['Comments'] = self::CATEGORY_EXTERNAL_ID_APPOINTMENT_MADE;
        } else {
            $bookSubContractorOrderResponse['CategoryExternalId'] = self::CATEGORY_EXTERNAL_ID_ORDER_ACKNOWLEDGEMENT;
            $bookSubContractorOrderResponse['Comments'] = self::CATEGORY_EXTERNAL_ID_ORDER_ACKNOWLEDGEMENT;
        }

        $this->bookSubcontractorOrderPatch($bookSubContractorOrderResponse, $jobId);

        $this->apiClient->patchJob($companyId, $jobId, [
            'OrderNo' => $salesOrder['PrimaryOrderNumber'],
        ]);

        $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);
        $customFieldId = $customField['CustomField']['ID'];
        $value = $bookSubContractorOrderResponse['SubcontractOrderId'];
        $this->apiClient->patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $value);
    }

    protected function authorizedJobWorkflow($jobId, $job, $companyId)
    {
        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'ContractExternalId' => 'CHL Blueflame',
            'SecondaryOrderNumber' => $job['ID']
        ];

        $this->serviceConnectApiClient->salesOrderPatch(
            $data,
            $jobId,
            Arr::get($job, 'ResponseTime.ID'),
            CarbonImmutable::createFromFormat('Y-m-d', $job['DateIssued'])->shiftTimezone('UTC')
        );

        if (in_array($job['Status']['ID'], self::COMPLETED_STATUSES)) {
            $siteId = $job['Site']['ID'];

            $this->jobOrderUpdate($job, $jobId, $companyId, $siteId, self::WEBHOOK_TYPE_JOB_CREATED);
        }
    }

    protected function filterSubcontractOrderIdCustomField($jobCustomFields)
    {
        return collect($jobCustomFields)->first(function ($value) {
            return $value['CustomField']['Name'] === 'SubcontractOrderID';
        });
    }

    protected function filterCP12CostCenter($jobSections)
    {
        return collect($jobSections)->first(function ($value) {
            return Arr::get($value, 'CostCenters.0.CostCenter.ID') === 56;
        });
    }

    protected function filterCostCenterForSendingAttachments($jobSections)
    {
        return collect($jobSections)->first(function ($value) {
            return in_array(Arr::get($value, 'CostCenters.0.CostCenter.ID'), [56, 91]);
        });
    }

    protected function isElectricPlanedMaintenanceCostCenter($jobSections)
    {
        return collect($jobSections)->first(function ($value) {
            return (Arr::get($value, 'CostCenters.0.CostCenter.ID') === self::COST_CENTER_ID_ELECTRIC_PLANNED_MAINTENANCE);
        });
    }

    protected function filterCP12CustomField($jobCustomFields)
    {
        return collect($jobCustomFields)->first(function ($value) {
            return $value['CustomField']['Name'] === 'CP12';
        });
    }

    protected function getCP12CustomFieldId($job)
    {
        $customField = $this->filterCP12CustomField($job['CustomFields']);

        return $customField['CustomField']['ID'];
    }

    protected function getServiceLevelMonths($serviceLevelId)
    {
        if (config('app.env') === 'production') {
            switch ($serviceLevelId) {
                case 15:
                    return 10;
                case 3:
                case 8:
                case 51:
                    return 12;
                case 1:
                    return 3;
                case 2:
                    return 6;
            }
        } else {
            switch ($serviceLevelId) {
                case 74:
                    return 10;
                case 75:
                case 76:
                    return 12;
                case 77:
                    return 3;
                case 78:
                    return 6;
            }
        }
    }

    protected function getServiceDate($lastTestDateString, $lastServiceDateString, $serviceLevelId, $lastYearsMOTDateString)
    {
        $lastTestDate = Carbon::createFromFormat('Y-m-d', $lastTestDateString);

        $months = $this->getServiceLevelMonths($serviceLevelId);

        if (!empty($lastYearsMOTDateString)) {
            $startServicePeriod = Carbon::createFromFormat('Y-m-d', $lastYearsMOTDateString)->addMonths(10);
            $finishServicePeriod = Carbon::createFromFormat('Y-m-d', $lastYearsMOTDateString)->addMonths(12);

            if ($lastTestDate->between($startServicePeriod, $finishServicePeriod)) {
                $lastServiceDate = Carbon::createFromFormat('Y-m-d', $lastYearsMOTDateString);
                $serviceDate = $lastServiceDate->addMonths(2 * $months);
            } else {
                $serviceDate = $lastTestDate->addMonths($months);
            }
        } else {
            $serviceDate = $lastTestDate->addMonths($months);
        }

        return $serviceDate;
    }

    protected function getServiceLevelId($companyId, $jobId, $siteId, $assetId)
    {
        $serviceLevels = $this->apiClient->getAssetServiceLevels($companyId, $jobId, $siteId, $assetId);

        return Arr::get($serviceLevels, '0.ServiceLevel.ID');
    }

    protected function getAsset($companyId, $jobId, $siteId)
    {
        $assetTypeId = config('app.simpro_asset_type_id');
        $assetTypes = $this->apiClient->getAssetType($companyId, $jobId, $siteId, $assetTypeId);

        if (empty($assetTypes)) {
            throw new EmptyAssetTypeException();
        }

        $assetIds = collect($assetTypes)->pluck('ID');

        $assets = [];

        $assetIds->each(function ($assetId) use ($companyId, $jobId, $siteId, &$assets) {
            $assets[] = $this->apiClient->getAsset($companyId, $jobId, $siteId, $assetId);
        });

        return $assets;
    }

    protected function getLastServiceDateCustomField($assetCustomFields)
    {
        return collect($assetCustomFields)->first(function ($value) {
            return $value['CustomField']['ID'] == config('app.simpro_asset_custom_field_id');
        });
    }

    protected function getLastYearsMOTDate($assetCustomFields)
    {
        return collect($assetCustomFields)->first(function ($value) {
            return $value['CustomField']['ID'] == config('app.simpro_asset_mot_custom_field_id');
        });
    }

    protected function isOneOfAssetsCp12Job($job, $jobId, $companyId, $siteId): bool
    {
        try {
            $assets = $this->getAsset($companyId, $jobId, $siteId);

            foreach ($assets as $asset) {
                $lastTestDate = $asset['LastTest']['Date'];
                $lastServiceDateCustomField = $this->getLastServiceDateCustomField($asset['CustomFields']);
                $lastServiceDate = $lastServiceDateCustomField['Value'];
                $isCP12Job = $this->isCP12Job($job, $lastTestDate, $lastServiceDate);

                if ($isCP12Job === true) {
                    return true;
                }
            }
        } catch (EmptyAssetTypeException $e) {
            //DO NOTHING
        }

        return false;
    }

    protected function isCP12Job($job, $lastTestDate, $lastServiceDate)
    {
        $customField = $this->filterCP12CustomField($job['CustomFields']);
        $customFieldValue = $customField['Value'];
        $costCenter = $this->filterCP12CostCenter($job['Sections']);

        return in_array($job['Status']['ID'], self::CP12_JOB_STATUSES) &&
            ($job['Type'] === 'Service') &&
            !empty($costCenter) &&
            !empty($customField) &&
            (empty($customFieldValue) || ($customFieldValue !== $lastTestDate)) &&
            ($lastTestDate !== $lastServiceDate);
    }

    protected function patchServiceDate($companyId, $jobId, $siteId, $job, $data, $assetId, $lastTestDate, $lastServiceDate, $lastYearsMOTDate, $serviceLevelId)
    {
        $serviceDate = $this->getServiceDate($lastTestDate, $lastServiceDate, $serviceLevelId, $lastYearsMOTDate);
        $lastYearsMOTDateString = Carbon::createFromFormat('Y-m-d', $serviceDate->format('Y-m-d'))
            ->subYear()->format('Y-m-d');
        $customFieldId = $this->getCP12CustomFieldId($job);
        $nowDate = Carbon::now()->format('Y-m-d');

        if (config('app.cp12_job_do') === true) {
            $assetCustomFieldId = config('app.simpro_asset_custom_field_id');
            $this->apiClient->patchAssetCustomFieldValue($companyId, $jobId, $siteId, $assetId, $assetCustomFieldId, $lastTestDate);
            $assetPreceedCustomFieldId = config('app.simpro_asset_preceed_custom_field_id');
            $this->apiClient->patchAssetCustomFieldValue($companyId, $jobId, $siteId, $assetId, $assetPreceedCustomFieldId, $lastServiceDate);
            $this->apiClient->patchAssetServiceLevels($companyId, $jobId, $siteId, $assetId, $serviceLevelId, $serviceDate);
            $this->apiClient->patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $lastTestDate);
            $assetMOTCustomFieldId = config('app.simpro_asset_mot_custom_field_id');
            $this->apiClient->patchAssetCustomFieldValue($companyId, $jobId, $siteId, $assetId, $assetMOTCustomFieldId, $lastYearsMOTDateString);
        }

        $transactionLog = $this->transactionLogService->repository->find($data['id']);

        $cp12JobResult = $transactionLog['cp12_job_result'];
        $cp12JobResult[$assetId] = [
            'last_test_date' => $lastTestDate,
            'last_service_date' => $lastServiceDate,
            'service_level_id' => $serviceLevelId,
            'service_date' => $serviceDate->format('Y-m-d'),
            'assetId' => $assetId,
            'custom_field_id' => $customFieldId,
            'custom_field_value' => $nowDate,
            'last_years_mot_date' => $lastYearsMOTDateString
        ];

        $this->transactionLogService->repository->update($data['id'], [
            'cp12_job_result' => $cp12JobResult
        ]);
    }

    public function prepareBookSubcontractorOrderPatchData(int $simproJobId, array $simproJob, string $categoryExternalId): array
    {
        $customField = $this->filterSubcontractOrderIdCustomField($simproJob['CustomFields']);

        $salesOrder = $this->serviceConnectApiClient->getSalesOrder([
            'PrimaryOrderNumber' => $simproJob['OrderNo'],
            'ContractExternalID' => 'CHL Blueflame'
        ], $simproJobId);
        $siteUprnFromSalesOrder = Arr::get($salesOrder, 'Customer.ExternalId');

        $data = [
            'PrimaryOrderNumber' => $simproJob['OrderNo'],
            'SubcontractOrderId' => $customField['Value'],
            'CustomerExternalId' => $siteUprnFromSalesOrder,
            'CategoryExternalId' => ($categoryExternalId === self::CATEGORY_EXTERNAL_ID_INVOICE_TOTAL_ADJUSTED) ? self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE : $categoryExternalId,
            'Comments' => ($categoryExternalId === self::CATEGORY_EXTERNAL_ID_INVOICE_TOTAL_ADJUSTED) ? self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE : $categoryExternalId,
        ];

        if ($categoryExternalId === self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE) {
            $budgetCodeService = app(BudgetCodeService::class);
            $costCenterId = Arr::get($simproJob, 'Sections.0.CostCenters.0.CostCenter.ID');
            $budgetCode = $budgetCodeService->first([
                'code_id' => $costCenterId,
                'sandbox' => config('app.env') !== 'production'
            ]);
            $codeExternalId = $this->serviceConnectApiClient->getJobCode($budgetCode['external_id']);

            $quantity = Arr::get($simproJob, 'Total.ExTax', 0);

            if ($simproJob['Status']['ID'] === 61) {
                if ($quantity === 0) {
                    list($quantity, $codeExternalId) = $this->zeroValueOrderComplete($quantity, $codeExternalId);
                }

                if ($quantity >= 500) {
                    $codeExternalId = $this->serviceConnectApiClient->filterCodeExternalId($quantity, $salesOrder['JobCodes']);
                }
            }

            if ($simproJob['Status']['ID'] === 145) {
                list($quantity, $codeExternalId) = $this->zeroValueOrderComplete($quantity, $codeExternalId);
            }

            $data['Codes'] = [
                [
                    'CodeExternalId' => $codeExternalId,
                    'Quantity' => $quantity
                ]
            ];
        } elseif ($categoryExternalId === self::CATEGORY_EXTERNAL_ID_INVOICE_TOTAL_ADJUSTED) {
            $codeExternalId = Arr::get($salesOrder, 'JobCodes.0.Code');

            if (is_null($codeExternalId)) {
                throw new UnknownCodeExternalIdException();
            }

            $data['Codes'] = [
                [
                    'CodeExternalId' => $codeExternalId,
                    'Quantity' => Arr::get($salesOrder, 'JobCodes.0.Quantity', 0) * -1
                ]
            ];
        }

        return $data;
    }

    protected function bookSubcontractorOrderPatch($data, $simproJobId, $sendEmail = true, $previousExceptions = [])
    {
        $categoryExternalId = $data['CategoryExternalId'];

        try {
            $this->serviceConnectApiClient->bookSubcontractorOrderPatch($data, $simproJobId, $sendEmail);
        } catch (BadResponseOrderDoesNotExist $exception) {
            $initialPrimaryOrderNumber = $data['PrimaryOrderNumber'];

            if (strlen($data['PrimaryOrderNumber']) > 8) {
                $data['PrimaryOrderNumber'] = substr($data['PrimaryOrderNumber'], 0, 8);

                $previousExceptions[] = BadResponseOrderDoesNotExist::class;
                $this->bookSubcontractorOrderPatch($data, $simproJobId, $sendEmail, $previousExceptions);
            } else {
                dispatch(new SendMailJob(new CannonOrderDoesNotExistMail(config('app.blueflame_adminteam_email'), $simproJobId, $initialPrimaryOrderNumber)));
                throw $exception;
            }
        } catch (BadResponseExceedsVariationLimitException $exception) {
            if (in_array(BadResponseExceedsVariationLimitException::class, $previousExceptions)){
                throw $exception;
            }

            $salesOrder = $this->serviceConnectApiClient->getSalesOrder([
                'PrimaryOrderNumber' => $data['PrimaryOrderNumber'],
                'ContractExternalID' => 'CHL Blueflame'
            ], $simproJobId);

            if (!empty($salesOrder['SecondaryOrderNumber'])) {
                list($quantity, $codeExternalId) = $this->zeroValueOrderComplete(0, $data['Codes'][0]['CodeExternalId']);

                $data['Codes'] = [
                    [
                        'CodeExternalId' => $codeExternalId,
                        'Quantity' => $quantity
                    ]
                ];

                $previousExceptions[] = BadResponseExceedsVariationLimitException::class;
                $this->bookSubcontractorOrderPatch($data, $simproJobId, $sendEmail, $previousExceptions);
            }

            dispatch(new SendMailJob(new CannonOrderExceedsVariationLimitMail(config('app.blueflame_adminteam_email'), $simproJobId, $data['SubcontractOrderId'])));
        } catch (BadResponseIncorrectSubcontractOrderId $exception) {
            if (in_array(BadResponseIncorrectSubcontractOrderId::class, $previousExceptions)) {
                throw $exception;
            }

            $salesOrder = $this->serviceConnectApiClient->getSalesOrder([
                'PrimaryOrderNumber' => $data['PrimaryOrderNumber'],
                'ContractExternalID' => 'CHL Blueflame'
            ], $simproJobId);

            $this->apiClient->patchJobCustomFieldValue(
                $this->simproCompanyId,
                $simproJobId,
                config('app.simpro_job_subcontract_order_id_custom_field_id'),
                $salesOrder['SubcontractOrderId']
            );

            $data['SubcontractOrderId'] = $salesOrder['SubcontractOrderId'];

            $previousExceptions[] = BadResponseIncorrectSubcontractOrderId::class;
            $this->bookSubcontractorOrderPatch($data, $simproJobId, $sendEmail, $previousExceptions);
        } catch (BadResponseException $exception) {
            if (($categoryExternalId === self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE) && (Arr::last($previousExceptions) !== BadResponseException::class)) {
                $previousExceptions[] = BadResponseException::class;

                $codeExternalId = $data['Codes'][0]['CodeExternalId'];
                $quantity = $data['Codes'][0]['Quantity'];

                $data['CategoryExternalId'] = self::CATEGORY_EXTERNAL_ID_ADD_COST;
                $data['Comments'] = self::CATEGORY_EXTERNAL_ID_ADD_COST;
                unset($data['Codes']);
                $this->bookSubcontractorOrderPatch($data, $simproJobId, $sendEmail, $previousExceptions);

                $data['CategoryExternalId'] = self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE;
                $data['Comments'] = self::CATEGORY_EXTERNAL_ID_READY_TO_INVOICE;
                $data['Codes'] = [
                    [
                        'CodeExternalId' => $codeExternalId,
                        'Quantity' => $quantity
                    ]
                ];

                $this->bookSubcontractorOrderPatch($data, $simproJobId, $sendEmail, $previousExceptions);
            } else {
                throw $exception;
            }
        }
    }

    protected function jobOrderUpdatePriority(array $actualJob, array $beforeLoggedJob)
    {
        if (Arr::get($actualJob, 'ResponseTime.ID') === Arr::get($beforeLoggedJob, 'ResponseTime.ID')) {
            return;
        }

        $this->serviceConnectApiClient->salesOrderPatch(
            [
                'PrimaryOrderNumber' => $actualJob['OrderNo'],
                'ContractExternalId' => 'CHL Blueflame',
            ],
            $actualJob['ID'],
            Arr::get($actualJob, 'ResponseTime.ID'),
            CarbonImmutable::parse($actualJob['DateModified'])
        );
    }
}
