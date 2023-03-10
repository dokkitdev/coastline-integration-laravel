INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4214, null, 'GetJob', 200, '2019-12-20 08:30:14', null, '{"Status":{"ID":10,"Name":"4a. Job : In Progress"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (11, 4214, null, 'BookSubcontractorOrderPatch', 200, null, '{"CategoryExternalId": "any not 07 Ready To Invoice"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (21, 4214, null, 'ProcessedJobStageInvoicedWebhook', 200, null, null, null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'success', null),

    (102, 4214, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.stage.invoiced",
         "reference": {
             "companyID": 2,
             "jobID": 4214
         },
         "date_triggered": "2019-12-18T12:35:47+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', 'false');