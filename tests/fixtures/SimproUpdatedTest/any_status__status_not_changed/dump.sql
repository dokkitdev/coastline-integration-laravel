INSERT INTO transaction_logs(id, job_id, handle_status, handler, status, date, request, response, created_at, updated_at, service_connect_id, cp12_job) VALUES
    (2, 4202, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{"Status": {"ID": 1, "Name": "str_any_CoMpLeTe_str_any"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (3, 4203, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{"Status": {"ID": 1, "Name": "str_any_No AcCeSs_str_any"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (4, 4204, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{"Status": {"ID": 61, "Name": "any_str"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (5, 4205, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{"Status": {"ID": 145, "Name": "any_str"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (6, 4206, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{"Status": {"ID": 134, "Name": "any_str"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (7, 4207, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{"Status": {"ID": 56, "Name": "any_str"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (8, 4208, null, 'GetJob', 200, '2018-09-09 09:09:08', null, '{"Status": {"ID": 171, "Name": "any_str"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (102, 4202, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4202
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false'),
    (103, 4203, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4203
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false'),
    (104, 4204, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4204
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false'),
    (105, 4205, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4205
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false'),
    (106, 4206, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4206
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false'),
    (107, 4207, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4207
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false'),
    (108, 4208, 'new', 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4208
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, 'false');