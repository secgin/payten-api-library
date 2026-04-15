<?php

namespace YG\Payten\Api;

use YG\Payten\Core\Abstracts\Request\AbstractRequest;

class VerifyThreeDPay extends AbstractRequest
{
    public static function create(array $postData): VerifyThreeDPay
    {
        return new self($postData);
    }
}