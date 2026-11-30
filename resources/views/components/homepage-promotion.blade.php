@props(['banner'])

@php
    $promotion = $banner['promotion'];
    $title = \App\Http\Middleware\SetLocale::text($banner['title']);
    $url = route('tours.detail', $banner['slug']).'#tour-booking-panel-'.$banner['id'];
@endphp

<section
    data-homepage-promotion
    aria-label="{{ __('Limited offer') }}"
    class="grid grid-cols-[auto_minmax(0,1fr)] items-center gap-x-4 gap-y-3 rounded-2xl border border-newman-gold/35 bg-newman-sand/65 p-3 shadow-sm sm:grid-cols-[auto_minmax(0,1fr)_auto] sm:gap-x-5 sm:p-4"
>
    <img src="{{ $banner['image_url'] }}" alt="" width="112" height="80" loading="lazy" decoding="async"
        class="h-16 w-16 rounded-lg bg-newman-sand object-cover sm:h-20 sm:w-28">

    <div class="min-w-0">
        <p class="text-xs font-semibold text-newman-blue">
            {{ __('Save :amount', ['amount' => $promotion['saving_adult_text']]) }}
        </p>
        <h2 class="mt-1 break-words text-base font-bold leading-tight text-newman-navy sm:text-xl">{{ $title }}</h2>
        <p class="mt-1 flex flex-wrap items-baseline gap-x-2 text-sm text-newman-navy">
            <span class="text-xs text-gray-600 line-through">{{ $promotion['base_adult_price_text'] }}</span>
            <strong>{{ $promotion['adult_price_text'] }}</strong>
            <span class="text-xs text-gray-600">{{ __('per adult') }}</span>
        </p>
    </div>

    <a href="{{ $url }}"
        class="col-span-2 flex min-h-11 items-center justify-center rounded-lg bg-newman-navy px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-newman-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-navy sm:col-span-1">
        {{ __('Check promo dates') }}
    </a>
</section>
