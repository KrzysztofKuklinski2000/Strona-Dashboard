<?php if ($mapLocation['map_url'] !== ''): ?>
    <?php if (($params['maps_consent'] ?? null) === 'accepted'): ?>
        <a
            class="timetable-map-button"
            href="<?= e($mapLocation['map_url']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            data-location-map
            data-location-name="<?= e($mapLocation['name'] ?: 'Lokalizacja') ?>"
            data-location-details="<?= e($mapLocation['details']) ?>"
            aria-label="<?= e('Pokaż mapę: ' . ($mapLocation['name'] ?: 'Lokalizacja')) ?>"
        >
            <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
            Pokaż mapę
        </a>
    <?php else: ?>
        <button class="map-consent-button" type="button" data-cookie-settings
                aria-controls="cookie-consent" aria-haspopup="dialog">
            <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
            Ustawienia cookies dla mapy
        </button>
    <?php endif ?>
<?php endif ?>
