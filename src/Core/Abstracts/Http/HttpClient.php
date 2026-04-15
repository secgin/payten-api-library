<?php

namespace YG\Payten\Core\Abstracts\Http;

interface HttpClient
{
    public function send(HttpRequest $httpRequest): HttpResult;
}