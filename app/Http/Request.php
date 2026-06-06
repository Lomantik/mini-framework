<?php

namespace App\Http;
class Request
{
    private array $queryParams;
    private array $bodyParams;
    private array $headers = [];
    private string $uri;
    private string $method;

    public function __construct() {
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $this->queryParams = $_GET;
        $this->bodyParams = $_POST;

        $this->bootstrapHeaders();
    }

    private function bootstrapHeaders(): void
    {
        if (function_exists('getallheaders')) {
            $this->headers = array_change_key_case(getallheaders(), CASE_LOWER);
            return;
        }

        foreach ($_SERVER as $name => $value) {
            if (str_starts_with($name, 'HTTP_')) {
                $key = str_replace(' ', '-', strtolower(substr($name, 5)));
                $this->headers[$key] = $value;
            }
        }
    }

    public function header(string $key, $default = null): ?string
    {
        $key = strtolower($key);
        return $this->headers[$key] ?? $default;
    }
    public function headers(): array
    {
        return $this->headers;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function input(string $key, $default = null)
    {
        return $this->bodyParams[$key] ?? $this->queryParams[$key] ?? $default;
    }

    public function all(): array
    {
        return array_merge($this->queryParams, $this->bodyParams);
    }
}
