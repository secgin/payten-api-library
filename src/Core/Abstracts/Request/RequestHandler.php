<?php

namespace YG\Payten\Core\Abstracts\Request;

use YG\Payten\Core\Abstracts\Result\Result as ResultInterface;

interface RequestHandler
{
    public function handle(Request $request): ResultInterface;
}