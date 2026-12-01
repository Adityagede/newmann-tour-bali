@extends('layouts.app')

@section('meta_title', __('destinations.title'))
@section('meta_description', __('destinations.description'))
@section('meta_image', asset('images/hero-bg1.webp'))

@if ($photoCredits->isNotEmpty())
    @push('footer_photo_credits')
        <x-destination-photo-credit :photos="$photoCredits" />
    @endpush
@endif

@section('content')
<section class="destination-catalog-hero page-hero relative isolate min-h-[23.25rem] overflow-hidden bg-newman-navy pt-28 text-white max-[379px]:min-h-[27rem] sm:min-h-[27rem] sm:pt-36 lg:min-h-[28.5rem] lg:pt-40">
    <img
        src="{{ asset('images/hero-bg1.webp') }}"
        width="1376"
        height="544"
        fetchpriority="high"
        alt=""
        class="destination-hero-photo absolute inset-0 -z-20 h-full w-full object-cover object-center opacity-65"
    >
    <div class="absolute inset-0 -z-10 bg-linear-to-t from-newman-navy via-newman-navy/75 to-newman-navy/35"></div>
    <div aria-hidden="true" class="bali-pattern absolute inset-0 -z-10 opacity-20"></div>

    <div class="destination-hero-enter page-hero-content mx-auto w-[calc(100%-2rem)] max-w-7xl pb-20 sm:w-[92%] sm:pb-24 lg:pb-28">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-white/85 backdrop-blur-md transition-colors hover:border-newman-gold hover:bg-newman-gold hover:text-newman-navy">
            {{ __('destinations.back_home') }}
        </a>
        <p class="mt-6 text-sm font-bold uppercase tracking-[0.27em] text-newman-gold sm:mt-8">{{ __('navigation.destinations') }}</p>
        <h1 class="mt-5 max-w-3xl text-4xl font-semibold leading-tight tracking-[-0.05em] sm:text-6xl lg:text-7xl">
            {{ __('destinations.heading') }}
        </h1>
        <p class="mt-6 max-w-2xl text-base leading-8 text-white/80 sm:text-lg">
            {{ __('destinations.description') }}
        </p>
    </div>
</section>

<section id="destination-list" class="scroll-mt-28 bg-[#ffff] pb-16 sm:pb-24" aria-label="{{ __('navigation.destinations') }}">
    <div class="mx-auto w-[calc(100%-2rem)] max-w-7xl sm:w-[92%]">
        <nav
            aria-label="{{ __('destinations.filter_label') }}"
            class="destination-filter-bar relative -top-5 z-10 mx-auto grid grid-cols-3 gap-1.5 rounded-xl border border-newman-navy/10 bg-white p-2 md:-top-8 md:flex md:w-fit md:flex-wrap md:justify-center md:gap-2 md:p-3"
        >
            @foreach ($regions as $region)
                <a
                    href="{{ route('destinations', $region === 'all' ? [] : ['region' => $region]) }}#destination-list"
                    @class([
                        'flex min-h-11 items-center justify-center rounded-md px-2 py-2 text-center text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-blue md:px-5',
                        'bg-newman-navy text-newman-gold' => $region === $activeRegion,
                        'bg-newman-sand/55 text-newman-navy hover:bg-newman-sand' => $region !== $activeRegion,
                    ])
                    @if ($region === $activeRegion) aria-current="true" @endif
                >
                    {{ __("destinations.regions.$region") }}
                </a>
            @endforeach
        </nav>

        <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
            @foreach ($places as $slug => $place)
                <li class="destination-reveal" data-aos="fade-up" data-aos-duration="650" data-aos-offset="25" data-aos-delay="{{ ($loop->index % 3) * 50 }}">
                    <a
                        href="{{ route('destinations.detail', $slug) }}"
                        aria-label="{{ __('destinations.explore_place', ['place' => $place['name']]) }}"
                        class="destination-card group relative isolate flex h-full min-h-80 flex-col justify-end overflow-hidden rounded-[1.2rem] bg-newman-navy p-5 text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-newman-blue sm:min-h-96 sm:p-6 lg:min-h-[26rem]"
                    >
                        <img
                            src="{{ asset($cardPhotos[$slug]['image']) }}"
                            @if (isset($place['card_position'])) style="object-position: {{ $place['card_position'] }}" @endif
                            alt=""
                            @if ($loop->index >= 3) loading="lazy" @endif
                            decoding="async"
                            class="destination-card-image absolute inset-0 -z-20 h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 -z-10 bg-linear-to-t from-newman-navy via-newman-navy/50 to-transparent"></div>
                        <p class="absolute left-5 top-5 rounded-sm border border-white/20 bg-newman-navy/90 px-3 py-1.5 text-sm font-semibold text-newman-gold sm:left-6 sm:top-6">
                            {{ __('destinations.regions.'.$place['region']) }}
                        </p>
                        <h2 class="text-3xl font-bold leading-tight tracking-[-0.035em] sm:text-4xl">{{ $place['name'] }}</h2>
                        <p class="mt-2 text-base leading-relaxed text-white/90 sm:min-h-[3.25rem]">{{ __("destinations.places.$slug.summary") }}</p>
                        <span class="mt-4 block border-t border-white/25 pt-3 text-sm font-bold text-newman-gold group-hover:underline group-hover:underline-offset-4 group-focus-visible:underline">
                            {{ __('destinations.explore') }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="border-t border-newman-navy/10 bg-newman-sand/55 py-12 sm:py-16">
    <div class="destination-reveal mx-auto flex w-[calc(100%-2rem)] max-w-7xl flex-col items-start gap-6 sm:w-[92%] sm:flex-row sm:items-center sm:justify-between" data-aos="fade-up" data-aos-duration="650" data-aos-offset="20">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-newman-navy sm:text-3xl">{{ __('destinations.help_heading') }}</h2>
            <p class="mt-2 max-w-2xl text-base leading-relaxed text-gray-700">{{ __('destinations.help_body') }}</p>
        </div>
        <a href="{{ route('custom-trip.create') }}" class="inline-flex min-h-12 shrink-0 items-center bg-newman-gold px-5 py-3 text-sm font-bold text-newman-navy transition-colors hover:bg-newman-navy hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-blue">
            {{ __('destinations.plan_trip') }}
        </a>
    </div>
</section>
@endsection
