<?php
declare(strict_types=1);

namespace App\Service\Analytics;

use App\Core\Request;

class CookieConsentManager
{

    public const MAPS_COOKIE = 'maps_consent';

    public function __construct(private bool $secureCookie = true)
    {
    }

    public function getDecision(Request $request, string $cookieName = 'analytics_consent'): ?string
    {
        $decision = $request->getCookieParam($cookieName);

        return in_array($decision, ['accepted', 'rejected'], true)
            ? $decision
            : null;
    }

    public function saveDecision(string $decision, string $cookieName = 'analytics_consent'): bool {
        if(!in_array($decision, ['accepted', 'rejected'], true)) return false;

        $cookieSet = setCookie(
            name: $cookieName,
            value: $decision,
            expires_or_options: [
                'expires' => time() + (86400 * 365),
                'path' => '/',
                'secure' => $this->secureCookie,
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );

        return $cookieSet;
    }
}
