<?php

namespace App\Services;

use App\Repositories\TransactionLogRepository;
use RonasIT\Support\Services\EntityService;
use Symfony\Component\HttpFoundation\Response;

/**
 * @property TransactionLogRepository $repository
 * @mixin TransactionLogRepository
 */
class TransactionLogService extends EntityService
{
    const HANDLE_STATUS_NEW = 'new';
    const HANDLE_STATUS_ERROR = 'error';
    const HANDLE_STATUS_SUCCESS = 'success';
    const HANDLE_STATUS_WRONG_CUSTOMER = 'wrong_customer';
    const HANDLE_STATUS_TURNED_OFF = 'turned_off';
    const HANDLE_STATUS_RETRY = 'retry';
    const HANDLE_STATUS_RETRIED = 'retried';
    const HANDLE_STATUS_UNKNOWN_CODE_EXTERNAL_ID = 'unknown_code_external_id';

    const CP12_JOB_ERROR = 'error';
    const CP12_JOB_SUCCESS = 'success';
    const CP12_JOB_FALSE = 'false';
    const CP12_JOB_REPARSE = 'reparse';

    const HANDLER_MAIL_SENDING = 'MailSending';
    const HANDLER_MAIL_SENT = 'MailSent';
    const HANDLER_UPDATE_NUMBER_OF_VISITS = 'UpdateNumberOfVisits';
    const HANDLER_GET_SCHEDULE = 'GetSchedule';
    const HANDLER_PROCESSED_JOB_STAGE_INVOICED_WEBHOOK = 'ProcessedJobStageInvoicedWebhook';
    const HANDLER_GET_JOB = 'GetJob';

    public function __construct()
    {
        $this->setRepository(TransactionLogRepository::class);
    }

    public function search($filters)
    {
        return $this->repository
            ->searchQuery($filters)
            ->filterBy('handler')
            ->filterBy('status')
            ->with()
            ->getSearchResults();
    }

    public function createMailLog($handler, $from, $to, $body)
    {
        $this->create([
            'status' => Response::HTTP_OK,
            'handler' => $handler,
            'response' => [
                'from' => $from,
                'to' => $to,
                'body' => $body,
            ],
        ]);
    }

    public function createUpdateNumberOfVisits(int $jobId): void
    {
        $this->create([
            'job_id' => $jobId,
            'status' => Response::HTTP_OK,
            'handler' => self::HANDLER_UPDATE_NUMBER_OF_VISITS,
            'handle_status' => self::HANDLE_STATUS_NEW,
        ]);
    }

    public function createProcessedJobStageInvoicedWebhook(int $jobId): void
    {
        $this->create([
            'job_id' => $jobId,
            'status' => Response::HTTP_OK,
            'handler' => self::HANDLER_PROCESSED_JOB_STAGE_INVOICED_WEBHOOK,
            'handle_status' => self::HANDLE_STATUS_SUCCESS,
        ]);
    }

    public function existProcessedJobStageInvoicedWebhook(int $jobId): bool
    {
        return $this->exists([
            'job_id' => $jobId,
            'handler' => self::HANDLER_PROCESSED_JOB_STAGE_INVOICED_WEBHOOK,
        ]);
    }
}
