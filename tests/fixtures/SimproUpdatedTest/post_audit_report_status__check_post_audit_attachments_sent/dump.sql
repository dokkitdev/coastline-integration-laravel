INSERT INTO sent_post_audit_attachments(id, simpro_job_id, simpro_attachment_id, created_at, updated_at) VALUES
    (1, 46944, 'test_post_audit_report_1', '2018-10-10 10:10:10', '2018-10-10 10:10:10'),
    (2, 4214, 'test_post_audit_report_2', '2018-10-10 10:10:10', '2018-10-10 10:10:10'),
    (3, 46944, 'test_post_audit_report_3', '2018-10-10 10:10:10', '2018-10-10 10:10:10'),
    (4, 4214, 'test_post_audit_report_4', '2018-10-10 10:10:10', '2018-10-10 10:10:10');

INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
    (2, 4214, null, 'GetJob', 200, '2019-12-20 08:30:14', null, '{"Status":{"ID":10,"Name":"4a. Job : In Progress"}}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),

    (102, 4214, null, 'SimproWebhook', 200, null, null,
     '{
         "ID": "job.status",
         "reference": {
             "companyID": 2,
             "jobID": 4214
         },
         "date_triggered": "2019-12-18T12:35:47+00:00"
     }',
     '2018-10-10 10:10:10', '2018-10-10 10:10:10', 'new', 'false');