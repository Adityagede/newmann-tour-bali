@props(['offer', 'preview' => false])

@php
    $title = \App\Http\Middleware\SetLocale::text($offer['title']);
    $url = route('tours.detail', $offer['slug']).'#tour-booking-panel-'.$offer['id'];
@endphp

<aside
    @unless ($preview) data-homepage-promotion hidden @endunless
    aria-label="{{ __('Limited offer') }}"
    @class([
        'w-[min(20rem,calc(100vw-1.5rem))] max-w-full rounded-xl border border-newman-navy/10 bg-white text-newman-navy shadow-lg',
        'fixed bottom-[calc(5.25rem+env(safe-area-inset-bottom))] right-3 z-[84] sm:right-5 lg:right-7' => ! $preview,
    ])
>
    <div class="flex items-start gap-3 p-3">
        <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-lg bg-newman-gold text-lg font-bold">%</span>
        <div class="min-w-0 flex-1">
            <p class="text-base font-bold leading-tight">
                @if ($offer['percent'] > 0)
                    {{ __(':percent% off', ['percent' => $offer['percent']]) }}
                @elseif ($preview)
                    {{ __('Save :amount', ['amount' => $offer['saving']]) }}
                @else
                    {{ __('Save') }} <x-tour-price :amount="$offer['saving_amount']" :text="$offer['saving']" />
                @endif
            </p>
            <p class="mt-1 break-words text-sm leading-snug">{{ $title }}</p>
            <a href="{{ $url }}" class="mt-1 inline-flex min-h-8 items-center text-sm font-semibold text-newman-blue underline underline-offset-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-blue">
                {{ __('Check promo dates') }}
            </a>
        </div>
        @unless ($preview)
            <button type="button" data-promotion-close aria-label="{{ __('Close promotion') }}"
                class="-mr-1 -mt-1 flex size-9 shrink-0 items-center justify-center rounded-md text-xl leading-none text-newman-navy hover:bg-newman-sand focus-visible:outline-2 focus-visible:outline-newman-blue">
                <span aria-hidden="true">&times;</span>
            </button>
        @endunless
    </div>
</aside>
