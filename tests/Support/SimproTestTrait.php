<?php

namespace App\Tests\Support;

use Illuminate\Support\Arr;
use RonasIT\Support\Services\HttpRequestService;
use GuzzleHttp\Psr7\Response as GuzzleResponse;

trait SimproTestTrait
{
    use MockClassTrait;

    public function mockScheduleCreatedExceptionRequests()
    {
        return [
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_error.json'
                ]
            ]
        ];
    }

    public function mockScheduleCreatedSuccessRequests()
    {
        return [
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'SubcontractOrderId' => '6544',
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '02 Appointment made',
                        'Comments' => '02 Appointment made',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ]
        ];
    }

    public function mockEICRFilesSitesSaving()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_sites_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_sites_empty_response_success.json'
                ]
            ],
        ]);
    }

    public function mockCP12AttachmentsSaving()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_jobs_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_jobs_empty_response_success.json'
                ]
            ],
        ]);
    }

    public function mockUpdateLogHandle()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_site_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_attachments_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_attachment_base64file_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_site_attachments_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_site_attachment_base64file_response_success.json'
                ]
            ],
        ]);
    }

    public function mockEicrSiteAttachmentsHistory()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_sites_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_site_attachments_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_site_attachment_base64file_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'get_sites_empty_response_success.json'
                ]
            ],
        ]);
    }

    public function mockJobDeletedSuccessRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46438',
                        'SubcontractOrderId' => '6530',
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '06 Cancel Order',
                        'Comments' => '06 Cancel Order',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/SalesOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'ContractExternalId' => 'CHL BlueFlame',
                        'OrderStatus' => 11,
                        'CancelReason' => 'Job Cancelled',
                        'CancelDescription' => 'Job Cancelled'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'SalesOrderPatch_response_success.json'
                ]
            ]
        ]);
    }

    public function mockJobUpdatedSuccessRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                        'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/SalesOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'ContractExternalID' => 'CHL Blueflame'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSalesOrder_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'SubcontractOrderId' => '6544',
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '02 Appointment made',
                        'Comments' => '02 Appointment made',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_error.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'SubcontractOrderId' => '6544',
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '02 Appointment made',
                        'Comments' => '02 Appointment made',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'SubcontractOrderId' => '6544',
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '02 Appointment made',
                        'Comments' => '02 Appointment made',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_attachments_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_attachment_base64file_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_TestPostAuditAttachmentsSending.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                        'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_attachments_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_post_audit_attachment_base64file_response_1_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'get_job_post_audit_attachment_base64file_response_2_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'SubcontractOrderId' => '6544',
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '02 Appointment made',
                        'Comments' => '02 Appointment made',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                        'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/SalesOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'ContractExternalID' => 'CHL Blueflame'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSalesOrder_response_success.json'
                ]
            ],
        ]);
    }

    public function mockJobCreatedSuccessProjectJobRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_project_job.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/SalesOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 4213,
                        'SecondaryOrderNumber' => 4213,
                        'Customer' =>
                            array (
                                'ExternalId' => 'PARCENY019',
                                'OrganisationExternalId' => 'CHL',
                                'Name' => 'Harcourts',
                                'PrimaryAddress' =>
                                    array (
                                        'Line1' => 'Lewes Road',
                                        'City' => 'Essex',
                                        'Region' => '',
                                        'PostCode' => 'TN1 A4Q',
                                    ),
                                'PrimaryContact' =>
                                    array (
                                        'ExternalId' => 'PARCENY019',
                                        'FirstName' => '',
                                        'LastName' => '',
                                        'EmailAddress' => '',
                                    ),
                            ),
                        'ContractExternalId' => 'CHL Contractors',
                        'TargetDateUtc' => '2018-05-09',
                        'PriorityExternalId' => '20 Day Routine',
                        'OrderStatus' => 4,
                        'JobDescription' => '<div style="font-size: 10pt;"><span style="margin: 0px; padding: 0px; box-sizing: border-box;">This is a paragraph that would contain all the information for a job. This is a paragraph that would contain all the information for a job.This is a paragraph that would contain all the information for a job. This is a paragraph that would contain all the information for a job. This is a paragraph that would contain all the information for a job.This is a paragraph that would contain all the information for a job.</span></div>',
                        'JobCodes' =>
                            array (
                                0 =>
                                    array (
                                        'Code' => '001101',
                                        'Description' => 'Elect-Renovation',
                                        'ShortDescription' => 'Elect-Renovation',
                                        'StandardMinuteValue' => 60,
                                        'Quantity' => 1,
                                    ),
                            ),
                        'AutoCreateJobCodesForOrder' => true,
                        'TwoToAttend' => false,
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'SalesOrderPost_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46446',
                        'SupplierExternalId' => 'S0452',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPost_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/schedules/'),
                    $this->equalTo([
                        'pageSize' => 1,
                        'Reference' => '4213%'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSchedule_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46446',
                        'SupplierExternalId' => 'S0452',
                        'SupplierName' => 'Blue Flame - CHL',
                        'SubcontractOrderId' => 6545,
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '02 Appointment made',
                        'Comments' => '02 Appointment made',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
                    $this->equalTo([
                        'OrderNo' => 'CHX46446',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJob_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213/customFields/44'),
                    $this->equalTo([
                        'Value' => '6545',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJobCustomField_response_success.json'
                ]
            ],
        ]);
    }

    public function mockJobCreatedSuccessProjectJobRequestsOver500()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_project_job_over_500.json'
                ]
            ],
        ]);
    }

    public function mockJobCreatedSuccessWorkflow2Requests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/SalesOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'ContractExternalId' => 'CHL Contractors',
                        'SecondaryOrderNumber' => 4213,
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'SalesOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
        ]);
    }

    public function mockJobCreatedSuccessWorkflow1Requests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_CheckCustomer.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getJobArguments(),
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow1.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => $this->getSiteArguments(),
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/SalesOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 4213,
                        'SecondaryOrderNumber' => 4213,
                        'Customer' =>
                            array (
                                'ExternalId' => 'PARCENY019',
                                'OrganisationExternalId' => 'CHL',
                                'Name' => 'Harcourts',
                                'PrimaryAddress' =>
                                    array (
                                        'Line1' => 'Lewes Road',
                                        'City' => 'Essex',
                                        'Region' => '',
                                        'PostCode' => 'TN1 A4Q',
                                    ),
                                'PrimaryContact' =>
                                    array (
                                        'ExternalId' => 'PARCENY019',
                                        'FirstName' => '',
                                        'LastName' => '',
                                        'EmailAddress' => '',
                                    ),
                            ),
                        'ContractExternalId' => 'CHL Contractors',
                        'TargetDateUtc' => '2018-05-09',
                        'PriorityExternalId' => '20 Day Routine',
                        'OrderStatus' => 4,
                        'JobDescription' => '<div style="font-size: 10pt;"><span style="margin: 0px; padding: 0px; box-sizing: border-box;">This is a paragraph that would contain all the information for a job. This is a paragraph that would contain all the information for a job.This is a paragraph that would contain all the information for a job. This is a paragraph that would contain all the information for a job. This is a paragraph that would contain all the information for a job.This is a paragraph that would contain all the information for a job.</span></div>',
                        'JobCodes' =>
                            array (
                                0 =>
                                    array (
                                        'Code' => '001101',
                                        'Description' => 'Elect-Renovation',
                                        'ShortDescription' => 'Elect-Renovation',
                                        'StandardMinuteValue' => 60,
                                        'Quantity' => 1,
                                    ),
                            ),
                        'AutoCreateJobCodesForOrder' => true,
                        'TwoToAttend' => false,
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'SalesOrderPost_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46446',
                        'SupplierExternalId' => 'S0452',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPost_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/schedules/'),
                    $this->equalTo([
                        'pageSize' => 1,
                        'Reference' => '4213%'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSchedule_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/BookSubcontractorOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46446',
                        'SupplierExternalId' => 'S0452',
                        'SupplierName' => 'Blue Flame - CHL',
                        'SubcontractOrderId' => 6545,
                        'CustomerExternalId' => 'PARCENY019',
                        'CategoryExternalId' => '02 Appointment made',
                        'Comments' => '02 Appointment made',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
                    $this->equalTo([
                        'OrderNo' => 'CHX46446',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJob_response_error.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213/customFields/44'),
                    $this->equalTo([
                        'Value' => '6545',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJobCustomField_response_success.json'
                ]
            ],
        ]);
    }

    public function mockRetryTransactionsRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => $this->getSimproTokenArguments(),
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
                    $this->equalTo([
                        'OrderNo' => 'CHX46446',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJob_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213/customFields/44'),
                    $this->equalTo([
                        'Value' => '6545',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJobCustomField_response_error.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213/customFields/44'),
                    $this->equalTo([
                        'Value' => '6545',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJobCustomField_response_error.json'
                ]
            ],
            [
                'type' => 'post',
                'arguments' => $this->getServiceConnectTokenArguments(),
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/API/SalesOrder'),
                    $this->equalTo([
                        'PrimaryOrderNumber' => 'CHX46445',
                        'ContractExternalId' => 'CHL BlueFlame',
                        'OrderStatus' => 11,
                        'CancelReason' => 'Job Cancelled',
                        'CancelDescription' => 'Job Cancelled'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json; version=3',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 3ir7kLFPEdB6iTso1rC_aGXNyuCPYl19s2dshd9tj1ZIb6L0Drw86G2-MR0MQiHvX9lfGqeAUTeFpzAd94jIt3jQy-h0A1jw0fYK_Z1dlfnuFoDLJwRBj4mjClatr27T7w2Ic9pos4eGAIkZwTHLIni82-8NpDBubU76xAFS9wfq_i9_Osm0a1haqJENWVbxdbkAj9e_kWsQ4C2f_YxmQ9deBPnWgG6ixKHfABspeNmWCitE71NSp-StcUIBRHqjzrijL3tH7i5dGaliNbIEcU0A9VA7_xe0G70uVeS4vG6Pa6G9mR-JL6MRBU0Fzf4ZDcB1WQzKD4uyJtpbH5E70QrCB9sNsDTub-Du_dVkkOMUp_a_5B5So1nxvPicYdEDjzwYb8iZkt5Gz5i7H_WRzxxtEorbxoQybbMjkIJOp20NstJTnS9UFdDMHlaaeP6fIfrbjW_qLYECQNDFDyuQDbzWsrC4fRnIU6ivDH58QVnZ4c-oQpNEm3IbCJT8Zed1',
                    ])
                ],
                'response' => [
                    'fixture' => 'SalesOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
                    $this->equalTo([
                        'Tags' => [108],
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJob_response_success.json'
                ]
            ],
        ]);
    }

    protected function getSimproTokenArguments()
    {
        return [
            $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/oauth2/token'),
            $this->equalTo([
                'grant_type' => 'client_credentials',
                'client_id' => '3f9f54e78b4adea956c14f6582b5cd',
                'client_secret' => 'e6acde1064',
            ]),
            $this->equalTo([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
        ];
    }

    protected function getServiceConnectTokenArguments()
    {
        return [
            $this->equalTo('https://api-qa-customer.clouddialogs.com/WS-API/token'),
            $this->equalTo([
                'grant_type' => 'password',
                'username' => 'coastline-qa@clouddialogs.com',
                'password' => 'b707hy&IZoc$^hO2xDBv',
            ]),
            $this->equalTo([
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])
        ];
    }

    protected function getJobArguments()
    {
        return [
            $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
            $this->equalTo([
                'display' => 'all',
            ]),
            $this->equalTo([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
            ])
        ];
    }

    protected function getSiteArguments()
    {
        return [
            $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/6023'),
            $this->equalTo(null),
            $this->equalTo([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer b654dbdd37ab1bb98bd41773912313ba95751bb1',
            ])
        ];
    }

    public function collapseMocks(array $requestsChain = [])
    {
        $collapsedRequests = collect($requestsChain)->collapse()->toArray();

        $this->mockHttpRequestService($collapsedRequests);
    }

    protected function mockHttpRequestService(array $requestsChain = [], $className = HttpRequestService::class)
    {
        $mock = $this->createHttpRequestServiceMock([], $className);

        foreach ($requestsChain as $index => $request) {
            $returnMethod = 'willReturn';

            $response = $this->makeResponse(Arr::get($request, 'response.fixture'));

            $mock
                ->expects($this->at($index))
                ->method("send{$request['type']}")
                ->$returnMethod($response);
        }

        $this->app->instance($className, $mock);
    }

    protected function makeResponse($fixture = null)
    {
        $response = is_array($fixture) ? json_encode($fixture) : $this->getJsonFixture($fixture, true);

        $status = $response['status'];
        $headers = ['Date' => Arr::get($response, 'date')];
        $response = $response['content'];

        return new GuzzleResponse($status, $headers, $response);
    }

    private function createHttpRequestServiceMock($additionalMethods = [], $className = HttpRequestService::class)
    {
        $methods = array_merge($additionalMethods, [
            'sendGet',
            'sendPost',
            'sendPut',
            'sendDelete',
            'sendPatch'
        ]);

        return $this->getMockBuilder($className)->setMethods($methods)->getMock();
    }
}
