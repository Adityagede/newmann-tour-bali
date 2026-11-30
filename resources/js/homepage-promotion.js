const promotion = document.querySelector('dialog[data-homepage-promotion]');

if (promotion && typeof promotion.showModal === 'function' && !window.location.hash) {
    const sessionKey = 'newman.homepage-promotion.seen';

    const showPromotion = () => {
        try {
            if (window.sessionStorage.getItem(sessionKey)) return;
            window.sessionStorage.setItem(sessionKey, '1');
        } catch {
            // Keep browsing uninterrupted if the browser blocks session storage.
            return;
        }

        promotion.showModal();
    };

    promotion.addEventListener('click', (event) => {
        if (event.target === promotion) promotion.close();
    });

    window.setTimeout(() => {
        if (document.querySelector('[data-analytics-consent-panel]')) {
            window.addEventListener('analytics-consent-dismissed', showPromotion, { once: true });
            return;
        }

        showPromotion();
    }, 1800);
}
