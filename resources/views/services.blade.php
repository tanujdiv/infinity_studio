@extends('layouts.app')

@section('title', 'Our Services | Infinity Studios Lush')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/services.css') }}">
@endpush

@section('content')
    <div id="services-content">

        <!-- Page Header Banner Block -->
        <section id="services-content-banner-section"
            class="services-content-banner-block relative py-14 sm:py-20 bg-gradient-to-b from-black via-[#141009] to-brand-dark border-b border-brand-gold/20 text-center">
            <div id="services-content-banner-inner" class="max-w-4xl mx-auto px-4">
                <span
                    class="inline-block text-brand-gold uppercase text-[10px] sm:text-xs tracking-[0.3em] font-semibold mb-2 border border-brand-gold/30 px-3.5 py-1 rounded-full bg-black/50">
                    THE ART OF CELEBRATION
                </span>
                <h1 class="font-serif text-3xl sm:text-6xl text-white font-bold tracking-tight mt-2">
                    Our <span class="services-content-gold-text">Expertise</span>
                </h1>
                <div class="w-16 h-1 bg-brand-gold mx-auto mt-4 rounded-full"></div>
                <p class="text-neutral-400 text-xs sm:text-base mt-4 max-w-2xl mx-auto leading-relaxed">
                    The Art of Capturing Every Occasion. Explore our complete suite of luxury photography, cinema films, and
                    handcrafted keepsakes.
                </p>
            </div>
        </section>

        @foreach ($services as $service)
            @php
                $isLight = $service->theme_variant === 'light';
                $words = explode(' ', $service->tagline ?? $service->title);
                $highlight = count($words) > 2 ? implode(' ', array_slice($words, -2)) : array_pop($words);
                $prefix = trim(str_replace($highlight, '', $service->tagline ?? $service->title));
            @endphp

            <section id="{{ $service->slug }}"
                class="services-content-service-block py-14 sm:py-24 {{ $isLight ? 'bg-[#F8F9FA] border-b border-neutral-300' : 'bg-brand-dark border-b border-white/5' }} relative scroll-mt-24">
                <div class="max-w-7xl mx-auto px-4 sm:px-8">
                    <div class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                        <div class="lg:col-span-6 {{ $isLight ? 'order-1 lg:order-2' : '' }} space-y-4">
                            <div
                                class="inline-flex items-center space-x-2 {{ $isLight ? 'text-brand-goldDark font-bold' : 'text-brand-gold font-semibold' }} text-xs uppercase tracking-widest">
                                <i class="{{ $service->icon }}"></i>
                                <span>{{ $service->subtitle }}</span>
                            </div>
                            <h2
                                class="font-serif text-2xl sm:text-5xl {{ $isLight ? 'text-neutral-900' : 'text-white' }} font-bold leading-tight">
                                {{ $prefix }} <span
                                    class="{{ $isLight ? 'services-content-gold-dark-text' : 'services-content-gold-text' }}">{{ $highlight }}</span>
                            </h2>
                            <p
                                class="{{ $isLight ? 'text-neutral-700' : 'text-neutral-300 font-light' }} text-xs sm:text-base leading-relaxed">
                                {{ $service->description }}
                            </p>
                            @if (!empty($service->features))
                                <div
                                    class="services-content-features-grid pt-2 text-xs {{ $isLight ? 'text-neutral-800 font-medium' : 'text-neutral-300' }}">
                                    @foreach ($service->features as $feature)
                                        <p><i
                                                class="fa-solid fa-check {{ $isLight ? 'text-brand-goldDark' : 'text-brand-gold' }} mr-1.5"></i>
                                            {{ $feature }}</p>
                                    @endforeach
                                </div>
                            @endif
                            <div class="pt-4 flex flex-wrap items-center gap-3">
                                @if ($service->primary_cta_route && Route::has($service->primary_cta_route))
                                    <a href="{{ route($service->primary_cta_route) }}"
                                        class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform inline-flex items-center">
                                        {{ $service->primary_cta_text ?? 'EXPLORE MORE' }}
                                    </a>
                                    <button onclick="toggleModal(true)"
                                        class="{{ $isLight ? 'border border-brand-goldDark text-neutral-900 hover:bg-neutral-900 hover:text-white font-semibold' : 'border border-brand-gold/40 text-brand-goldLight hover:text-white' }} text-xs uppercase tracking-wider px-5 py-3 rounded-full transition">
                                        Book Date
                                    </button>
                                @else
                                    <button onclick="toggleModal(true)"
                                        class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                        <i class="fa-solid fa-calendar-check mr-1.5"></i>
                                        {{ $service->primary_cta_text ?? 'BOOK THIS SERVICE' }}
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div
                            class="services-content-media-frame lg:col-span-6 {{ $isLight ? 'order-2 lg:order-1 border-2 border-brand-gold' : 'border border-brand-gold/30' }} relative rounded-2xl shadow-2xl">
                            <img src="{{ asset($service->image) }}" alt="{{ $service->title }}"
                                class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        <!-- BEYOND EVERY EXPECTATION CALLOUT BLOCK -->
        <section id="services-content-callout-section"
            class="services-content-callout-block py-12 sm:py-20 bg-brand-dark text-center">
            <div id="services-content-callout-inner" class="max-w-4xl mx-auto px-4">
                <span class="text-brand-gold uppercase text-[10px] sm:text-xs tracking-[0.25em] font-bold block mb-2">BEYOND
                    EVERY EXPECTATION</span>
                <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold">Is Your Big Day Ready for the Spotlight?
                </h2>
                <p class="text-neutral-400 text-xs sm:text-base mt-3 max-w-2xl mx-auto leading-relaxed">
                    From breathtaking celebrations to the finest details, we capture the grandeur of your occasion with
                    refined artistry and cinematic vision.
                </p>
                <div id="services-content-callout-actions" class="mt-7 flex flex-wrap justify-center gap-3 sm:gap-4">
                    <button onclick="toggleModal(true)"
                        class="services-content-gold-btn text-black font-bold text-xs uppercase tracking-wider px-8 py-3.5 rounded-full shadow-lg hover:scale-105 transition transform">
                        <i class="fa-solid fa-calendar-check mr-1.5"></i> DIRECT DATE LOCK
                    </button>
                    <a href="{{ route('gallery') }}"
                        class="border border-brand-gold/50 text-brand-goldLight hover:border-brand-gold hover:text-white font-semibold text-xs uppercase tracking-wider px-8 py-3.5 rounded-full transition">
                        EXPLORE OUR WORK
                    </a>
                </div>
            </div>
        </section>

    </div>
@endsection