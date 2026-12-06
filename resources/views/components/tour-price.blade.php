@props(['amount' => null, 'text' => null, 'currency' => 'IDR', 'estimateOnly' => false])

@php
    $fallback = $text ?? ($amount === null ? '' : $currency.' '.number_format($amount, 0, ',', '.'));
@endphp

@if ($estimateOnly)
    <span {{ $attributes }} x-data x-cloak
        x-show="$store.currency.estimate(@js($amount), @js($currency))"
        x-text="$store.currency.estimate(@js($amount), @js($currency))"
    ></span>
@elseif ($amount !== null)
    <span {{ $attributes }} x-data x-text="$store.currency.format(@js($amount), @js($fallback), @js($currency))">{{ $fallback }}</span>
@else
    {{ $fallback }}
@endif
