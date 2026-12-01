@extends('layouts.app')

@section('meta_title', __('destinations.detail_title', ['place' => $place['name']]))
@section('meta_description', __("destinations.places.$slug.summary"))
@section('meta_image', asset($hero['image']))

@section('content')
<section class="destination-detail-hero page-hero relative isolate flex min-h-[23.25rem] flex-col overflow-hidden bg-newman-navy pt-28 text-white max-[379px]:min-h-[27rem] sm:min-h-[27rem] sm:pt-36 lg:min-h-[28.5rem] lg:pt-40">
    <img
        src="{{ asset($hero['image']) }}"
        style="--destination-photo-position: {{ $place['hero']['position'] }}; --destination-photo-mobile-position: {{ $place['hero']['mobile_position'] ?? $place['hero']['position'] }}"
        fetchpriority="high"
        decoding="async"
        alt=""
        class="destination-hero-photo absolute inset-0 -z-20 h-full w-full object-cover object-(--destination-photo-mobile-position) sm:object-(--destination-photo-position)"
    >
    <div class="absolute inset-0 -z-10 bg-linear-to-b from-newman-navy/80 via-newman-navy/75 to-newman-navy/95"></div>

    <div class="mx-auto flex w-[calc(100%-2rem)] max-w-7xl flex-1 flex-col sm:w-[92%]">
        <nav aria-label="{{ __('navigation.destinations') }}" class="destination-hero-enter flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-semibold">
            <a href="{{ route('destinations') }}" class="inline-flex min-h-11 items-center rounded-sm border border-white/25 bg-newman-navy/45 px-4 transition-colors hover:border-newman-gold hover:text-newman-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-gold">{{ __('navigation.destinations') }}</a>
            <a href="{{ route('destinations', ['region' => $place['region']]) }}#destination-list" class="inline-flex min-h-11 items-center text-white/90 underline decoration-newman-gold/75 underline-offset-4 transition-colors hover:text-newman-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-gold">
                {{ __('destinations.regions.'.$place['region']) }}
            </a>
        </nav>

        <div class="destination-detail-heading destination-hero-enter mx-auto flex max-w-4xl flex-1 flex-col justify-center pt-5 pb-16 text-center sm:pb-20">
            <p class="mx-auto max-w-xl text-sm font-bold uppercase tracking-[0.17em] text-[#ffd184] sm:text-base sm:tracking-[0.22em]">
                {{ __("destinations.places.$slug.tagline") }}
            </p>
            <h1 class="mt-3 text-[clamp(3.15rem,7vw,6.5rem)]! font-semibold leading-none tracking-[-0.06em] sm:mt-4">{{ $place['name'] }}</h1>
        </div>
    </div>
</section>

<div class="relative flow-root bg-[#f9f7f3] px-4">
    <div class="destination-intro destination-hero-enter relative z-10 mx-auto -mt-8 max-w-4xl rounded-[1.3rem] border border-newman-navy/12 bg-white px-5 py-7 text-center shadow-[0_20px_44px_rgba(7,30,51,0.19),0_4px_12px_rgba(7,30,51,0.10)] sm:-mt-12 sm:px-10 sm:py-9 lg:px-14 lg:py-11">
        <div aria-hidden="true" class="mx-auto h-px w-14 bg-newman-gold"></div>
        <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-newman-navy/85 sm:text-lg lg:text-xl">{{ __("destinations.places.$slug.intro") }}</p>
        <div class="mt-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-1">
            <a href="#destination-attractions" class="inline-flex min-h-11 items-center rounded-sm bg-newman-navy px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-newman-gold hover:text-newman-navy focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-blue">
                {{ __('destinations.explore_attractions') }}
            </a>
            <a href="#plan-destination" class="inline-flex min-h-11 items-center text-sm font-semibold text-newman-navy underline decoration-newman-gold underline-offset-4 transition-colors hover:text-newman-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-blue">
                {{ __('destinations.plan_visit') }}
            </a>
        </div>
    </div>
</div>

<section id="destination-attractions" aria-labelledby="destination-attractions-heading" class="scroll-mt-28 bg-[#f9f7f3] py-12 sm:py-16 lg:py-24">
    <div class="mx-auto w-[calc(100%-2rem)] max-w-7xl sm:w-[92%]">
        <header class="destination-reveal mx-auto max-w-3xl text-center" data-aos="fade-up" data-aos-duration="650" data-aos-offset="25">
            <h2 id="destination-attractions-heading" class="text-3xl font-bold leading-tight tracking-[-0.04em] text-newman-navy sm:text-4xl lg:text-5xl">
                {{ __('destinations.attractions', ['place' => $place['name']]) }}
            </h2>
        </header>

        <div class="mt-8 grid gap-6 sm:mt-12 sm:gap-8 lg:gap-10">
            @foreach ($place['attractions'] as $key => $attraction)
                @php($copy = __("destinations.places.$slug.attractions.$key"))
                <article class="destination-reveal grid overflow-hidden rounded-[1.2rem] border border-newman-navy/15 bg-white shadow-[0_12px_28px_rgba(7,30,51,0.08)] md:grid-cols-2" data-aos="fade-up" data-aos-duration="650" data-aos-offset="25">
                    <figure @class(['min-w-0', 'md:order-2' => $loop->even])>
                        <img
                            src="{{ asset($attraction['image']) }}"
                            alt=""
                            loading="lazy"
                            decoding="async"
                            class="block aspect-[4/3] w-full bg-newman-sand object-cover md:h-full"
                            @if (isset($attraction['position'])) style="object-position: {{ $attraction['position'] }}" @endif
                        >
                    </figure>
                    <div class="min-w-0 self-center px-5 py-6 sm:px-7 sm:py-8 lg:p-12">
                        <div aria-hidden="true" class="h-0.5 w-10 bg-newman-gold"></div>
                        <h3 class="mt-3 text-2xl font-bold leading-tight tracking-[-0.035em] text-newman-navy sm:text-3xl lg:text-4xl">{{ $copy['title'] }}</h3>
                        <p class="mt-3 max-w-prose text-base leading-relaxed text-newman-navy/85 lg:mt-4 lg:text-lg">{{ $copy['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="plan-destination" class="destination-plan scroll-mt-28 border-t border-newman-gold/45 bg-newman-navy py-10 text-center text-white sm:py-14" aria-labelledby="destination-plan-heading">
    <div class="destination-reveal mx-auto w-[calc(100%-2rem)] max-w-2xl" data-aos="fade-up" data-aos-duration="650" data-aos-offset="20">
        <h2 id="destination-plan-heading" class="text-2xl font-semibold tracking-tight sm:text-3xl">{{ __('destinations.plan_heading', ['place' => $place['name']]) }}</h2>
        <p class="mt-3 text-base leading-relaxed text-white/85">{{ __('destinations.plan_intro') }}</p>
        <div class="mt-6">
            <a href="{{ route('custom-trip.create', ['destination' => $slug]) }}#trip-form" class="inline-flex min-h-12 items-center bg-newman-gold px-5 py-3 text-sm font-bold text-newman-navy transition-colors hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-gold">
                {{ __('destinations.plan_trip') }}
            </a>
        </div>
        @if ($tours->isNotEmpty())
            <details class="group mx-auto mt-4 max-w-md overflow-hidden rounded-lg border border-white/20 bg-white/5 text-left">
                <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-4 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10 hover:text-newman-gold focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-newman-gold [&::-webkit-details-marker]:hidden">
                    {{ __('destinations.view_tours', ['place' => $place['name']]) }}
                    <span aria-hidden="true" class="mr-1 size-2 shrink-0 rotate-45 border-r-2 border-b-2 border-newman-gold group-open:rotate-225"></span>
                </summary>
                <ul class="divide-y divide-white/10 border-t border-white/15">
                    @foreach ($tours as $relatedTour)
                        @php($thumbnail = \App\Support\TourViewData::imageUrl($relatedTour->main_image))
                        <li>
                            <a href="{{ route('tours.detail', $relatedTour->slug) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10 hover:text-newman-gold focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-newman-gold">
                                <img src="{{ $thumbnail === asset('images/tour-placeholder.jpg') ? asset($hero['image']) : $thumbnail }}" alt="" width="56" height="48" loading="lazy" decoding="async" class="h-12 w-14 shrink-0 rounded object-cover">
                                <span class="min-w-0 flex-1 wrap-break-word">{{ \App\Http\Middleware\SetLocale::text($relatedTour->title) }}</span>
                                <span aria-hidden="true" class="shrink-0 text-newman-gold">&rarr;</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>
        @endif
    </div>
</section>

@endsection
