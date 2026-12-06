export function tourBookingPanel(initial) {
    return {
        review: initial.review,
        adults: initial.adults,
        children: initial.children,
        infants: initial.infants,
        maxGuests: initial.maxGuests,
        participantsOpen: false,
        error: initial.error,
        continuing: false,
        submitting: false,

        get totalGuests() {
            return this.adults + this.children + this.infants;
        },

        get participantLabel() {
            return [
                `${this.adults} ${this.adults === 1 ? 'adult' : 'adults'}`,
                `${this.children} ${this.children === 1 ? 'child' : 'children'}`,
                `${this.infants} ${this.infants === 1 ? 'infant' : 'infants'}`,
            ].join(' · ');
        },

        increase(type) {
            if (!this.maxGuests || this.totalGuests < this.maxGuests) {
                this[type]++;
                this.error = '';
            }
        },

        decrease(type) {
            if (this[type] > (type === 'adults' ? 1 : 0)) {
                this[type]--;
                this.error = '';
            }
        },

        async continueBooking(event) {
            if (this.continuing) return;

            const form = event.currentTarget;
            const body = new FormData(form);
            this.continuing = true;
            this.error = '';
            this.participantsOpen = false;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });
                const data = await response.json();
                if (!response.ok) {
                    this.error = Object.values(data.errors ?? {}).flat()[0] ?? data.message ?? initial.retryMessage;
                    this.$nextTick(() => this.$refs.tripError.focus());
                    return;
                }

                this.review = data;
                history.replaceState(history.state, '', data.url);
                this.$nextTick(() => this.$refs.contactHeading.focus());
            } catch {
                this.error = initial.retryMessage;
                this.$nextTick(() => this.$refs.tripError.focus());
            } finally {
                this.continuing = false;
            }
        },

        editTrip() {
            this.review = null;
            history.replaceState(history.state, '', initial.tripUrl);
            this.$nextTick(() => this.$refs.tripDate.focus());
        },
    };
}
