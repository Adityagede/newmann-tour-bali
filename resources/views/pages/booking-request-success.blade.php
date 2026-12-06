@extends('layouts.app')

@section('meta_title', 'Booking Request Received | Newman Tour Bali')
@section('meta_description', 'Your Bali tour booking request has been received. Review the next steps and contact Newman Tour Bali to confirm availability and trip details.')
@section('meta_robots', 'noindex, nofollow')

@section('content')
    @php
        $tour = $booking->tour_snapshot ?? [];
        $selection = $booking->selection_snapshot ?? [];
        $transport = $booking->transport_snapshot;
        $transportLabel = is_string($transport)
            ? $transport
            : ($transport['label'] ?? $transport['vehicle_name'] ?? $transport['name'] ?? 'Arranged personally by Newman');

        $money = static fn (int $amount): string => $booking->currency.' '.number_format($amount, 0, ',', '.');
        $participantLabel = $selection['participant_label']
            ?? $booking->total_participants.' '.($booking->total_participants === 1 ? 'guest' : 'guests');
        $statusLabel = $booking->status === 'pending' ? __('Pending confirmation') : ucfirst($booking->status);

        $statusClasses = [
            'pending' => 'bg-amber-100 text-amber-900',
            'contacted' => 'bg-blue-100 text-blue-900',
            'confirmed' => 'bg-green-100 text-green-900',
            'cancelled' => 'bg-red-100 text-red-900',
            'completed' => 'bg-newman-sand text-newman-navy',
        ];

        $statusSummary = [
            'pending' => 'Newman will personally check your date, route and pickup details before confirming the trip.',
            'contacted' => 'Newman has started reviewing your request and will confirm the remaining trip details with you.',
            'confirmed' => 'Your trip has been confirmed. Keep this booking reference with your trip details.',
            'cancelled' => 'This booking request has been cancelled. Contact Newman if you need any clarification.',
            'completed' => 'This trip has been completed. Thank you for choosing Newman Tour Bali.',
        ][$booking->status] ?? 'Contact Newman if you need more information about this booking request.';

        $currentStep = match ($booking->status) {
            'pending' => 1,
            'contacted' => 2,
            default => null,
        };
    @endphp

    <div class="booking-request-receipt min-h-screen bg-newman-sand/50 px-4 pt-24 pb-20 text-newman-navy sm:px-6 sm:pt-28 lg:pt-32">
        <div class="mx-auto max-w-5xl">
            <header class="overflow-hidden rounded-[24px] border border-newman-navy/15 bg-white shadow-[0_2px_6px_rgba(7,30,51,0.08),0_14px_32px_rgba(7,30,51,0.16)]">
                <div class="relative isolate overflow-hidden bg-newman-navy">
                    <img src="{{ asset('images/hero-booking.webp') }}" alt="" aria-hidden="true"
                        class="pointer-events-none absolute inset-y-0 right-0 -z-20 h-full w-full object-cover object-[50%_62%] opacity-65 sm:w-[65%]"
                        decoding="async">
                    <div class="pointer-events-none absolute inset-0 -z-10 bg-linear-to-r from-newman-navy via-newman-navy/95 to-newman-navy/60 sm:via-newman-navy/85 sm:to-newman-navy/25"></div>

                    <div class="flex max-w-2xl flex-col items-start gap-3 px-5 py-5 sm:flex-row sm:items-start sm:gap-5 sm:px-8 sm:py-8">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-newman-gold text-xl font-bold text-newman-navy sm:size-12" aria-hidden="true">✓</span>
                        <div>
                            <h1 class="text-3xl font-semibold tracking-[-0.035em] text-white sm:text-5xl">
                                {{ __('Request received') }}
                            </h1>
                            <p class="mt-2 max-w-md text-sm leading-6 text-white/90 sm:text-base">
                                {{ \App\Http\Middleware\SetLocale::text($statusSummary) }}
                            </p>
                        </div>
                    </div>
                </div>

                <dl class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-t border-newman-navy/10 px-5 py-3.5 sm:px-8 sm:py-4">
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-600">{{ __('Booking reference') }}</dt>
                        <dd class="mt-0.5 select-all font-mono text-sm font-semibold tracking-[0.035em] break-all text-newman-navy sm:text-lg">
                            {{ $booking->booking_reference }}
                        </dd>
                    </div>

                    <div>
                        <dt class="sr-only">{{ __('Status') }}</dt>
                        <dd class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses[$booking->status] ?? 'bg-slate-100 text-slate-700' }}">
                            <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                            {{ \App\Http\Middleware\SetLocale::text($statusLabel) }}
                        </dd>
                    </div>
                </dl>
            </header>

            <div class="mt-4 grid items-start gap-4 sm:mt-6 sm:gap-6 lg:grid-cols-[minmax(0,1.65fr)_minmax(0,1fr)]">
                <section aria-labelledby="journey-summary-heading" class="min-w-0 overflow-hidden rounded-[22px] border border-newman-navy/15 bg-white shadow-[0_2px_5px_rgba(7,30,51,0.09),0_10px_24px_rgba(7,30,51,0.13)]">
                    <div class="px-5 pt-5 sm:px-7 sm:pt-6">
                        <h2 id="journey-summary-heading" class="text-2xl font-semibold tracking-[-0.025em]">
                            {{ \App\Http\Middleware\SetLocale::text($tour['title'] ?? 'Private Bali tour') }}
                        </h2>
                    </div>

                    <dl class="grid grid-cols-2 gap-x-4 px-5 pt-1 sm:gap-x-7 sm:px-7">
                        <div class="col-span-2 border-b border-newman-navy/10 py-3.5 sm:col-span-1">
                            <dt class="text-xs font-medium text-slate-600">{{ __('Travel date') }}</dt>
                            <dd class="mt-1 text-sm leading-5 font-semibold sm:text-base">
                                <time datetime="{{ $booking->travel_date?->toDateString() }}">
                                    {{ $booking->travel_date?->locale(app()->getLocale())->translatedFormat('d F Y') }}
                                </time>
                                @if ($booking->starting_time)
                                    <span class="whitespace-nowrap">{{ __('at') }} {{ $booking->pickupTimeLabel() }} WITA</span>
                                @else
                                    <span class="mt-1 block text-xs leading-5 font-normal text-slate-600">{{ $booking->pickupTimeLabel() }}</span>
                                @endif
                            </dd>
                        </div>

                        <div class="border-b border-newman-navy/10 py-3.5">
                            <dt class="text-xs font-medium text-slate-600">{{ __('Guests') }}</dt>
                            <dd class="mt-1 text-sm leading-5 font-semibold sm:text-base">{{ \App\Http\Middleware\SetLocale::text($participantLabel) }}</dd>
                        </div>

                        <div class="border-b border-newman-navy/10 py-3.5 sm:border-b-0">
                            <dt class="text-xs font-medium text-slate-600">{{ __('Language') }}</dt>
                            <dd class="mt-1 text-sm leading-5 font-semibold sm:text-base">{{ __($booking->language) }}</dd>
                        </div>

                        <div class="col-span-2 py-3.5 sm:col-span-1">
                            <dt class="text-xs font-medium text-slate-600">{{ __('Transport') }}</dt>
                            <dd class="mt-1 text-sm leading-5 font-semibold sm:text-base">{{ \App\Http\Middleware\SetLocale::text($transportLabel) }}</dd>
                        </div>
                    </dl>

                    <div class="border-t border-newman-gold/60 bg-newman-navy px-5 py-4 text-white sm:px-7 sm:py-5">
                        <dl class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1.5">
                            <dt class="text-sm font-semibold">{{ __('Estimated total') }}</dt>
                            <dd class="text-xl font-bold tracking-[-0.02em] text-newman-gold sm:text-2xl">{{ $money((int) $booking->estimated_total) }}</dd>
                        </dl>
                        @if ($booking->discount_amount > 0)
                            <p class="mt-1 text-xs font-medium text-newman-sand">
                                {{ __('Includes') }} {{ $money((int) $booking->discount_amount) }} {{ __('discount') }}
                            </p>
                        @endif
                        <p class="mt-2 text-xs leading-5 text-white/80">{{ __('No online payment is required at this stage.') }}</p>
                    </div>
                </section>

                <aside class="min-w-0 rounded-[22px] border border-newman-navy/15 bg-white p-5 shadow-[0_2px_5px_rgba(7,30,51,0.09),0_10px_24px_rgba(7,30,51,0.13)] sm:p-7">
                    @if ($currentStep !== null)
                        <h2 class="text-2xl font-semibold tracking-[-0.025em]">{{ __('What happens next') }}</h2>
                        <ol class="mt-4 space-y-4 border-l border-newman-gold/60 pl-4">
                            @foreach ([
                                ['Newman checks your plan', 'We review availability, timing and pickup details.'],
                                ['We get in touch', 'Your confirmation is sent using the contact details you provided.'],
                                ['Your trip is confirmed', 'Once everything is ready, your Bali day is officially set.'],
                            ] as [$title, $description])
                                <li class="relative" @if ($currentStep === $loop->iteration) aria-current="step" @endif>
                                    <span aria-hidden="true" @class([
                                        'absolute top-[0.4rem] -left-[calc(1rem+5px)] size-2.5 rounded-full ring-2 ring-white',
                                        'bg-newman-gold' => $loop->iteration <= $currentStep,
                                        'border border-newman-gold bg-white' => $loop->iteration > $currentStep,
                                    ])></span>
                                    <h3 class="text-sm font-semibold">{{ __($title) }}</h3>
                                    <p class="mt-0.5 text-xs leading-5 text-slate-600">{{ __($description) }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    <p @class([
                        'text-xs leading-5 text-slate-600',
                        'mt-4 border-t border-newman-navy/10 pt-3' => $currentStep !== null,
                    ])>{{ __('Keep your booking reference when contacting Newman.') }}</p>

                    <nav aria-label="{{ __('Booking confirmation actions') }}" class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1">
                        <a href="{{ route('tours') }}"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-newman-navy px-4 py-2 text-sm font-semibold text-white transition hover:bg-newman-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-gold">
                            {{ __('Explore other tours') }}
                        </a>
                        <a href="{{ route('home') }}"
                            class="inline-flex min-h-11 items-center text-sm font-semibold text-newman-blue underline decoration-newman-blue/40 underline-offset-4 hover:decoration-newman-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-gold">
                            {{ __('Back to home') }}
                        </a>
                    </nav>
                </aside>
            </div>
        </div>
    </div>
@endsection
