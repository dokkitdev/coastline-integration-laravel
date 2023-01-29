INSERT INTO transaction_logs(id, job_id, handle_status, handler, status, date, request, response, created_at, updated_at, service_connect_id, cp12_job) VALUES
    (2, 4202, null, 'GetJob', 200, '2018-09-09 09:09:06', null, '{"Status": {"ID": 1, "Name": "any_string"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (10, 4202, null, 'BookSubcontractorOrderPatch', 200, '2018-09-09 09:09:08', '{"CategoryExternalId": "any"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (11, 4202, null, 'BookSubcontractorOrderPatch', 200, '2018-09-09 09:09:08', '{"CategoryExternalId": "07 Ready To Invoice"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (12, 4202, null, 'BookSubcontractorOrderPatch', 200, '2018-09-09 09:09:08', '{"CategoryExternalId": "any"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (102, 4202, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4202
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false');