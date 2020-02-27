<?php

namespace App\Http\Requests\ServiceConnect;

use App\Http\Requests\Request;

class WebhookRequest extends Request
{
    public function rules()
    {
        return [
            'OrderNo' => 'required|string',
            'UPRNCustomField' => 'required|string',
            'DueDate' => 'required|string',
            'ResponseTime' => 'required|string',
            'JobDescription' => 'required|string',
            'SubcontractOrderId' => 'string',
        ];
    }
}