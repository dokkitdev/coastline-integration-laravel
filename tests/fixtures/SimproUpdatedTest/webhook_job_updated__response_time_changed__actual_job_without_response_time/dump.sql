INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4214, null, 'GetJob', 200, '2019-12-20 08:30:14', null, '{"Status":{"ID":10,"Name":"4a. Job : In Progress"},"ResponseTime":{"ID": 68}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (102, 4214, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.updated",
         "reference": {
             "companyID": 2,
             "jobID": 4214
         }
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', 'false');