@props(['banner', 'preview' => false])

@php
    $promotion = $banner['promotion'];
    $title = \App\Http\Middleware\SetLocale::text($banner['title']);
    $url = route('tours.detail', $banner['slug']).'#tour-booking-panel-'.$banner['id'];
@endphp

@if ($preview)
    <section class="max-w-md overflow-hidden rounded-2xl border border-newman-gold/35 bg-white">
@else
    <dialog data-homepage-promotion aria-labelledby="homepage-promotion-title"
        class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-md overflow-y-auto overscroll-contain rounded-2xl border border-newman-gold/35 bg-white p-0 text-newman-navy shadow-2xl backdrop:bg-newman-navy/50">
        <form method="dialog" class="absolute right-3 top-3">
            <button type="submit" autofocus aria-label="{{ __('Close promotion') }}"
                class="flex size-11 items-center justify-center rounded-full bg-white text-2xl leading-none text-newman-navy shadow-sm hover:bg-newman-sand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <span aria-hidden="true">&times;</span>
            </button>
        </form>
@endif

    <img src="{{ $banner['image_url'] }}" alt="" width="448" height="176" loading="lazy" decoding="async"
        class="h-36 w-full bg-newman-sand object-cover sm:h-44">

    <div class="p-5 sm:p-6">
        <p class="text-sm font-semibold text-newman-blue">
            {{ __('Save :amount', ['amount' => $promotion['saving_adult_text']]) }}
        </p>
        <h2 id="homepage-promotion-title" class="mt-1 break-words text-xl font-bold leading-tight text-newman-navy sm:text-2xl">{{ $title }}</h2>
        <p class="mt-2 flex flex-wrap items-baseline gap-x-2 text-sm text-newman-navy">
            <s class="text-gray-600">{{ $promotion['base_adult_price_text'] }}</s>
            <strong class="text-lg">{{ $promotion['adult_price_text'] }}</strong>
            <span class="text-gray-600">{{ __('per adult') }}</span>
        </p>

        <a href="{{ $url }}"
            class="mt-4 flex min-h-11 w-full items-center justify-center rounded-lg bg-newman-navy px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-newman-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-navy">
            {{ __('Check promo dates') }}
        </a>
    </div>

@if ($preview)
    </section>
@else
    </dialog>
@endif
