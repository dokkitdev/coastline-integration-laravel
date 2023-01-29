INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4214, null, 'GetJob', 200, '2019-12-20 08:30:14', null, '{"Status":{"ID":10,"Name":"4a. Job : In Progress"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (3, 4215, null, 'GetJob', 200, '2019-12-20 08:30:14', null, '{"Status":{"ID":10,"Name":"4a. Job : In Progress"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (12, 4214, null, 'BookSubcontractorOrderPatch', 200, '2018-09-09 09:09:08', '{"CategoryExternalId": "07 Ready To Invoice"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (13, 4215, null, 'BookSubcontractorOrderPatch', 200, '2018-09-09 09:09:08', '{"CategoryExternalId": "07 Ready To Invoice"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (102, 4214, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4214
         },
         "date_triggered": "2019-12-18T12:35:47+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', 'false'),
    (103, 4215, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4215
         },
         "date_triggered": "2019-12-18T12:35:47+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', 'false');