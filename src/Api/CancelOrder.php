<?php

namespace YG\Payten\Api;

use YG\Payten\Core\Abstracts\Request\AbstractRequest;

class CancelOrder extends AbstractRequest
{
    public static function create(string $orderId) : CancelOrder
    {
        return new self([
            'Name' => '',
            'Password' => '',
            'ClientId' => '',
            'Type' => 'Void',
            'OrderId' => $orderId,
        ]);
    }

    public static function createByTransactionId(string $transactionId) : CancelOrder
    {
        return new self([
            'Name' => '',
            'Password' => '',
            'ClientId' => '',
            'Type' => 'Void',
            'TransId' => $transactionId,
        ]);
    }
}