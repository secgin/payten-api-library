<?php

namespace YG\Payten\Api;

use YG\Payten\Core\Abstracts\Request\AbstractRequest;

class GetOrderStatus extends AbstractRequest
{
    public static function create(string $orderId): GetOrderStatus
    {
        return new self([
            'Name' => '',
            'Password' => '',
            'ClientId' => '',
            'OrderId' => $orderId,
            'Extra' => [
                'ORDERSTATUS' => 'QUERY'
            ]
        ]);
    }
}