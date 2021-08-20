INSERT INTO transaction_logs(id, job_id, service_connect_id, handler, status, date, request, response, created_at, updated_at, handle_status, cp12_job) VALUES
  (1, 4213, null, 'PatchJob', 422, null, '{"OrderNo":"BF61728","DueDate":"2018-09-09","DueTime":"13:00"}',
  '{"errors":[{"path":null,"message":"This job is currently opened by Christopher Hughes . Please try again later","value":null}]}',
  '2018-11-05 10:40:11', '2018-11-05 10:40:11', 'retry', 'false'),
  (2, 4213, null, 'PatchJobCustomField_10', 422, null, '{"Value":"10118"}',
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
  '2018-11-11 11:11:11', '2018-11-11 11:11:11', 'new', null),
  (4, 4213, null, 'SalesOrderPatch', 500, null, '{"PrimaryOrderNumber":"BF64427","ContractExternalId":"CHL BlueFlame","OrderStatus":11,"CancelReason":"Job Cancelled","CancelDescription":"Job Cancelled"}',
  '{"Message":"An error has occurred.","ExceptionMessage":"Value cannot be null.\r\nParameter name: key","ExceptionType":"System.ArgumentNullException","StackTrace":"   at System.ThrowHelper.ThrowArgumentNullException(ExceptionArgument argument)\r\n   at System.Collections.Generic.Dictionary`2.FindEntry(TKey key)\r\n   at System.Collections.Generic.Dictionary`2.TryGetValue(TKey key, TValue& value)\r\n   at CD.WebServices.Services.ApiControllerSelector.SelectController(HttpRequestMessage request)\r\n   at System.Web.Http.Dispatcher.HttpControllerDispatcher.<SendAsync>d__1.MoveNext()"}',
  '2018-11-05 10:40:11', '2018-11-05 10:40:11', 'retry', 'false'),
  (5, 4213, null, 'BookSubcontractorOrderPost', 200, null, '{"PrimaryOrderNumber":"BF100952","SupplierExternalId":"S0452"}',
   '{"PrimaryOrderNumber":"BF100952","SupplierExternalId":"S0452","SupplierName":"Blue Flame - CHL","SubcontractOrderId":29101,"CustomerExternalId":"CHARLES023"}',
   '2018-11-11 11:11:11', '2018-11-11 11:11:11', null, null),
  (6, 4213, null, 'PatchJob', 422, null, '{"Tags":[108]}',
  '{"errors":[{"path":null,"message":"This job is currently opened by Christopher Hughes . Please try again later","value":null}]}',
  '2018-11-05 10:40:11', '2018-11-05 10:40:11', 'retry', 'false');

INSERT INTO eicr_site_attachments_histories(id, sites_pulled_at, sites_count) VALUES
  (1, '2018-11-11', 10);