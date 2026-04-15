<?php

namespace YG\Payten\Core\Abstracts\Config;

interface Config
{
    public function get(string $key): string;

    public function set(string $key, $value);
}