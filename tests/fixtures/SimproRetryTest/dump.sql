INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
  (1, 4213, null, 'PatchJob', 422, null, '{"OrderNo":"BF61728","DueDate":"2018-09-09","DueTime":"13:00:15"}',
  '{"errors":[{"path":null,"message":"This job is currently opened by Christopher Hughes . Please try again later","value":null}]}',
  '2018-11-05 10:40:11', '2018-11-05 10:40:11', 'retry', 'false'),
  (2, 4213, null, 'PatchJobCustomField', 422, null, '{"Value":"10118"}',
  '{"errors":[{"path":null,"message":"This job is currently opened by Christopher Hughes . Please try again later","value":null}]}',
  '2018-11-05 10:40:11', '2018-11-05 10:40:11', 'retry', 'false'),
  (3, 4213, null, 'SimproWebhook', 200, null, null,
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
        "date_triggered": "2019-12-22T07:58:37+00:00"
  }',
  '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'new', null);