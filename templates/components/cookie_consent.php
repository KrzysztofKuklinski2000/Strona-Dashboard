<dialog
    id="cookie-consent"
    class="cookie-consent"
    data-cookie-consent
    aria-labelledby="cookie-consent-title"
    aria-describedby="cookie-consent-description"
    <?php if (($params['analytics_consent'] ?? null) === null && ($params['page'] ?? '') !== 'subscription-privacy'): ?>
        data-cookie-consent-auto-open
    <?php endif; ?>
>
    <div class="cookie-consent__header">
        <h2 id="cookie-consent-title">Ustawienia cookies</h2>
        <button class="cookie-consent__close" type="button" data-cookie-consent-close aria-label="Zamknij bez zmiany ustawień" autofocus>
            <span aria-hidden="true">×</span>
        </button>
    </div>

    <div class="cookie-consent__content">
        <p id="cookie-consent-description">
            Niezbędne cookies zapewniają działanie strony.
            Możesz osobno włączyć statystyki odwiedzin i Mapy Google.
            Wczytanie mapy łączy przeglądarkę z Google.
            Swój wybór możesz zmienić w ustawieniach w stopce.
            <a href="<?= e(\App\Privacy\SubscriptionPrivacy::PATH . '#privacy-cookies') ?>">Więcej o cookies i prywatności</a>.
        </p>
    </div>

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

            <button type="button" data-cookie-consent-customize>
                Dostosuj
            </button>

            <button type="submit" name="consent_action" value="reject_optional">
                Odrzuć
            </button>
        </div>

        <div data-cookie-consent-details hidden>
            <fieldset class="cookie-consent__choices">
                <legend class="visually-hidden">Opcjonalne ustawienia cookies</legend>
                <label>
                    <input type="checkbox" data-consent-analytics
                        <?= ($params['analytics_consent'] ?? null) === 'accepted' ? 'checked' : '' ?>>
                    Statystyki odwiedzin
                </label>
                <label>
                    <input type="checkbox" data-consent-maps
                        <?= ($params['maps_consent'] ?? null) === 'accepted' ? 'checked' : '' ?>>
                    Mapy Google
                </label>
            </fieldset>

            <div class="cookie-consent__actions">
                <button type="button" data-cookie-consent-back>
                    Wróć
                </button>

                <button type="submit" name="consent_action" value="save_selection">
                    Zapisz
                </button>
            </div>
        </div>

        <p data-cookie-consent-error role="alert" hidden></p>
    </form>
</dialog>
