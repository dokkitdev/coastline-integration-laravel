INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4213, null, 'GetJob', 200, '2018-10-10 10:10:10', null, null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (3, 4213, null, 'GetJob', 200, '2018-10-10 10:10:10', null, null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (4, 46944, null, 'GetJob', 200, '2018-10-10 10:10:10', null, null,'2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (5, 4213, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.schedule.created",
         "build": "enterprise-sandbox-uk.simprosuite.com",
         "description": "Job schedule #530 has been created.",
         "name": "Job schedule",
         "action": "created",
         "reference": {
             "companyID": 2,
             "jobID": 4213,
             "scheduleID": 530,
             "sectionID": 2362,
             "costCenterID": 2634
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', null),
    (6, 4213, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.schedule.created",
         "build": "enterprise-sandbox-uk.simprosuite.com",
         "description": "Job schedule #530 has been created.",
         "name": "Job schedule",
         "action": "created",
         "reference": {
             "companyID": 2,
             "jobID": 4213,
             "scheduleID": 530,
             "sectionID": 2362,
             "costCenterID": 2634
         },
         "date_triggered": "2018-10-10T10:10:10+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', null);