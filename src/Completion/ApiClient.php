<?php

namespace YG\Payten\Completion;

use YG\Payten\Api\CancelOrder;
use YG\Payten\Api\GetOrderStatus;
use YG\Payten\Api\GetOrderStatusDetail;
use YG\Payten\Api\ReturnOrder;
use YG\Payten\Api\ThreeDPay;
use YG\Payten\Api\VerifyThreeDPay;
use YG\Payten\Core\Abstracts\Result\Result;

/**
 * @method Result|ThreeDPayResult threeDPay(ThreeDPay $request)
 * @method Result verifyThreeDPay(VerifyThreeDPay $request)
 * @method Result|GetOrderStatusResult getOrderStatus(GetOrderStatus $request)
 * @method Result|GetOrderStatusDetailResult getOrderStatusDetail(GetOrderStatusDetail $request)
 * @method Result|CancelOrderResult cancelOrder(CancelOrder $request)
 * @method Result|ReturnOrderResult returnOrder(ReturnOrder $request)
 */
interface ApiClient
{

}