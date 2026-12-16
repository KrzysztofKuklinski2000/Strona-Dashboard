<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    private array $routeParams = [];

    public function __construct(
        private readonly array $get,
        private readonly array $post,
        private readonly array $server,
        private readonly array $files = [],
        private readonly array $cookies = [],
    )
    {
    }

    public function getQueryParam(string $name, $default = null): mixed
    {
        return $this->get[$name] ?? $default;
    }

    public function getFormParam(string $name, $default = null): mixed
    {
        return $this->post[$name] ?? $default;
    }

    public function getFormData(): array
    {
        return $this->post;
    }

    public function getServerParam(string $key, $default = null): mixed
    {
        return $this->server[$key] ?? $default;
    }

    public function getClientIp(): ?string {
        $ip = $this->getServerParam('REMOTE_ADDR');

        return (is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP)) !== false ? $ip : null;
    }

    public function getFile(string $name, $default = null): mixed
    {
        return $this->files[$name] ?? $default;
    }

    public function getMethod(): string
    {
        return $this->server['REQUEST_METHOD'] ?? 'GET';
    }

    public function isPost(): bool
    {
        return $this->getMethod() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->getMethod() === 'GET';
    }

    public function hasPost(): bool
    {
        return !empty($this->post);
    }

    public function setRouteParams(array $params): void
    {
        $this->routeParams = $params;
    }

    public function getRouteParam(string $key, $default = null): mixed
    {
        return $this->routeParams[$key] ?? $default;
    }

    public function getCookieParam(string $name, mixed $default = null): mixed {
        return $this->cookies[$name] ?? $default;
    }
}
