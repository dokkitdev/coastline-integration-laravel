<?php

namespace App\ApiClients;

use App\Exceptions\BadResponseExceedsVariationLimitException;
use App\Exceptions\BadResponseException;
use App\Exceptions\BadResponseIncorrectSubcontractOrderId;
use App\Exceptions\BadResponseOrderDoesNotExist;
use App\Exceptions\UprnDoesntExistException;
use App\Jobs\SendMailJob;
use App\Mails\CannonMissingSubcontractOrderIdMail;
use App\Mails\CannonMissingUprnMail;
use App\Services\BudgetCodeService;
use App\Services\SimproService;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ServiceConnectApiClient extends BaseApiClient
{
    protected const BOOK_SUBCONTRACTOR_ORDER_PATCH_ERROR_PATTERNS = [
        [
            'pattern' => '/^.*Exceeds Variation Limit.*$/',
            'exception_class' => BadResponseExceedsVariationLimitException::class,
        ],
        [
            'pattern' => '/^.*The order .* does not exist.*$/',
            'exception_class' => BadResponseOrderDoesNotExist::class,
        ],
        [
            'pattern' => '/^.*SubcontractOrderId.*Could not convert.*$/',
            'exception_class' => BadResponseIncorrectSubcontractOrderId::class,
        ],
    ];

    protected $token = null;

    protected $jobCodes = [
        'COSTCATEGORY-1032' => 'BLF018',
        'COSTCATEGORY-1064' => 'BLF019',
        'COSTCATEGORY-1011' => 'BLF021',
        'COSTCATEGORY-1013' => 'BLF012',
        'COSTCATEGORY-1041' => 'BLF022',
        'COSTCATEGORY-1016' => 'BLF011',
        'COSTCATEGORY-1051' => 'BLF014',
        'COSTCATEGORY-1008' => 'BLF023',
        'COSTCATEGORY-1001' => 'BLF024',
        'COSTCATEGORY-1810' => 'BLF020',
        'COSTCATEGORY-1067' => 'BLF013',
        'COSTCATEGORY-1066' => 'BLF020',
    ];

    public function salesOrderPost($job, $site, $jobId)
    {
        $priority = $this->getPriorityExternalId(Arr::get($job, 'ResponseTime.ID'), $job['DateIssued']);

        $budgetCodeService = app(BudgetCodeService::class);
        $costCenterId = Arr::get($job, 'Sections.0.CostCenters.0.CostCenter.ID');
        $budgetCode = $budgetCodeService->first([
            'code_id' => $costCenterId,
            'sandbox' => !(config('app.env') === 'production')
        ]);

        $uprnCustomField = $this->filterUPRNCustomField($site['CustomFields']);

        $twoToAttendCustomField = $this->filterTwoToAttendCustomField($site['CustomFields']);

        $jobCodes = [
            [
                'Code' => $this->getJobCode($budgetCode['external_id']),
                'Description' => $budgetCode['work_stream'],
                'ShortDescription' => $budgetCode['name'],
                'StandardMinuteValue' => 60,
                'Quantity' => 0,
                'ItemValue' => 1
            ]
        ];

        if (app(SimproService::class)->checkJobDescription($job)) {
            $jobCodes[] = [
                'Code' => 'BLF047',
                'Description' => 'No heating or Not Hot Water',
                "ShortDescription" => 'Total loss of heating and/or hot water',
                "StandardMinuteValue" => 60,
                "Quantity" => 0,
                "ItemValue" => 1
            ];
        }

        $data = [
            'PrimaryOrderNumber' => $job['ID'],
            'SecondaryOrderNumber' => $job['ID'],
            'UseExistingCustomerDetails' => true,
            'Customer' => [
                'ExternalId' => $uprnCustomField['Value'],
                'OrganisationExternalId' => 'CHL',
            ],
            'ContractExternalId' => 'CHL Blueflame',
            'TargetDateUtc' => $priority['TargetDateUtc'],
            'PriorityExternalId' => $priority['PriorityExternalId'],
            'OrderStatus' => 4,
            'JobDescription' => $this->getDescription($job),
            'JobCodes' => $jobCodes,
            'AutoCreateJobCodesForOrder' => false,
            'TwoToAttend' => (bool) $twoToAttendCustomField['Value'],
            'WorkStream' => $budgetCode['work_stream'],
            'ContractorType' => 1,
            'InvokeDiagnosis' => true,
            'OutOfHours' => false,
            'CodeTemplateId' => '1466',
            'OrderContact' => [
                'ContactName' => $this->getContactName($site),
                'HomePhone' => Arr::get($site, 'PrimaryContact.WorkPhone'),
                'MobilePhone' => Arr::get($site, 'PrimaryContact.CellPhone'),
                'EmailAddress' => Arr::get($site, 'PrimaryContact.Email'),
                'MessagingPreference' => 'Message',
                'ContactPreference' => 4
            ]
        ];

        if (!$uprnCustomField['Value']) {
            $mail = new CannonMissingUprnMail(config('app.`blueflame_adminteam_email`'), [
                'siteId' => $site['ID'],
                'jobId' => $job['ID'],
            ]);
            dispatch(new SendMailJob($mail));

            throw new UprnDoesntExistException();
        }

        return $this->makeRequest($jobId, 'post', 'SalesOrder', $data);
    }

    protected function getContactName($site)
    {
        $names = [];
        $names[] = Arr::get($site, 'PrimaryContact.GivenName');
        $names[] = Arr::get($site, 'PrimaryContact.FamilyName');

        return trim(implode(' ', $names));
    }

    protected function getDescription($job)
    {
        $description = strip_tags($this->getValue($job['Description'], 'null'));

        if ($description) {
            $exploded = explode('.', $description);
            $trimmed = array_map('trim', $exploded);
            $description = implode('. ', $trimmed);
        }

        return $description;
    }

    public function filterTwoToAttendCustomField($customFields)
    {
        return collect($customFields)->first(function ($value) {
            return $value['CustomField']['ID'] === 3;
        });
    }

    public function filterUPRNCustomField($customFields)
    {
        return collect($customFields)->first(function ($value) {
            return Arr::get($value, 'CustomField.ID') === 4;
        });
    }

    protected function getValue($value, $default)
    {
        $value = trim($value);

        return empty($value) ? 'null' : $value;
    }

    public function refreshToken()
    {
        $this->token = null;
    }

    public function getSalesOrder($data, $jobId)
    {
        return $this->makeRequest($jobId, 'get', 'SalesOrder', $data);
    }

    public function salesOrderPatch($data, $jobId)
    {
        $url = $this->getUrl('SalesOrder');

        return $this->makeRequest($jobId, 'patch', 'SalesOrderPatch', $data, $url);
    }

    public function bookSubcontractorOrderPost($orderNo, $jobId)
    {
        $data = [
            'PrimaryOrderNumber' => $orderNo,
            'SupplierExternalId' => 'S0452'
        ];

        $url = $this->getUrl('BookSubcontractorOrder');

        return $this->makeRequest($jobId, 'post', 'BookSubcontractorOrderPost', $data, $url);
    }

    public function bookSubcontractorOrderPatch($data, $jobId, $isSendEmail = true)
    {
        $url = $this->getUrl('BookSubcontractorOrder');

        if (!$data['PrimaryOrderNumber'] || !Str::startsWith($data['PrimaryOrderNumber'], 'BF')) {
            return false;
        }

        if (!$data['SubcontractOrderId']) {
            if ($isSendEmail) {
                $mail = new CannonMissingSubcontractOrderIdMail(config('app.blueflame_adminteam_email'), [
                    'jobId' => $jobId,
                ]);
                dispatch(new SendMailJob($mail));
            }

            return false;
        }

        try {
            return $this->makeRequest($jobId, 'patch', 'BookSubcontractorOrderPatch', $data, $url);
        } catch (BadResponseException $exception) {
            $response = $exception->getResponse();
            $responseBody = $response->getBody();

            foreach (self::BOOK_SUBCONTRACTOR_ORDER_PATCH_ERROR_PATTERNS as $errorDetails) {
                if (preg_match($errorDetails['pattern'], $responseBody)) {
                    $exception = new $errorDetails['exception_class']($response);
                    break;
                }
            }

            throw $exception;
        }
    }

    public function getToken($jobId)
    {
        if (!empty($this->token)) {
            return $this->token;
        }

        $url = config('app.service_connect_api_url') . 'token';
        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded'
        ];
        $data = [
            'grant_type' => config('app.service_connect_grant_type'),
            'username' => config('app.service_connect_username'),
            'password' => config('app.service_connect_password')
        ];

        $response = $this->makeRequest($jobId, 'post', 'GetServiceConnectToken', $data, $url, $headers);

        $this->token = $response['access_token'];

        return $response['access_token'];
    }

    public function getJobCode($externalId)
    {
        if (!empty($this->jobCodes[$externalId])) {
            $jobCode = $this->jobCodes[$externalId];
        } else {
            $jobCode = $externalId;
        }

        return $jobCode;
    }

    public function filterCodeExternalId($quantity, $jobCodes)
    {
        $jobCode = collect($jobCodes)->first(function ($jobCode) use ($quantity) {
            return $jobCode['Quantity'] == $quantity;
        });

        if (!$jobCode) {
            $jobCode = collect($jobCodes)->last();
        }

        return $jobCode['Code'];
    }

    protected function getPriorityExternalId($responseTimeId, $dateIssued)
    {
        if (config('app.env') === 'production') {
            switch ($responseTimeId) {
                case 41:
                    $responseTimeId = '30 Planned Works';
                    $days = 30;
                    break;
                case 1:
                    $responseTimeId = '01 Day Emergency';
                    $hours = 4;
                    break;
                case 2:
                    $responseTimeId = '05 Day Urgent';
                    $days = 1;
                    break;
                case 3:
                    $responseTimeId = '20 Day Routine';
                    $days = 20;
                    break;
                default:
                    $responseTimeId = '60 Planned Maint';
                    $days = 60;
            }
        } else {
            switch ($responseTimeId) {
                case 65:
                    $responseTimeId = '30 Planned Works';
                    $days = 30;
                    break;
                case 66:
                    $responseTimeId = '01 Day Emergency';
                    $hours = 4;
                    break;
                case 67:
                    $responseTimeId = '05 Day Urgent';
                    $days = 1;
                    break;
                case 68:
                    $responseTimeId = '20 Day Routine';
                    $days = 20;
                    break;
                default:
                    $responseTimeId = '60 Planned Maint';
                    $days = 60;
            }
        }

        if (!empty($hours)) {
            $targetDateUtc = Carbon::createFromFormat('Y-m-d', $dateIssued)->addHours($hours)->format('Y-m-d H:i:s');
        } else {
            $targetDateUtc = Carbon::createFromFormat('Y-m-d', $dateIssued)->addDays($days)->format('Y-m-d');
        }

        return [
            'PriorityExternalId' => $responseTimeId,
            'TargetDateUtc' => $targetDateUtc
        ];
    }

    protected function getUrl($action)
    {
        return config('app.service_connect_api_url') . "API/{$action}";
    }

    protected function getHeaders($jobId = null)
    {
        return [
            'Accept' => 'application/json; version=3',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->getToken($jobId)
        ];
    }

    protected function isRetriable($handler)
    {
        return in_array($handler, ['SalesOrderPatch']);
    }
}