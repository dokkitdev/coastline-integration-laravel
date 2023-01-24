INSERT INTO eicr_site_attachments_histories(id, sites_pulled_at, sites_count) VALUES
    (1, '2018-11-11', 10);

INSERT INTO transaction_logs(id, job_id, handler, status, handle_status, created_at, updated_at) VALUES
    (1,  123, 'UpdateNumberOfVisits',       200, 'new',         '2018-10-10 10:10:10', '2018-10-10 10:10:10'),           --success,one_schedules_page
    (2,  124, 'UpdateNumberOfVisits',       200, 'any-not-new', '2018-10-10 10:10:10', '2018-10-10 10:10:10'),
    (4,  125, 'UpdateNumberOfVisits',       200, 'new',         '2018-10-10 10:10:10', '2018-10-10 10:10:10'),           --success,no_schedules
    (5,  126, 'AnyNotUpdateNumberOfVisits', 200, 'new',         '2018-10-10 10:10:10', '2018-10-10 10:10:10'),
    (6,  127, 'UpdateNumberOfVisits',       200, 'new',         '2018-10-10 10:10:10', '2018-10-10 10:10:10'),           --error,request_schedules
    (7,  128, 'UpdateNumberOfVisits',       200, 'any-not-new', '2018-10-10 10:10:10', '2018-10-10 10:10:10'),
    (8,  129, 'UpdateNumberOfVisits',       200, 'new',         '2018-10-10 10:10:10', '2018-10-10 10:10:10'),           --error,update_custom_field
    (9,  130, 'UpdateNumberOfVisits',       200, 'any-not-new', '2018-10-10 10:10:10', '2018-10-10 10:10:10'),
    (10, 131, 'UpdateNumberOfVisits',       200, 'new',         '2018-10-10 10:10:10', '2018-10-10 10:10:10');           --success,multiple_schedules_pages