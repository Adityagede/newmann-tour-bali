<div class="grid grid-cols-2 gap-x-3 gap-y-4">
    <label class="block text-xs font-semibold uppercase tracking-[0.08em] text-newman-navy" for="guest-full-name">
        {{ __('Full name') }} *
        <input id="guest-full-name" type="text" name="full_name" value="{{ old('full_name') }}"
            required minlength="2" maxlength="180" autocomplete="name"
            class="booking-input mt-2 font-normal normal-case tracking-normal min-h-12 rounded-xl border-newman-navy/10 bg-newman-sand/70">
    </label>

    <label class="block text-xs font-semibold uppercase tracking-[0.08em] text-newman-navy" for="guest-email">
        {{ __('Email') }} *
        <input id="guest-email" type="email" name="email" value="{{ old('email') }}"
            required maxlength="180" autocomplete="email"
            class="booking-input mt-2 font-normal normal-case tracking-normal min-h-12 rounded-xl border-newman-navy/10 bg-newman-sand/70">
    </label>

    <label class="block text-xs font-semibold uppercase tracking-[0.08em] text-newman-navy" for="guest-whatsapp">
        {{ __('WhatsApp number') }} *
        <input id="guest-whatsapp" type="tel" name="whatsapp" value="{{ old('whatsapp') }}"
            required autocomplete="tel" placeholder="+61 400 000 000"
            class="booking-input mt-2 font-normal normal-case tracking-normal min-h-12 rounded-xl border-newman-navy/10 bg-newman-sand/70">
    </label>

    <label class="block text-xs font-semibold uppercase tracking-[0.08em] text-newman-navy" for="guest-country">
        {{ __('Country') }}
        <input id="guest-country" type="text" name="country" value="{{ old('country') }}"
            maxlength="80" autocomplete="country-name"
            class="booking-input mt-2 font-normal normal-case tracking-normal min-h-12 rounded-xl border-newman-navy/10 bg-newman-sand/70">
    </label>

    <label class="col-span-full block text-xs font-semibold uppercase tracking-[0.08em] text-newman-navy" for="guest-pickup">
        {{ __('Hotel / pickup address') }} *
        <input id="guest-pickup" type="text" name="pickup_address" value="{{ old('pickup_address') }}"
            required minlength="5" maxlength="2000" autocomplete="street-address"
            placeholder="{{ __('Hotel name and area (e.g. Seminyak)') }}"
            class="booking-input mt-2 font-normal normal-case tracking-normal min-h-12 rounded-xl border-newman-navy/10 bg-newman-sand/70">
    </label>

    <label class="col-span-full block text-xs font-semibold uppercase tracking-[0.08em] text-newman-navy" for="guest-notes">
        {{ __('Notes') }}
        <textarea id="guest-notes" name="special_requests" rows="3" maxlength="3000"
            class="booking-input mt-2 font-normal normal-case tracking-normal rounded-xl border-newman-navy/10 bg-newman-sand/70">{{ old('special_requests') }}</textarea>
    </label>
</div>
