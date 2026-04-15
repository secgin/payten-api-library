<?php

namespace YG\Payten\Core\Abstracts;

use Exception;
use YG\Payten\Core\Abstracts\Config\Config;
use YG\Payten\Core\Abstracts\Http\HttpClient;
use YG\Payten\Core\Abstracts\Request\AbstractRequestHandler;
use YG\Payten\Core\Abstracts\Result\Result;
use YG\Payten\Core\Abstracts\Services\AccessTokenStorage;
use YG\Payten\Core\Http\CurlHttpClient;
use YG\Payten\Core\Services\SessionAccessTokenStorage;

/**
 * @property-read HttpClient $httpClient
 */
abstract class AbstractApiClient
{
    protected Config $config;

    private HttpClient $httpClient;

    private array $requestHandlerClasses;

    private array $decoratorHandlerClasses;

    public function __construct(Config $config, HttpClient $httpClient = null)
    {
        $this->config = $config;
        $this->httpClient = $httpClient ?? new CurlHttpClient($config->get('hostAddress'));
        $this->requestHandlerClasses = $this->getRequestHandlerClasses();
        $this->decoratorHandlerClasses = [];
    }

    public function setDecoratorHandlerClasses(array $decoratorHandlerClasses): void
    {
        $this->decoratorHandlerClasses = $decoratorHandlerClasses;
    }

    protected abstract function getRequestHandlerClasses(): array;

    private function hasRequestHandlerClass(string $name): bool
    {
        return isset($this->requestHandlerClasses[$name]);
    }

    /**
     * @param $name
     *
     * @return mixed|AbstractRequestHandler
     */
    protected function getRequestHandler($name)
    {
        $requestHandlerClass = $this->requestHandlerClasses[$name];
        $handler = new $requestHandlerClass();
        if ($handler instanceof AbstractRequestHandler)
        {
            $handler->setConfig($this->config);
            $handler->setHttpClient($this->httpClient);
        }
        return $handler;
    }

    protected function handle(string $requestName, $request): Result
    {
        $handler = $this->getRequestHandler($requestName);

        if (array_key_exists($requestName, $this->decoratorHandlerClasses))
            $handler = new $this->decoratorHandlerClasses[$requestName]($handler);

        return $handler->handle($request);
    }

    #region Magic Methods

    /**
     * @throws Exception
     */
    public function __get($name)
    {
        if ($name == 'httpClient')
            return $this->httpClient;

        throw new Exception('Undefined property via __get() (' . $name . ')');
    }

    /**
     * @throws Exception
     */
    public function __call($name, $arguments)
    {
        if ($this->hasRequestHandlerClass($name))
            return $this->handle($name, $arguments[0] ?? null);

        throw new Exception('Method not found (' . $name . ')');
    }
    #endregion
}