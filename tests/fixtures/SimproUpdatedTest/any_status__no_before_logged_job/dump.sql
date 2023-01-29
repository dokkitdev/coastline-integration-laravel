INSERT INTO transaction_logs(id, job_id, handle_status, handler, status, date, request, response, created_at, updated_at, service_connect_id, cp12_job) VALUES
    (2, 9999, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (3, 4216, null, 'GetJob', 200, '2018-09-09 09:09:09', null, '{}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (4, 4215, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4215
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false'),
    (5, 4216, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4216
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false');