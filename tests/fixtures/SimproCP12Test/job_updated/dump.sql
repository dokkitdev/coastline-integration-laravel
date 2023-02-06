INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4213, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.created",
         "build": "enterprise-sandbox-uk.simprosuite.com",
         "description": "Job #4213 has been created.",
         "name": "Job",
         "action": "created",
         "reference": {
             "companyID": 2,
             "jobID": 4213
         },
         "date_triggered": "2019-12-18T12:35:47+00:00"
     }',
     '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'success', 'success'),
    (3, 46974, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.created",
         "build": "enterprise-sandbox-uk.simprosuite.com",
         "description": "Job #46974 has been created.",
         "name": "Job",
         "action": "created",
         "reference": {
             "companyID": 2,
             "jobID": 46974
         },
         "date_triggered": "2019-12-18T12:35:47+00:00"
     }',
     '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'success', 'success'),
    (4, 4213, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4213
         }
     }',
     '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'new', null),
    (5, 46974, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.stage.invoiced",
         "reference": {
             "companyID": 2,
             "jobID": 46974
         }
     }',
     '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'new', null);