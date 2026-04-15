<?php

namespace YG\Payten\Api;

use YG\Payten\Api\Handlers\GetOrderStatusDetailHandler;
use YG\Payten\Api\Handlers\GetOrderStatusHandler;
use YG\Payten\Api\Handlers\RequestHandler;
use YG\Payten\Api\Handlers\ThreeDPayHandler;
use YG\Payten\Api\Handlers\VerifyThreeDPayHandler;
use YG\Payten\Core\Abstracts\AbstractApiClient;

class ApiClient extends AbstractApiClient
{
    protected function getRequestHandlerClasses(): array
    {
        return [
            'threeDPay' => ThreeDPayHandler::class,
            'verifyThreeDPay' => VerifyThreeDPayHandler::class,
            'getOrderStatus' => GetOrderStatusHandler::class,
            'getOrderStatusDetail' => GetOrderStatusDetailHandler::class,
            'cancelOrder' => RequestHandler::class,
            'returnOrder' => RequestHandler::class
        ];
    }
}