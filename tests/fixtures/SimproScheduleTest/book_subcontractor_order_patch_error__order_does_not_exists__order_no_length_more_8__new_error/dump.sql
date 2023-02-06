INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4211, null, 'GetJob', 200, '2018-10-10 10:10:10', null, null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (10, 4211, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.schedule.created",
         "build": "enterprise-sandbox-uk.simprosuite.com",
         "description": "Job schedule #530 has been created.",
         "name": "Job schedule",
         "action": "created",
         "reference": {
             "companyID": 2,
             "jobID": 4211,
             "scheduleID": 530,
             "sectionID": 2362,
             "costCenterID": 2634
         },
         "date_triggered": "2019-12-22T07:58:37+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', null);