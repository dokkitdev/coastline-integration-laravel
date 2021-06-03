INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
  (1, 4213, null, 'SimproWebhook', 200, null, null,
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
  (2, 46974, null, 'SimproWebhook', 200, null, null,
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
  (3, 4213, null, 'SimproWebhook', 200, null, null,
  '{
        "ID": "job.updated",
        "build": "enterprise-sandbox-uk.simprosuite.com",
        "description": "Job #4213 has been updated.",
        "name": "Job",
        "action": "updated",
        "reference": {
            "companyID": 2,
            "jobID": 4213
        },
        "date_triggered": "2019-12-19T15:05:32+00:00"
  }',
  '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'new', 'reparse'),
  (4, 46974, null, 'SimproWebhook', 200, null, null,
  '{
        "ID": "job.updated",
        "build": "enterprise-sandbox-uk.simprosuite.com",
        "description": "Job #46974 has been updated.",
        "name": "Job",
        "action": "updated",
        "reference": {
            "companyID": 2,
            "jobID": 46974
        },
        "date_triggered": "2019-12-19T15:05:32+00:00"
  }',
  '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'new', 'false');

INSERT INTO eicr_site_attachments_histories(id, sites_pulled_at, sites_count) VALUES
  (1, '2018-11-11', 10);