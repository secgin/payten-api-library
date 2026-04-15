<?php

namespace YG\Payten\Api\Handlers;

use YG\Payten\Core\Abstracts\Request\AbstractRequestHandler;
use YG\Payten\Core\Abstracts\Request\Request;
use YG\Payten\Core\Abstracts\Result\Result as ResultInterface;
use YG\Payten\Core\Http\HttpRequest;
use YG\Payten\Result;

class RequestHandler extends AbstractRequestHandler
{
    public function handle(Request $request): ResultInterface
    {
        $params = $request->getParams();
        $params['Name'] = $this->config->get('username');
        $params['Password'] = $this->config->get('password');
        $params['ClientId'] = $this->config->get('clientId');

        $httpRequest = HttpRequest::post('/api')
            ->setData($params);

        $httpResult = $this->httpClient->send($httpRequest);

        return Result::create($httpResult);
    }
}