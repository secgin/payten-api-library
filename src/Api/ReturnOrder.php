<?php

namespace YG\Payten\Api;

use YG\Payten\Core\Abstracts\Request\AbstractRequest;

class ReturnOrder extends AbstractRequest
{
    public static function create(string $orderId, ?float $total = null) : ReturnOrder
    {
        $params = [
            'Name' => '',
            'Password' => '',
            'ClientId' => '',
            'Type' => 'Credit',
            'OrderId' => $orderId,
        ];

        if ($total !== null)
            $params['Total'] = $total;

        return new self($params);
    }
}