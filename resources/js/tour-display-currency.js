const preferenceKey = 'newman.display-currency';
const baseCurrency = 'IDR';

export function tourDisplayCurrency({ endpoint, symbols }, locale) {
    const codes = Object.keys(symbols);
    const number = new Intl.NumberFormat(locale, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
    let pending;

    return {
        preference: baseCurrency,
        snapshot: null,
        status: 'idle',

        init() {
            try {
                const stored = window.localStorage.getItem(preferenceKey);
                if (codes.includes(stored)) this.preference = stored;
            } catch {
                // The selector still works when the browser blocks storage.
            }

            if (this.preference !== baseCurrency) this.loadRates();
        },

        get active() {
            return this.snapshot ? this.preference : baseCurrency;
        },

        get label() {
            return `${symbols[this.active]} ${this.active}`;
        },

        async select(code) {
            if (!codes.includes(code)) return false;

            this.preference = code;
            try {
                window.localStorage.setItem(preferenceKey, code);
            } catch {
                // Keep the selection for the current page.
            }

            if (code !== baseCurrency) await this.loadRates();
            return this.active === code;
        },

        loadRates() {
            if (this.snapshot?.expires_at > Date.now() / 1000) return;
            if (pending) return pending;

            this.snapshot = null;
            this.status = 'loading';
            pending = fetch(endpoint, { headers: { Accept: 'application/json' } })
                .then(async (response) => {
                    if (!response.ok) throw new Error('Rates unavailable');

                    const snapshot = await response.json();
                    if (!(snapshot.expires_at > Date.now() / 1000) || !codes.every(
                        (code) => Number.isFinite(snapshot.rates?.[code]) && snapshot.rates[code] > 0,
                    )) {
                        throw new Error('Invalid reference rates');
                    }

                    this.snapshot = snapshot;
                    this.status = 'ready';
                })
                .catch(() => {
                    this.status = 'unavailable';
                })
                .finally(() => {
                    pending = null;
                });

            return pending;
        },

        estimate(amount, currency = baseCurrency) {
            const code = this.active;
            if (currency !== baseCurrency || code === baseCurrency || !Number.isFinite(amount)) return '';

            return `≈ ${symbols[code]} ${number.format(amount * this.snapshot.rates[code])}`;
        },

        format(amount, fallback, currency = baseCurrency) {
            return this.estimate(amount, currency) || fallback;
        },
    };
}
