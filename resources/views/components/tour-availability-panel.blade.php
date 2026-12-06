@props(['tour', 'preview' => false])

@php
    $panelId = 'tour-booking-panel-'.$tour['id'];
    $parameters = $preview ? ['tourPackage' => $tour['id']] : ['slug' => $tour['slug']];
    $tripUrl = route($preview ? 'admin.tour-packages.preview' : 'tours.detail', $parameters, absolute: false).'#'.$panelId;
    $continueUrl = route($preview ? 'admin.tour-packages.preview.review.store' : 'tours.review.store', $parameters);
    $bookingUrl = $preview ? null : route('tours.booking-request.store', $parameters);

    $saved = session('tour_review_selection');
    $review = request()->query('booking') === 'details'
        && ($saved['inline_booking'] ?? false)
        && (int) ($saved['tour']['id'] ?? 0) === (int) $tour['id']
        && (bool) ($saved['is_preview'] ?? false) === $preview
        ? \Illuminate\Support\Arr::only($saved, ['selection', 'pricing', 'submission_token'])
        : null;
    $selection = $review['selection'] ?? [];
    $pricing = $review['pricing'] ?? [];
    $languages = $tour['available_languages'];
    $availableTypes = $tour['booking_participant_types'];
    $promotion = data_get(
        $tour,
        'promotion',
        []
    );

    $promotionActive = (bool) data_get(
        $promotion,
        'active',
        false
    );

    $promotionLabel = trim(
        (string) data_get(
            $promotion,
            'label',
            ''
        )
    );

    $promotionName = trim(
        (string) data_get(
            $promotion,
            'name',
            'Limited offer'
        )
    );

    $baseAdultPriceText = data_get(
        $promotion,
        'base_adult_price_text'
    );

    $promotionalAdultPriceText = data_get(
        $promotion,
        'adult_price_text'
    );

    $savingAdultText = data_get(
        $promotion,
        'saving_adult_text'
    );

    $promotionalChildPriceText = data_get(
        $promotion,
        'child_price_text'
    );

    $displayChildPriceText = $promotionActive
        ? (
            $promotionalChildPriceText
            ?: ($tour['child_price_text'] ?? null)
        )
        : ($tour['child_price_text'] ?? null);

    $displayChildPrice = $promotionalChildPriceText && $promotionActive
        ? $promotion['child_price']
        : ($tour['child_price'] ?? null);


    $minimumGuests = $tour['booking_min_guests'] ?? 1;
    $maxGuests = $tour['booking_max_guests'] ?? null;
    $clientState = [
        'review' => $review,
        'adults' => (int) old('adults', $selection['participants']['adult'] ?? $minimumGuests),
        'children' => (int) old('children', $selection['participants']['child'] ?? 0),
        'infants' => (int) old('infants', $selection['participants']['infant'] ?? 0),
        'maxGuests' => $maxGuests,
        'error' => $review ? '' : ($errors->first() ?: session('error', '')),
        'retryMessage' => __('We could not open the booking form. Please try again.'),
        'tripUrl' => $tripUrl,
    ];
@endphp

<aside id="{{ $panelId }}" data-tour-booking-panel
    x-data="tourBookingPanel(@js($clientState))"
    @pageshow.window="continuing = false; submitting = false"
    class="scroll-mt-24 md:scroll-mt-28 lg:sticky lg:top-28"
>
    <div class="overflow-hidden rounded-[22px] border border-newman-navy/10 bg-white shadow-[0_24px_70px_rgba(8,36,58,0.12)]">
        @if ($preview)
    <div class="border-b border-amber-200 bg-amber-50 px-5 py-3 text-xs font-semibold leading-5 text-amber-800 sm:px-6">
        {{ __('Admin preview. This Tour Product is still hidden from public tour listings.') }}
    </div>
@endif
        <div class="border-b border-newman-navy/10 px-6 py-6 sm:px-7">
    <div class="flex min-w-0 items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-newman-gold">
                {{ __('Plan this tour') }}
            </p>

            @if ($promotionActive)
                <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.15em] text-newman-blue">
                    {{ \App\Http\Middleware\SetLocale::text($promotionName) }}
                </p>

                @if ($baseAdultPriceText)
                    <p class="mt-2 text-sm leading-none text-gray-400 line-through">
                        <x-tour-price :amount="$promotion['base_adult_price']" :text="$baseAdultPriceText" />
                    </p>
                @endif

                <div class="mt-2 flex min-w-0 flex-wrap items-baseline gap-x-2 gap-y-1">
                    <p class="break-words text-2xl font-bold leading-none tracking-[-0.03em] text-newman-navy">
                        <x-tour-price :amount="$promotion['adult_price']" :text="$promotionalAdultPriceText" />
                    </p>

                    <span class="text-xs text-gray-500">
                        {{ __('per Person') }}
                    </span>
                </div>

                @if ($displayChildPriceText)
                    <p class="mt-3 text-sm text-gray-500">
                        {{ __('Children from') }} <x-tour-price :amount="$displayChildPrice" :text="$displayChildPriceText" />
                    </p>
                @endif

                @if ($savingAdultText)
                    <p class="mt-2 text-xs font-semibold text-newman-gold">
                        {{ __('Save') }} <x-tour-price :amount="$promotion['saving_adult']" :text="$savingAdultText" /> {{ __('per person') }}
                    </p>
                @endif

                <p class="mt-2 text-[11px] leading-5 text-gray-400">
                    {{ __('Final price is recalculated after selecting the travel date and participants.') }}
                </p>
            @else
                <div class="mt-4 flex min-w-0 flex-wrap items-baseline gap-x-2 gap-y-1">
                    <p class="break-words text-2xl font-bold leading-none tracking-[-0.03em] text-newman-navy">
                        <x-tour-price :amount="($tour['price_available'] ?? false) ? $tour['price_amount'] : null"
                            :text="\App\Http\Middleware\SetLocale::text($tour['price_text'])" />
                    </p>

                    @if (($tour['price_suffix'] ?? '') !== '')
                        <span class="text-xs text-gray-500">
                            {{ \App\Http\Middleware\SetLocale::text($tour['price_suffix']) }}
                        </span>
                    @endif
                </div>

                @if ($displayChildPriceText)
                    <p class="mt-3 text-sm text-gray-500">
                        {{ __('Children from') }} <x-tour-price :amount="$displayChildPrice" :text="$displayChildPriceText" />
                    </p>
                @endif
            @endif
        </div>

        @if ($promotionActive && $promotionLabel !== '')
            <span class="shrink-0 rounded-lg bg-newman-gold px-3 py-2 text-[10px] font-bold uppercase leading-4 tracking-[0.12em] text-newman-navy">
                <x-tour-promotion-label :promotion="$promotion" />
            </span>
        @endif
    </div>
</div>


        @if (($tour['active_options_count'] ?? 0) > 0)
            <form method="POST" action="{{ $continueUrl }}" @submit.prevent="continueBooking($event)"
                x-show="!review" @if ($review) x-cloak @endif :inert="continuing"
                class="tour-availability-fields space-y-4 p-5 sm:p-6">
            {{-- Participants --}}
            <div class="relative">
                <label class="text-sm font-semibold text-newman-navy">
                    {{ __('Participants') }}
                </label>

                <button
                    type="button"
                    @click="participantsOpen = !participantsOpen"
                    :aria-expanded="participantsOpen.toString()"
                    class="mt-2 flex min-h-14 w-full items-center justify-between rounded-xl border border-newman-navy/10 bg-newman-sand/70 px-4 text-left text-sm font-semibold text-newman-navy transition hover:border-newman-gold/70"
                >
                    <span x-text="$store.language.text(participantLabel)"></span>
                    <span class="text-lg" :class="participantsOpen ? 'rotate-180' : ''">⌄</span>
                </button>

                <div
                    x-cloak
                    x-show="participantsOpen"
                    x-transition.origin.top
                    @click.outside="participantsOpen = false"
                    class="absolute inset-x-0 top-full z-30 mt-2 rounded-2xl border border-newman-navy/10 bg-white p-4 shadow-[0_20px_60px_rgba(8,36,58,0.16)]"
                >
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-newman-navy">{{ __('Adults') }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ __('Age 12+') }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="decrease('adults')"
                                :disabled="adults <= 1"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-newman-navy/15 text-lg text-newman-navy disabled:cursor-not-allowed disabled:opacity-30"
                            >
                                −
                            </button>

                            <span class="w-6 text-center font-semibold text-newman-navy" x-text="adults"></span>

                            <button
                                type="button"
                                @click="increase('adults')"
                                :disabled="maxGuests && totalGuests >= maxGuests"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-newman-navy/15 text-lg text-newman-navy disabled:cursor-not-allowed disabled:opacity-30"
                            >
                                +
                            </button>
                        </div>
                    </div>

                    @if (in_array('child', $availableTypes, true))
                    <div class="my-4 h-px bg-newman-navy/10"></div>

                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-newman-navy">{{ __('Children') }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ __('Age 3–11') }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="decrease('children')"
                                :disabled="children <= 0"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-newman-navy/15 text-lg text-newman-navy disabled:cursor-not-allowed disabled:opacity-30"
                            >
                                −
                            </button>

                            <span class="w-6 text-center font-semibold text-newman-navy" x-text="children"></span>

                            <button
                                type="button"
                                @click="increase('children')"
                                :disabled="maxGuests && totalGuests >= maxGuests"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-newman-navy/15 text-lg text-newman-navy disabled:cursor-not-allowed disabled:opacity-30"
                            >
                                +
                            </button>
                        </div>
                    </div>

                    @endif

                    @if (in_array('infant', $availableTypes, true))
                    <div class="my-4 h-px bg-newman-navy/10"></div>

<div class="flex items-center justify-between gap-4">
    <div>
        <p class="font-semibold text-newman-navy">
            {{ __('Infants') }}
        </p>

        <p class="mt-1 text-xs text-gray-500">
            {{ __('Age 0–2') }}
        </p>
    </div>

    <div class="flex items-center gap-3">
        <button
            type="button"
            @click="decrease('infants')"
            :disabled="infants <= 0"
            class="flex h-10 w-10 items-center justify-center rounded-full border border-newman-navy/15 text-lg text-newman-navy disabled:cursor-not-allowed disabled:opacity-30"
        >
            −
        </button>

        <span
            class="w-6 text-center font-semibold text-newman-navy"
            x-text="infants"
        ></span>

        <button
            type="button"
            @click="increase('infants')"
            :disabled="maxGuests && totalGuests >= maxGuests"
            class="flex h-10 w-10 items-center justify-center rounded-full border border-newman-navy/15 text-lg text-newman-navy disabled:cursor-not-allowed disabled:opacity-30"
        >
            +
        </button>
    </div>
</div>

                    @endif

                    @if ($maxGuests)
                        <p class="mt-4 rounded-lg bg-newman-sand px-3 py-2 text-xs leading-5 text-gray-600">
                            {{ __('Maximum') }} {{ $maxGuests }} {{ __('guests for this tour.') }}
                        </p>
                    @endif

                    <button
                        type="button"
                        @click="participantsOpen = false"
                        class="mt-4 w-full rounded-xl bg-newman-navy px-4 py-3 text-sm font-semibold text-white transition hover:bg-newman-blue"
                    >
                        {{ __('Apply participants') }}
                    </button>
                </div>
            </div>


                <div>
                    <label for="tour-date-{{ $tour['id'] }}" class="text-sm font-semibold text-newman-navy">
                        {{ __('Travel date') }}
                    </label>
                    <input id="tour-date-{{ $tour['id'] }}" x-ref="tripDate" type="date" name="travel_date" required
                        min="{{ now()->toDateString() }}" value="{{ old('travel_date', $selection['travel_date'] ?? '') }}"
                        @input="error = ''"
                        class="booking-input mt-2 min-h-14 rounded-xl border-newman-navy/10 bg-newman-sand/70">
                </div>

                <div>
                    <label for="tour-language-{{ $tour['id'] }}" class="text-sm font-semibold text-newman-navy">
                        {{ __('Language') }}
                    </label>
                    <select id="tour-language-{{ $tour['id'] }}" name="language" required @change="error = ''"
                        class="booking-input booking-select mt-2 min-h-14 rounded-xl border-newman-navy/10 bg-newman-sand/70">
                        @foreach ($languages ?: ['English', 'Indonesian'] as $language)
                            <option value="{{ $language }}" @selected(old('language', $selection['language'] ?? null) === $language)>
                                {{ \App\Http\Middleware\SetLocale::text($language) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @csrf
                <input type="hidden" name="inline_booking" value="1">
                @foreach (['adults', 'children', 'infants'] as $count)
                    <input type="hidden" name="{{ $count }}" value="{{ $clientState[$count] }}" :value="{{ $count }}">
                @endforeach

                <button type="submit" :aria-busy="continuing.toString()"
                    class="flex min-h-14 w-full items-center justify-center rounded-xl bg-newman-navy px-5 py-4 text-sm font-bold uppercase tracking-[0.12em] text-white transition hover:-translate-y-0.5 hover:bg-newman-blue">
                    <span x-show="!continuing">{{ __('Continue') }}</span>
                    <span x-cloak x-show="continuing">{{ __('Loading?') }}</span>
                </button>

                <p role="alert" x-ref="tripError" tabindex="-1" x-show="error"
                    @if (!$clientState['error']) x-cloak @endif x-text="error"
                    class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-700">
                    {{ $clientState['error'] }}
                </p>

            {{-- Trust notes --}}
            <div class="space-y-3 border-t border-newman-navy/10 pt-5">
                <div class="flex gap-3 text-sm leading-6 text-gray-600">
                    <span class="mt-0.5 text-newman-gold">✓</span>
                    <p>{{ __('Private transport and route details are confirmed directly with Newman.') }}</p>
                </div>

                <div class="flex gap-3 text-sm leading-6 text-gray-600">
                    <span class="mt-0.5 text-newman-gold">✓</span>
                    <p>{{ __('No online payment is required at this stage.') }}</p>
                </div>
            </div>

            </form>

            <section x-show="review" @if (!$review) x-cloak @endif
                aria-labelledby="tour-booking-contact" class="space-y-5 p-5 sm:p-6">
                <h3 id="tour-booking-contact" x-ref="contactHeading" tabindex="-1" class="sr-only">{{ __('Guest details') }}</h3>
                <div class="rounded-xl bg-newman-sand/70 p-4 text-sm leading-6">
                    <div class="flex items-start justify-between gap-3">
                        <p class="font-semibold text-newman-navy">{{ \App\Http\Middleware\SetLocale::text($tour['title']) }}</p>
                        <button type="button" x-cloak @click="editTrip()"
                            class="shrink-0 text-xs font-semibold text-newman-blue underline underline-offset-2">{{ __('Edit') }}</button>
                        <noscript><a href="{{ $tripUrl }}" class="text-xs font-semibold text-newman-blue underline">{{ __('Edit') }}</a></noscript>
                    </div>
                    <p class="mt-1 text-gray-600">
                        <span x-text="review?.selection.date_label">{{ $selection['date_label'] ?? '' }}</span>
                        ? <span x-text="$store.language.text(review?.selection.participant_label)">{{ \App\Http\Middleware\SetLocale::text($selection['participant_label'] ?? '') }}</span>
                        ? <span x-text="$store.language.text(review?.selection.language)">{{ \App\Http\Middleware\SetLocale::text($selection['language'] ?? '') }}</span>
                    </p>
                    <p class="mt-1 font-semibold text-newman-navy">
                        {{ __('Estimated total') }}
                        <span x-text="review && $store.currency.format(review.pricing.estimated_total, review.pricing.currency + ' ' + review.pricing.estimated_total.toLocaleString('id-ID'), review.pricing.currency)">
                            @if ($pricing){{ $pricing['currency'].' '.number_format($pricing['estimated_total'], 0, ',', '.') }}@endif
                        </span>
                    </p>
                </div>

                @if ($review && $errors->any())
                    <ul role="alert" class="list-inside list-disc rounded-xl bg-red-50 p-3 text-sm text-red-800">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" action="{{ $bookingUrl }}" class="space-y-4"
                    @submit="if (@js($preview) || submitting) { $event.preventDefault() } else { submitting = true }">
                    @csrf
                    <input type="hidden" name="inline_booking" value="1">
                    <input type="hidden" name="submission_token"
                        value="{{ $review['submission_token'] ?? '' }}" :value="review?.submission_token ?? ''">
                    <x-tour-booking-contact-fields />

                    @if ($preview)
                        <p class="text-sm text-gray-600">{{ __('Admin Preview does not create a real Booking Request.') }}</p>
                    @else
                        <button type="submit" :disabled="submitting" :aria-busy="submitting.toString()"
                            class="flex min-h-14 w-full items-center justify-center rounded-xl bg-newman-navy px-5 py-4 text-sm font-bold uppercase tracking-[0.12em] text-white transition hover:bg-newman-blue disabled:opacity-60">
                            {{ __('Send booking request') }}
                        </button>
                        <p class="text-xs leading-5 text-gray-600">{{ __('Newman will confirm your trip after receiving your request.') }}</p>
                    @endif
                </form>
            </section>
        @else
            <div class="space-y-3 p-5 sm:p-6">
                <p class="text-sm text-gray-600">{{ __('This tour is not accepting booking requests right now.') }}</p>
                <a href="{{ route('custom-trip.create') }}" class="text-sm font-semibold text-newman-blue underline">
                    {{ __('Request a custom trip') }}
                </a>
            </div>
        @endif
    </div>
</aside>
