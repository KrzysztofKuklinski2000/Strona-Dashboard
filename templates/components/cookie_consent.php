<section
    id="cookie-consent"
    class="cookie-consent"
    data-cookie-consent
    aria-labelledby="cookie-consent-title"
    aria-describedby="cookie-consent-description"
    hidden
    <?php if (($params['analytics_consent'] ?? null) === null && ($params['page'] ?? '') !== 'subscription-privacy'): ?>
        data-cookie-consent-auto-open
    <?php endif; ?>
>
    <div class="cookie-consent__content">
        <span class="cookie-consent__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" focusable="false">
                <path d="M11.5 3a9 9 0 1 0 9.5 9.5 4 4 0 0 1-4.3-4.3A4 4 0 0 1 11.5 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                <circle cx="8.5" cy="9" r=".95" fill="currentColor"/>
                <circle cx="8" cy="15" r=".95" fill="currentColor"/>
                <circle cx="13" cy="12.5" r=".95" fill="currentColor"/>
                <circle cx="14.5" cy="17" r=".95" fill="currentColor"/>
            </svg>
        </span>
        <div>
            <h2 id="cookie-consent-title">Ustawienia cookies</h2>
            <p id="cookie-consent-description">
                Statystyki odwiedzin i Mapy Google są opcjonalne.
                <a href="<?= e(\App\Privacy\SubscriptionPrivacy::PATH . '#privacy-cookies') ?>">Więcej o cookies</a>.
            </p>
        </div>
    </div>

    <button class="cookie-consent__close" type="button" data-cookie-consent-close aria-label="Zamknij bez zmiany ustawień">
        <span aria-hidden="true">×</span>
    </button>

    <form
        action="/cookies/consent"
        method="POST"
        class="cookie-consent__form"
        data-cookie-consent-form
    >
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($params['csrf_token'] ?? '') ?>"
        >

        <div class="cookie-consent__actions cookie-consent__actions--summary" data-cookie-consent-summary>
            <button type="submit" name="consent_action" value="accept_all">
                Akceptuj
            </button>

            <button type="submit" name="consent_action" value="reject_optional">
                Odrzuć
            </button>

            <button type="button" class="cookie-consent__secondary" data-cookie-consent-customize
                    aria-controls="cookie-consent-details" aria-expanded="false">
                Dostosuj
            </button>
        </div>

        <div id="cookie-consent-details" data-cookie-consent-details hidden>
            <p class="cookie-consent__details-note">
                Niezbędne pliki cookies są zawsze aktywne. Wybór możesz zmienić w stopce.
            </p>
            <fieldset class="cookie-consent__choices">
                <legend class="visually-hidden">Opcjonalne ustawienia cookies</legend>
                <label>
                    <span>
                        <strong>Statystyki odwiedzin</strong>
                        <small>Pomagają nam sprawdzać, które podstrony są odwiedzane.</small>
                    </span>
                    <input type="checkbox" data-consent-analytics
                        <?= ($params['analytics_consent'] ?? null) === 'accepted' ? 'checked' : '' ?>>
                </label>
                <label>
                    <span>
                        <strong>Mapy Google</strong>
                        <small>Wczytanie mapy łączy przeglądarkę z Google.</small>
                    </span>
                    <input type="checkbox" data-consent-maps
                        <?= ($params['maps_consent'] ?? null) === 'accepted' ? 'checked' : '' ?>>
                </label>
            </fieldset>

            <div class="cookie-consent__actions">
                <button type="button" class="cookie-consent__secondary" data-cookie-consent-back>
                    Wróć
                </button>

                <button type="submit" name="consent_action" value="save_selection">
                    Zapisz wybór
                </button>
            </div>
        </div>

        <p data-cookie-consent-error role="alert" hidden></p>
    </form>
</section>
