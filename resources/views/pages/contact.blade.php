@extends('layouts.app')

@section('meta_title', 'Contact Us | Newman Tour Bali')
@section('meta_description', 'Contact Newman Tour Bali to discuss private tours, pickup areas, availability, or a custom itinerary. Get personal help planning your Bali trip.')
@section('meta_image', asset('images/hero-contact.webp'))

@section('content')
<section class="page-hero relative overflow-hidden bg-newman-navy pt-32 text-white sm:pt-36 lg:pt-40">
    <div class="absolute inset-0">
        <img
            src="{{ asset('images/hero-contact.webp') }}"
            alt="{{ __('Contact Newman Tour Bali') }}"
            width="6240"
            height="4160"
            loading="eager"
            fetchpriority="high"
            decoding="async"
            class="h-full w-full object-cover opacity-55"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-newman-navy via-newman-navy/76 to-newman-navy/30"></div>
    </div>

    <div class="absolute inset-0 opacity-20">
        <div class="h-full w-full bali-pattern"></div>
    </div>

    <div class="page-hero-content relative mx-auto w-[92%] max-w-7xl pb-20 sm:pb-24 lg:pb-28">
        <div data-aos="fade-up" class="max-w-4xl">
            <a
                href="{{ route('home') }}"
                class="inline-flex border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-white/80 backdrop-blur-md transition hover:border-newman-gold hover:bg-newman-gold hover:text-newman-navy"
            >
                {{ __('← Back to home') }}
            </a>

            <p class="mt-8 text-xs font-bold uppercase tracking-[0.38em] text-newman-gold">
                {{ __('Contact Newman') }}
            </p>

            <h1 class="mt-5 text-4xl font-semibold leading-tight tracking-[-0.05em] sm:text-6xl lg:text-7xl">
                {{ __('Ask anything about your Bali trip.') }}
            </h1>

            <p class="mt-6 max-w-2xl text-base leading-8 text-white/70 sm:text-lg">
                {{ __('Have a question about routes, timing, pickup area, or a custom Bali day? Send a simple message and Newman will help you plan it calmly.') }}
            </p>
        </div>
    </div>
</section>

<section
    x-data="{
        name: '',
        whatsapp: '',
        message: '',
        get whatsappUrl() {
            const text = [
                @js(__('Hello Newman Tour Bali, I want to ask about a Bali trip.')),
                '',
                @js(__('Name: ')) + (this.name || '-'),
                @js(__('WhatsApp: ')) + (this.whatsapp || '-'),
                @js(__('Message: ')) + (this.message || '-'),
                '',
                @js(__('Please help me with the details. Thank you.'))
            ].join('\n');

            return 'https://wa.me/6287887243495?text=' + encodeURIComponent(text);
        }
    }"
    class="relative overflow-hidden bg-white py-16 sm:py-20 lg:py-24"
>
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-newman-gold/30 to-transparent"></div>

    <div class="contact-layout mx-auto grid w-[calc(100%-2rem)] max-w-7xl gap-8 sm:w-[92%] sm:gap-10 xl:grid-cols-[0.82fr_1.18fr] xl:items-start xl:gap-12">
        <div data-aos="fade-up" class="contact-info min-w-0 space-y-5">
            <div class="contact-quick contact-card border border-gray-100 bg-newman-sand p-6 shadow-sm shadow-newman-navy/5 sm:p-7">
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-newman-blue">
                    {{ __('Quick Contact') }}
                </p>

                <h2 class="mt-4 text-3xl font-semibold leading-tight tracking-[-0.04em] text-newman-navy sm:text-4xl">
                    {{ __('The easiest way is through WhatsApp.') }}
                </h2>

                <p class="mt-4 text-base leading-8 text-gray-600">
                    {{ __('Send your question, date, hotel area, or places you want to visit. It does not need to be perfect yet.') }}
                </p>

                <a
                    href="https://wa.me/6287887243495"
                    target="_blank"
                    class="mt-7 inline-flex bg-newman-navy px-6 py-4 text-sm font-bold uppercase tracking-[0.16em] text-white transition duration-300 hover:-translate-y-1 hover:bg-newman-blue hover:shadow-xl"
                >
                    {{ __('Chat on WhatsApp') }}
                </a>
            </div>

            <div data-aos="fade-up" data-aos-delay="100" class="contact-support grid gap-5 md:grid-cols-2 xl:grid-cols-1">
                <div class="contact-card border border-gray-100 bg-white p-6 shadow-sm shadow-newman-navy/5">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-newman-gold">
                        {{ __('Based In') }}
                    </p>

                    <h3 class="mt-3 text-2xl font-semibold text-newman-navy">
                        {{ __('Bali, Indonesia') }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        {{ __('Private trips can start from common hotel areas around Bali based on route and availability.') }}
                    </p>
                </div>

                <div class="contact-card border border-gray-100 bg-white p-6 shadow-sm shadow-newman-navy/5">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-newman-gold">
                        {{ __('Best For') }}
                    </p>

                    <h3 class="mt-3 text-2xl font-semibold text-newman-navy">
                        {{ __('Simple trip questions') }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        {{ __('Ask about route ideas, pickup timing, custom plans, or which tour fits your day best.') }}
                    </p>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-delay="100" class="contact-photo-wrap contact-card overflow-hidden border border-gray-100 bg-white shadow-sm shadow-newman-navy/5">
                <img
                    src="{{ asset('images/gall14.jpeg') }}"
                    alt="{{ __('Bali trip moment with Newman') }}"
                    width="1280"
                    height="960"
                    loading="lazy"
                    decoding="async"
                    class="contact-photo h-60 w-full object-cover sm:h-72 xl:h-64"
                >

                <div class="p-5">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-newman-blue">
                        {{ __('Travel Note') }}
                    </p>

                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        {{ __('A good Bali plan usually starts from one simple question: “Where do you want the day to feel slow, beautiful, and comfortable?”') }}
                    </p>
                </div>
            </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="120" class="contact-message contact-card min-w-0 border border-gray-100 bg-white p-5 shadow-sm shadow-newman-navy/5 sm:p-7 xl:p-8">
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-[0.35em] text-newman-gold">
                    {{ __('Send A Message') }}
                </p>

                <h2 class="mt-4 text-3xl font-semibold leading-tight tracking-[-0.04em] text-newman-navy sm:text-5xl">
                    {{ __('Tell us what you need help with.') }}
                </h2>

                <p class="mt-5 max-w-2xl text-base leading-8 text-gray-600">
                    {{ __('This message will open WhatsApp with your details filled in, so it feels quick and natural.') }}
                </p>
            </div>

            <form class="grid gap-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold text-newman-navy">
                            {{ __('Name') }}
                        </label>

                        <input
                            x-model="name"
                            type="text"
                            placeholder="{{ __('Your name') }}"
                            class="contact-input mt-2"
                        >
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-newman-navy">
                            {{ __('WhatsApp') }}
                        </label>

                        <input
                            x-model="whatsapp"
                            type="text"
                            placeholder="{{ __('Your WhatsApp number') }}"
                            class="contact-input mt-2"
                        >
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-newman-navy">
                        {{ __('What do you want to ask?') }}
                    </label>

                    <textarea
                        x-model="message"
                        rows="7"
                        placeholder="{{ __('Example: Hi Newman, we will stay in Ubud for 2 days and want a relaxed private tour with rice terrace and waterfall.') }}"
                        class="contact-input mt-2 resize-none"
                    ></textarea>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <button
                        type="button"
                        data-analytics-whatsapp
                        @click="window.open(whatsappUrl, '_blank', 'noopener,noreferrer')"
                        class="flex items-center justify-center bg-newman-navy px-6 py-4 text-center text-sm font-bold uppercase tracking-[0.16em] text-white transition duration-300 hover:-translate-y-1 hover:bg-newman-blue hover:shadow-xl"
                    >
                        {{ __('Send via WhatsApp') }}
                    </button>

                    <a
                        href="{{ route('custom-trip.create') }}"
                        class="border border-newman-navy/15 px-6 py-4 text-center text-sm font-bold uppercase tracking-[0.16em] text-newman-navy transition duration-300 hover:-translate-y-1 hover:border-newman-gold hover:bg-newman-gold"
                    >
                        {{ __('Booking Request') }}
                    </a>
                </div>

                <p class="text-sm leading-7 text-gray-500">
                    {{ __('Your details stay in the WhatsApp message and are only sent when you choose to continue.') }}
                </p>
            </form>
        </div>
    </div>
</section>

<section
    id="location"
    aria-labelledby="contact-location-heading"
    class="relative overflow-hidden py-14 text-white sm:py-16 lg:py-20"
>
    {{-- Bali location background --}}
    <div class="absolute inset-0" aria-hidden="true">
        <img
            src="{{ asset('images/contact-img.webp') }}"
            alt=""
            class="h-full w-full object-cover object-center"
            loading="lazy"
        >

        {{-- Keep the image atmospheric while preserving text/map readability --}}
       

        <div
            class="absolute inset-0 bg-gradient-to-r from-newman-navy/95 via-newman-navy/78 to-newman-navy/62"
        ></div>
    </div>

    {{-- Keep the existing subtle Newman texture --}}
    <div class="absolute inset-0 opacity-[0.035]" aria-hidden="true">
        <div class="h-full w-full bali-pattern"></div>
    </div>

    <div
        class="relative mx-auto grid w-[calc(100%-2rem)] max-w-7xl gap-9
               sm:w-[92%] sm:gap-10
               xl:grid-cols-[0.68fr_1.32fr] xl:items-center xl:gap-14"
    >
        <div data-aos="fade-up" class="max-w-xl">
            <p class="text-base leading-8 text-white/72 sm:text-lg">
                {{ __('This is Newman&rsquo;s public location in Bali. Use the map when you need directions, then share your hotel or pickup area so the day can be planned naturally around your route.') }}
            </p>

            <div class="mt-7 space-y-4 border-t border-white/15 pt-6">
                <div class="grid gap-1 sm:grid-cols-[8rem_1fr] sm:gap-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-newman-gold">
                        {{ __('Based in') }}
                    </p>

                    <p class="leading-7 text-white/82">
                        {{ __('Bali, Indonesia') }}
                    </p>
                </div>

                <div class="grid gap-1 sm:grid-cols-[8rem_1fr] sm:gap-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-newman-gold">
                        {{ __('Trip pickup') }}
                    </p>

                    <p class="leading-7 text-white/82">
                        {{ __('Hotel pickup details are confirmed personally for each route.') }}
                    </p>
                </div>
            </div>

            <a
                href="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d483.7783814522578!2d115.34035468088022!3d-8.530035366967237!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zOMKwMzEnNDYuNyJTIDExNcKwMjAnMjUuNyJF!5e1!3m2!1sid!2sid!4v1771117949086!5m2!1sid!2sid"
                target="_blank"
                rel="noopener noreferrer"
                class="group mt-7 inline-flex items-center gap-3 border-b border-newman-gold/70
                       pb-2 text-sm font-bold uppercase tracking-[0.16em] text-newman-gold
                       transition hover:border-white hover:text-white"
            >
                {{ __('Open in Google Maps') }}

                <span
                    aria-hidden="true"
                    class="transition group-hover:translate-x-1"
                >
                    &rarr;
                </span>
            </a>
        </div>

        <div
            data-aos="fade-up"
            data-aos-delay="100"
            class="min-w-0"
        >
            <div class="relative">
                <div
                    aria-hidden="true"
                    class="absolute -left-3 -top-3 h-14 w-14 border-l border-t
                           border-newman-gold/70
                           sm:-left-4 sm:-top-4 sm:h-20 sm:w-20"
                ></div>

                <div
                    class="relative h-[320px] overflow-hidden border border-white/15
                           bg-newman-navy/30 shadow-2xl shadow-black/25
                           sm:h-[400px] xl:h-[470px]"
                >
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d483.7783814522578!2d115.34035468088022!3d-8.530035366967237!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zOMKwMzEnNDYuNyJTIDExNcKwMjAnMjUuNyJF!5e1!3m2!1sid!2sid!4v1771117949086!5m2!1sid!2sid"
                        title="{{ __('Newman Tour Bali public location on Google Maps') }}"
                        class="absolute inset-0 h-full w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/58">
                {{ __('The map shows Newman&rsquo;s public location in Bali. Tour pickup and meeting details can still be arranged around your stay.') }}
            </p>
        </div>
    </div>
</section>

<section class="relative overflow-hidden py-16 sm:py-20 lg:py-24">
    <div class="absolute inset-0 opacity-[0.05]">
        <div class="h-full w-full bali-pattern"></div>
    </div>

    <div class="relative mx-auto w-[92%] max-w-7xl">
        <div data-aos="fade-up" class="mb-10 max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.35em] text-newman-blue">
                {{ __('Before You Message') }}
            </p>

            <h2 class="mt-4 text-3xl font-semibold leading-tight tracking-[-0.04em] text-newman-navy sm:text-5xl">
                {{ __('A few details help make the reply easier.') }}
            </h2>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            <div data-aos="fade-up" class="contact-card border border-gray-100 bg-white p-6 shadow-sm shadow-newman-navy/5">
                <p class="text-3xl font-semibold text-newman-gold">01</p>
                <h3 class="mt-5 text-xl font-semibold text-newman-navy">
                    {{ __('Your travel date') }}
                </h3>
                <p class="mt-3 text-sm leading-7 text-gray-600">
                    {{ __('Mention the date or month of your trip so availability can be checked.') }}
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="90" class="contact-card border border-gray-100 bg-white p-6 shadow-sm shadow-newman-navy/5">
                <p class="text-3xl font-semibold text-newman-gold">02</p>
                <h3 class="mt-5 text-xl font-semibold text-newman-navy">
                    {{ __('Places you like') }}
                </h3>
                <p class="mt-3 text-sm leading-7 text-gray-600">
                    {{ __('Send any places you want to visit, even if the route is not fixed yet.') }}
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="180" class="contact-card border border-gray-100 bg-white p-6 shadow-sm shadow-newman-navy/5">
                <p class="text-3xl font-semibold text-newman-gold">03</p>
                <h3 class="mt-5 text-xl font-semibold text-newman-navy">
                    {{ __('Your hotel area') }}
                </h3>
                <p class="mt-3 text-sm leading-7 text-gray-600">
                    {{ __('Pickup area helps estimate route timing and the best order of stops.') }}
                </p>
            </div>
        </div>

        
    </div>
</section>
@endsection
