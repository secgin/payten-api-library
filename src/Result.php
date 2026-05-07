<?php

namespace YG\Payten;

use YG\Payten\Core\Abstracts\Http\HttpResult;
use YG\Payten\Core\Abstracts\Result\AbstractResult;
use YG\Payten\Core\Helpers\XmlHelper;
use YG\Payten\Core\WrapperModel;

/**
 * @property-read int    $statusCode
 * @property-read string $statusDescription
 */
class Result extends AbstractResult
{
    private bool $success;
    private string $errorCode = '';
    private string $errorMessage = '';

    public static function create(HttpResult $httpResult): Result
    {
        if ($httpResult->isSuccess())
            return self::success(XmlHelper::toArray($httpResult->getContent()));

        return self::fail($httpResult->getHttpCode(), $httpResult->getContent());
    }

    public static function success($data): Result
    {
        $result = new self();
        $result->success = true;
        $result->data = new WrapperModel($data);
        return $result;
    }

    public static function fail(?string $errorCode, ?string $errorMessage): Result
    {
        $instance = new self();
        $instance->success = false;
        $instance->errorCode = $errorCode;
        $instance->errorMessage = $errorMessage;
        return $instance;
    }

    public static function failByHttpResult(HttpResult $httpResult): Result
    {
        return self::fail($httpResult->getHttpCode(), $httpResult->getContent());
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }

    public function getData()
    {
        return $this->data;
    }

    public function __get($name)
    {
        if (!is_object($this->data) and !is_array($this->data))
            return null;

        if ($name == 'data')
            return new WrapperModel($this->data->data ?? $this->data);

        $propertyName = $name;

        if (isset($this->data->$propertyName))
            return $this->data->$propertyName;

        if (isset($this->data->$propertyName))
            return $this->data->$propertyName;

        return parent::__get($name);
    }
}