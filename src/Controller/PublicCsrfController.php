<?php
declare(strict_types=1);

namespace App\Controller;

final class PublicCsrfController extends AbstractController
{
    public function csrfTokenAction(): void
    {
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store, private');
        header('Content-Type: application/json; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');

        echo json_encode(
            ['token' => $this->csrfMiddleware->generateToken()],
            JSON_THROW_ON_ERROR,
        );
    }
}