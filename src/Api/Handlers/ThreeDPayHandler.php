<?php

namespace YG\Payten\Api\Handlers;

use YG\Payten\Api\Helpers\HashHelper;
use YG\Payten\Core\Abstracts\Request\AbstractRequestHandler;
use YG\Payten\Core\Abstracts\Request\Request;
use YG\Payten\Core\Abstracts\Result\Result as ResultInterface;
use YG\Payten\Result;

class ThreeDPayHandler extends AbstractRequestHandler
{

    public function handle(Request $request): ResultInterface
    {
        $postData = $request->getParams();
        $postData['clientid'] = $this->config->get('clientId');
        $postData['hash'] = HashHelper::createHash($postData, $this->config->get('storeKey'));

        //echo '<pre>';print_r($postData);die();
        return Result::success([
            'postData' => $postData,
            'postUrl' => $this->config->get('hostAddress') . '/est3Dgate'
        ]);
    }
}