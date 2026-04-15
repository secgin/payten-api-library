<?php

namespace YG\Payten\Api;

use YG\Payten\Core\Abstracts\Request\AbstractRequest;

class GetOrderStatusDetail extends AbstractRequest
{
    public static function create(string $orderId): GetOrderStatusDetail
    {
        return new self([
            'Name' => '',
            'Password' => '',
            'ClientId' => '',
            'OrderId' => $orderId,
            'Extra' => [
                'ORDERHISTORY' => 'QUERY'
            ]
        ]);
    }
}