INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4211, null, 'GetJob', 200, '2018-10-10 10:10:10', null, null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (3, 4212, null, 'GetJob', 200, '2018-10-10 10:10:10', null, null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (4, 4213, null, 'GetJob', 200, '2018-10-10 10:10:10', null, null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (5, 4211, null, 'BookSubcontractorOrderPatch', 400, '2019-12-20 08:30:14',
     '{"CategoryExternalId": "07 Ready To Invoice"}', null,
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (6, 4212, null, 'BookSubcontractorOrderPatch', 400, '2019-12-20 08:30:14',
     '{"CategoryExternalId": "07 Ready To Invoice"}', null,
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (7, 4212, null, 'BookSubcontractorOrderPatch', 200, '2019-12-20 08:30:14',
     '{"CategoryExternalId": "07 Ready To Invoice"}', null,
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (8, 4212, null, 'BookSubcontractorOrderPatch', 200, '2019-12-20 08:30:14',
     '{"CategoryExternalId": "Any not ready to invoice"}', null,
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (9, 4213, null, 'BookSubcontractorOrderPatch', 200, '2019-12-20 08:30:14',
     '{"CategoryExternalId": "Any not ready to invoice"}', null,
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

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
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', null),
    (11, 4212, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.schedule.created",
         "build": "enterprise-sandbox-uk.simprosuite.com",
         "description": "Job schedule #530 has been created.",
         "name": "Job schedule",
         "action": "created",
         "reference": {
             "companyID": 2,
             "jobID": 4212,
             "scheduleID": 530,
             "sectionID": 2362,
             "costCenterID": 2634
         },
         "date_triggered": "2019-12-22T07:58:37+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', null),
    (12, 4213, null, 'SimproWebhook', 200, null, null,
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
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', null);