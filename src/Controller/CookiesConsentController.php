<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\ContextController;
use App\DTO\Auth\UserDto;
use App\Repository\Analytics\UniqueVisitorRepository;
use App\Service\Analytics\CookieConsentManager;
use App\Service\Analytics\UniqueVisitorTracker;
use App\Service\Analytics\VisitorCookieManager;
use EasyCSRF\Exceptions\InvalidCsrfTokenException;
use JsonException;

class CookiesConsentController extends AbstractController
{
    public function __construct(
        private readonly CookieConsentManager $cookieConsentManager,
        private readonly VisitorCookieManager $visitorCookieManager,
        private readonly UniqueVisitorTracker $uniqueVisitorTracker,
        ContextController                     $contextController,
    ) {
        parent::__construct($contextController);
    }

    /**
     * @throws JsonException
     * @throws \Throwable
     */
    public function saveAction(): void {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store, private');

        try {
            $this->csrfMiddleware->verify();
        }catch (InvalidCsrfTokenException) {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'message' => 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.',
            ], JSON_THROW_ON_ERROR);

            return;
        }

        $decision = $this->request->getFormParam('analytics_consent');
        $mapsDecision = $this->request->getFormParam(CookieConsentManager::MAPS_COOKIE);

        if (!in_array($decision, ['accepted', 'rejected'], true)
            || ($mapsDecision !== null && !in_array($mapsDecision, ['accepted', 'rejected'], true))) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Nieprawidłowy wybór ustawień cookies.',
            ], JSON_THROW_ON_ERROR);

            return;
        }

        $visitorId = null;
        $settingsSaved = $this->cookieConsentManager->saveDecision($decision);

        if ($settingsSaved) {
            if ($decision === 'accepted') {
                $visitorId = $this->visitorCookieManager->getOrCreate($this->request, true);
                $settingsSaved = $visitorId !== null;
            } else {
                $existingVisitorId = $this->visitorCookieManager->getExisting($this->request);

                $entriesDeleted = $existingVisitorId === null
                    || $this->uniqueVisitorTracker->deleteVisitorEntries($existingVisitorId);

                $settingsSaved = $entriesDeleted && $this->visitorCookieManager->delete();
            }
        }

        if ($settingsSaved && $mapsDecision !== null) {
            $settingsSaved = $this->cookieConsentManager->saveDecision(
                $mapsDecision,
                CookieConsentManager::MAPS_COOKIE,
            );
        }

        if (!$settingsSaved) {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Nie udało się zapisać ustawień cookies. Spróbuj ponownie.',
            ], JSON_THROW_ON_ERROR);

            return;
        }

        if ($visitorId !== null && !($this->sessionManager->get('user') instanceof UserDto)) {
            $pagePath = $this->request->getFormParam('page_path');

            $path = is_string($pagePath)
                ? $this->uniqueVisitorTracker->normalizePath($pagePath)
                : null;

            if ($path !== null) {
                $this->uniqueVisitorTracker->recordVisit($path, $visitorId);
            }
        }

        http_response_code(200);

        echo json_encode([
            'success' => true,
            'decision' => $decision,
        ], JSON_THROW_ON_ERROR);
    }

}
