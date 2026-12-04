(() => {
    'use strict';

    const panel = document.querySelector('[data-cookie-consent]');
    const form = panel?.querySelector('[data-cookie-consent-form]');
    const error = panel?.querySelector('[data-cookie-consent-error]');
    const closeButton = panel?.querySelector('[data-cookie-consent-close]');
    const summary = form?.querySelector('[data-cookie-consent-summary]');
    const details = form?.querySelector('[data-cookie-consent-details]');
    const customizeButton = form?.querySelector('[data-cookie-consent-customize]');
    const backButton = form?.querySelector('[data-cookie-consent-back]');
    const analytics = form?.querySelector('[data-consent-analytics]');
    const maps = form?.querySelector('[data-consent-maps]');

    if (typeof panel?.showModal !== 'function' || !form || !error || !closeButton
        || !summary || !details || !customizeButton || !backButton || !analytics || !maps) {
        return;
    }

    const buttons = form.querySelectorAll('button');
    const settings = document.querySelectorAll('[data-cookie-settings]');
    let pending = false;
    let returnFocus = null;

    const setExpanded = () => {
        settings.forEach((button) => {
            button.setAttribute('aria-expanded', String(panel.open));
        });
    };

    const showDetails = (visible) => {
        error.hidden = true;
        summary.hidden = visible;
        details.hidden = !visible;
    };

    const openPanel = () => {
        form.reset();
        showDetails(false);
        panel.showModal();
        setExpanded();
    };

    customizeButton.addEventListener('click', () => {
        showDetails(true);
        analytics.focus();
    });

    backButton.addEventListener('click', () => {
        form.reset();
        showDetails(false);
        customizeButton.focus();
    });

    closeButton.addEventListener('click', () => panel.close());

    panel.addEventListener('close', () => {
        setExpanded();
        returnFocus?.focus({ preventScroll: true });
        returnFocus = null;
    });

    settings.forEach((button) => {
        button.addEventListener('click', () => {
            if (pending || panel.open) {
                return;
            }

            returnFocus = button;
            openPanel();
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (pending) {
            return;
        }

        const action = event.submitter?.value;

        if (!['accept_all', 'reject_optional', 'save_selection'].includes(action)) {
            return;
        }

        const getDecision = (checkbox) =>
            action === 'accept_all' || (action === 'save_selection' && checkbox.checked)
                ? 'accepted'
                : 'rejected';

        const decision = getDecision(analytics);
        const mapsDecision = getDecision(maps);

        const body = new FormData(form);
        body.set('analytics_consent', decision);
        body.set('maps_consent', mapsDecision);

        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 15000);

        pending = true;
        error.hidden = true;
        form.setAttribute('aria-busy', 'true');
        buttons.forEach((button) => { button.disabled = true; });

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                mode: 'same-origin',
                credentials: 'same-origin',
                cache: 'no-store',
                redirect: 'error',
                headers: { Accept: 'application/json' },
                body,
                signal: controller.signal,
            });

            const data = await response.json();

            if (!response.ok || data.success !== true || data.decision !== decision) {
                error.textContent = typeof data.message === 'string'
                    ? data.message
                    : 'Nie udało się zapisać ustawień cookies. Spróbuj ponownie.';
                error.hidden = false;
                return;
            }

            const mapsAccepted = mapsDecision === 'accepted';
            const mapsChanged = maps.defaultChecked !== mapsAccepted;
            const analyticsEnabled = decision === 'accepted' && !analytics.defaultChecked;

            analytics.defaultChecked = decision === 'accepted';
            maps.defaultChecked = mapsAccepted;
            panel.close();

            if (mapsChanged && document.querySelector('[data-maps-consent-content]')) {
                window.location.reload();
            } else if (analyticsEnabled) {
                void fetch(window.location.href, {
                    mode: 'same-origin',
                    cache: 'no-store',
                    redirect: 'error',
                }).catch(() => {});
            }
        } catch (failure) {
            error.textContent = failure.name === 'AbortError'
                ? 'Zapisywanie trwało zbyt długo. Sprawdź połączenie i spróbuj ponownie.'
                : 'Nie udało się zapisać ustawień cookies. Sprawdź połączenie i spróbuj ponownie.';
            error.hidden = false;
        } finally {
            window.clearTimeout(timeout);
            pending = false;
            form.removeAttribute('aria-busy');
            buttons.forEach((button) => { button.disabled = false; });
        }
    });

    if (panel.hasAttribute('data-cookie-consent-auto-open')) {
        openPanel();
    } else {
        setExpanded();
    }
})();
