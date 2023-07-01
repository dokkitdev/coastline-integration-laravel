INSERT INTO transaction_logs(id, job_id, handle_status, handler, status, date, request, response, created_at, updated_at, service_connect_id, cp12_job) VALUES
    (3, 4215, null, 'BookSubcontractorOrderPost', 200, null, null, '{"SubcontractOrderId": 6545}', '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (4, 4215, 'retried', 'PatchJob', 422, null, '{"OrderNo":"CHX46446"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (5, 4215, 'retried', 'PatchJob', 422, null, '{"OrderNo":"CHX46446"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null),
    (6, 4215, 'retry', 'PatchJob', 422, null, '{"OrderNo":"CHX46446"}', null, '2018-10-10 10:10:10', '2018-10-10 10:10:10', null, null);