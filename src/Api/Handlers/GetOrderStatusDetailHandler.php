<?php

namespace YG\Payten\Api\Handlers;

use YG\Payten\Core\Abstracts\Request\AbstractRequestHandler;
use YG\Payten\Core\Abstracts\Request\Request;
use YG\Payten\Core\Abstracts\Result\Result as ResultInterface;
use YG\Payten\Core\Helpers\XmlHelper;
use YG\Payten\Core\Http\HttpRequest;
use YG\Payten\Result;

class GetOrderStatusDetailHandler extends AbstractRequestHandler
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

        $trxCount = $data['Extra']['TRXCOUNT'] ?? 0;

        $items = [];
        for ($i = 1; $i <= $trxCount; $i++)
        {
            $row = $data['Extra']['TRX' . $i] ?? null;
            if (empty($row)) continue;

            $trx = explode("\t", $row);

            $items[] = [
                "CHARGE_TYPE_CD" => $trx[0] ?? null,
                "TRANS_STAT" => $trx[1] ?? null,
                "ORIG_TRANS_AMT" => $trx[2] ?? null,
                "CAPTURE_AMT" => $trx[3] ?? null,
                "AUTH_DTTM" => $trx[4] ?? null,
                "CAPTURE_DTTM" => $trx[5] ?? null,
                "VOID_DTTM" => $trx[6] ?? null,
                "HOST_REF_NUM" => $trx[7] ?? null,
                "AUTH_CODE" => $trx[8] ?? null,
                "PROC_RET_CD" => $trx[9] ?? null,
                "TRANS_ID" => $trx[10] ?? null,
                "SETTLEID" => $trx[11] ?? null,
            ];
        }
        $data['Extra']['items'] = $items;

        return Result::success($data);
    }
}