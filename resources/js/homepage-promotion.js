const promotion = document.querySelector('[data-homepage-promotion]');

if (promotion && !window.location.hash) {
    const sessionKey = 'newman.homepage-promotion.seen';

    const showPromotion = () => {
        try {
            if (window.sessionStorage.getItem(sessionKey)) return;
            window.sessionStorage.setItem(sessionKey, '1');
        } catch {
            // Keep browsing uninterrupted if the browser blocks session storage.
            return;
        }

        promotion.hidden = false;
    };

    promotion.querySelector('[data-promotion-close]').addEventListener('click', () => {
        promotion.hidden = true;
    });

    window.setTimeout(() => {
        if (document.querySelector('[data-analytics-consent-panel]')) {
            window.addEventListener('analytics-consent-dismissed', showPromotion, { once: true });
            return;
        }

        showPromotion();
    }, 1800);
}
