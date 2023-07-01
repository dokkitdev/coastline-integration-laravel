INSERT INTO transaction_logs(id, job_id, handler, status, created_at, updated_at) VALUES
  (1, 9999, 'GetJob', 200, '2018-10-10 10:10:10', '2018-10-10 10:10:10');

INSERT INTO eicr_site_attachments_histories(id, sites_pulled_at, sites_count) VALUES
  (1, '2018-11-11', 10);

INSERT INTO budget_codes(id, code_id, name, work_stream, external_id, sandbox) VALUES
    (1, 34, 'Gas Responsive Repair', 'HeatCare', 'COSTCATEGORY-1016', true);