<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

readonly class Config
{
    public function __construct(private array $config)
    {
    }

    public function getDbConfig(): array
    {
        $dbConfig = $this->config['db'] ?? [];

        foreach ([
            'host' => 'DB_HOST',
            'database' => 'DB_DATABASE',
            'user' => 'DB_USERNAME',
            'password' => 'DB_PASSWORD',
        ] as $key => $variable) {
            if (!isset($dbConfig[$key]) || !is_string($dbConfig[$key]) || $dbConfig[$key] === '') {
                throw new RuntimeException('Brak konfiguracji ' . $variable . '.');
            }
        }

        return $dbConfig;
    }

    public function getEnv(): string
    {
        return $this->config['env'] ?? 'prod';
    }

    public function getSeoConfig(): array
    {
        return $this->config['seo'] ?? [];
    }

    public function getRedirectsConfig(): array
    {
        return $this->config['redirects'] ?? [];
    }

    public function getUrl(): string
    {
        $url = $this->config['app_url'] ?? '';

        if ($url === '') {
            throw new RuntimeException('Brak konfiguracji APP_URL.');
        }

        return rtrim($url, '/');
    }

    public function getTemplatesPath(): string
    {
        return $this->config['paths']['templates'] ?? dirname(__DIR__, 2) . '/templates';
    }

    public function getUploadDir(): string
    {
        return $this->config['paths']['uploads_dir'] ?? dirname(__DIR__, 2) . '/public/uploads';
    }

    public function getUploadUrl(): string
    {
        return $this->config['paths']['uploads_url'] ?? '/uploads';
    }

    public function getMaxUploadSize(): int
    {
        return $this->config['app_settings']['upload_max_size'] ?? 3_000_000;
    }

    public function getFilePrefix(): string
    {
        return $this->config['app_settings']['file_prefix'] ?? 'karate_';
    }

    public function getDashboardRoute(): string
    {
        return $this->config['app_settings']['dashboard_route'] ?? '/dashboard';
    }

    public function getLoginRoute(): string
    {
        return $this->config['app_settings']['login_route'] ?? '/auth/login';
    }

    public function getHomeRoute(): string
    {
        return $this->config['app_settings']['home_route'] ?? '/';
    }

    public function getRoutesPath(): string
    {
        return $this->config['paths']['routes'] ?? dirname(__DIR__, 2) . '/config/routes.php';
    }

    public function getMailConfig(): array
    {
        return $this->config['mail'] ?? [];
    }

    public function getTurnstileConfig(): array
    {
        return $this->config['turnstile'] ?? [];
    }

    public function getRedisConfig(): array {
        return $this->config['redis'] ?? [];
    }

    public function getCsrfTokenName(): string
    {
        return $this->config['app_settings']['csrf_token_name'] ?? 'csrf_token';
    }

    public function getCsrfPrefix(): string
    {
        return $this->config['app_settings']['csrf_prefix'] ?? 'csrf_token_';
    }

    public function getNotificationMessages(): array
    {
        return $this->config['notifications'] ?? [];
    }

    public function getItemsPerPage(): int
    {
        return $this->config['app_settings']['items_per_page'] ?? 10;
    }

}
