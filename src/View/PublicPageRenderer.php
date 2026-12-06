<?php

declare(strict_types=1);

namespace App\View;

use App\Core\ContextController;
use App\Seo\PublicPageMetadata;
use App\Seo\SearchIndexing;
use App\Service\Analytics\CookieConsentManager;
use App\Service\Contracts\ContactProviderInterface;

readonly class PublicPageRenderer
{
    public function __construct(
        private ContextController        $context,
        private ContactProviderInterface $contactProvider,
    ) {
    }

    public function render(array $pageSpecificParams): void
    {
        $cookieConsentManager = new CookieConsentManager();


        $globalParams = [
            'contact' => $this->contactProvider->getContact(),
            'csrf_token' => $this->context->csrfMiddleware->generateToken(),
            'flash_public' => $this->context->sessionManager->getFlash('public'),
            'base_url' => $this->context->config->getUrl(),
            'analytics_consent' => $cookieConsentManager->getDecision(
                $this->context->request
            ),
            'maps_consent' => $cookieConsentManager->getDecision(
                $this->context->request,
                CookieConsentManager::MAPS_COOKIE,
            ),
            'turnstile_site_key' => $this->context->config->getTurnstileConfig()['site_key'] ?? '',
        ];

        $finalParams = array_merge($globalParams, $pageSpecificParams);
        $finalParams['seo'] = PublicPageMetadata::forPage(
            $finalParams,
            $this->context->config->getUrl(),
            (new SearchIndexing($this->context->config))->isAllowed($this->context->request),
        );

        $this->context->view->renderPageView($finalParams);
    }
}
