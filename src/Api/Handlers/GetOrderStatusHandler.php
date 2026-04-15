<?php

namespace YG\Payten\Api\Handlers;

use YG\Payten\Core\Abstracts\Request\AbstractRequestHandler;
use YG\Payten\Core\Abstracts\Request\Request;
use YG\Payten\Core\Abstracts\Result\Result as ResultInterface;
use YG\Payten\Core\Helpers\XmlHelper;
use YG\Payten\Core\Http\HttpRequest;
use YG\Payten\Result;

class GetOrderStatusHandler extends AbstractRequestHandler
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
        if (!$httpResult->isSuccess())
            return Result::failByHttpResult($httpResult);

        $data = XmlHelper::toArray($httpResult->getContent());

        $orderStatus = $data['Extra']['ORDERSTATUS'] ?? null;
        if ($orderStatus)
        {
            $data['Extra']['ORDERSTATUS'] = $this->parseKeyValueResponse($orderStatus);
        }

        return Result::success($data);
    }

    private function parseKeyValueResponse(string $input): array
    {
        $result = [];

        // 1. Tab ile parçala
        $segments = explode("\t", $input);

        foreach ($segments as $segment) {
            // Boş segmentleri atla
            if (trim($segment) === '') {
                continue;
            }

            // 2. İlk ":" karakterine göre ayır (value içinde : olabilir)
            $parts = explode(':', $segment, 2);

            if (count($parts) === 2) {
                [$key, $value] = $parts;

                $result[trim($key)] = trim($value);
            }
        }

        return $result;
    }
}