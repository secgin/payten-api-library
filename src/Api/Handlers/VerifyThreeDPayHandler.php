<?php

namespace YG\Payten\Api\Handlers;

use YG\Payten\Api\Helpers\HashHelper;
use YG\Payten\Core\Abstracts\Request\AbstractRequestHandler;
use YG\Payten\Core\Abstracts\Request\Request;
use YG\Payten\Core\Abstracts\Result\Result as ResultInterface;
use YG\Payten\Result;

class VerifyThreeDPayHandler extends AbstractRequestHandler
{

    public function handle(Request $request): ResultInterface
    {
        $storeKey = $this->config->get('storeKey');

        $postData = $request->getParams();
        $incomingHash = $postData['HASH'] ?? $postData['hash'] ?? '';
        $result = HashHelper::verifyHash($postData, $storeKey, $incomingHash);

        return $result
            ? Result::success([$postData])
            : Result::fail('400', 'Doğrulama başarısız');
    }
}