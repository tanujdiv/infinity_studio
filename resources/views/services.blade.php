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

        <!-- SERVICE 01: GRAND WEDDING CINEMATOGRAPHY BLOCK -->
        <section id="wedding-films"
            class="services-content-service-block py-14 sm:py-24 bg-brand-dark relative border-b border-white/5 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-wedding-films-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-wedding-films-info" class="lg:col-span-6 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-gold text-xs uppercase tracking-widest font-semibold">
                            <i class="fa-solid fa-film"></i>
                            <span>01 • CINEMATIC GRANDEUR</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold leading-tight">
                            The Art of <span class="services-content-gold-text">Timeless Weddings</span>
                        </h2>
                        <p class="text-neutral-300 text-xs sm:text-base leading-relaxed font-light">
                            Grand celebrations, royal traditions and heartfelt emotions. We transform your wedding into an
                            exquisite cinematic experience, preserving every beautiful detail through timeless storytelling.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-300">
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Signature Wedding Films</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Cinematic Wedding Highlights</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Artistic Storytelling</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Grand Celebration Coverage</p>
                        </div>
                        <div class="pt-4 flex flex-wrap items-center gap-3">
                            <a href="films.html"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-play mr-1.5"></i> EXPLORE OUR FILMS
                            </a>
                            <button onclick="toggleModal(true)"
                                class="border border-brand-gold/40 text-brand-goldLight hover:text-white text-xs uppercase tracking-wider px-5 py-3 rounded-full transition">
                                Book Date
                            </button>
                        </div>
                    </div>
                    <div id="services-content-wedding-films-media"
                        class="services-content-media-frame lg:col-span-6 relative rounded-2xl border border-brand-gold/30 shadow-2xl">
                        <img src="gallery/image_1.jpg.jpeg" alt="The Art of Timeless Weddings"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE 02: CANDID PHOTOGRAPHY BLOCK (CREAM CONTRAST) -->
        <section id="candid-photography"
            class="services-content-service-block py-14 sm:py-24 bg-[#F8F9FA] relative border-b border-neutral-300 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-candid-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-candid-media"
                        class="services-content-media-frame lg:col-span-6 order-2 lg:order-1 relative rounded-2xl border-2 border-brand-gold shadow-2xl">
                        <img src="gallery/image_2.jpg.jpeg" alt="Moments Beyond Posed Perfection"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                    <div id="services-content-candid-info" class="lg:col-span-6 order-1 lg:order-2 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-goldDark text-xs uppercase tracking-widest font-bold">
                            <i class="fa-solid fa-camera-retro"></i>
                            <span>02 • UNSCRIPTED ELEGANCE</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-neutral-900 font-bold leading-tight">
                            Moments Beyond <span class="services-content-gold-dark-text">Posed Perfection</span>
                        </h2>
                        <p class="text-neutral-700 text-xs sm:text-base leading-relaxed">
                            Beautifully spontaneous, effortlessly timeless. We capture genuine emotions, intimate glances
                            and cherished moments through an artistic lens, creating photographs that tell your story
                            naturally.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-800 font-medium">
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Candid Wedding Portraits</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Genuine Emotional Moments</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Couple & Family Frames</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Fine-Art Photography</p>
                        </div>
                        <div class="pt-4 flex flex-wrap items-center gap-3">
                            <a href="gallery.html"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-images mr-1.5"></i> EXPLORE OUR GALLERY
                            </a>
                            <button onclick="toggleModal(true)"
                                class="border border-brand-goldDark text-neutral-900 hover:bg-neutral-900 hover:text-white text-xs uppercase tracking-wider px-5 py-3 rounded-full transition font-semibold">
                                Inquire Dates
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE 03: PRE-WEDDING STORIES BLOCK -->
        <section id="pre-wedding"
            class="services-content-service-block py-14 sm:py-24 bg-brand-dark relative border-b border-white/5 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-prewedding-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-prewedding-info" class="lg:col-span-6 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-gold text-xs uppercase tracking-widest font-semibold">
                            <i class="fa-solid fa-heart"></i>
                            <span>03 • ROMANTIC ESCAPADES</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold leading-tight">
                            A Love Story <span class="services-content-gold-text">of Your Own</span>
                        </h2>
                        <p class="text-neutral-300 text-xs sm:text-base leading-relaxed font-light">
                            Dreamlike locations, beautiful concepts and unforgettable chemistry. We create elegant
                            pre-wedding experiences that celebrate your journey through captivating portraits and cinematic
                            frames.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-300">
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Bespoke Shoot Concepts</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Romantic Couple Portraits</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Scenic Location Shoots</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Cinematic Love Stories</p>
                        </div>
                        <div class="pt-4">
                            <button onclick="toggleModal(true)"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1.5"></i> DISCOVER YOUR STORY
                            </button>
                        </div>
                    </div>
                    <div id="services-content-prewedding-media"
                        class="services-content-media-frame lg:col-span-6 relative rounded-2xl border border-brand-gold/30 shadow-2xl">
                        <img src="gallery/image_5.jpg.jpeg" alt="A Love Story of Your Own"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE 04: ENGAGEMENT & CELEBRATIONS BLOCK (CREAM CONTRAST) -->
        <section id="parties-galas"
            class="services-content-service-block py-14 sm:py-24 bg-[#F8F9FA] relative border-b border-neutral-300 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-parties-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-parties-media"
                        class="services-content-media-frame lg:col-span-6 order-2 lg:order-1 relative rounded-2xl border-2 border-brand-gold shadow-2xl">
                        <img src="gallery/image_3.jpg.jpeg" alt="Celebrations in Their Finest Form"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                    <div id="services-content-parties-info" class="lg:col-span-6 order-1 lg:order-2 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-goldDark text-xs uppercase tracking-widest font-bold">
                            <i class="fa-solid fa-champagne-glasses"></i>
                            <span>04 • ELEGANT AFFAIRS</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-neutral-900 font-bold leading-tight">
                            Celebrations in <span class="services-content-gold-dark-text">Their Finest Form</span>
                        </h2>
                        <p class="text-neutral-700 text-xs sm:text-base leading-relaxed">
                            From intimate engagements to magnificent receptions, every occasion deserves exceptional
                            attention. We preserve the beauty, emotions and grandeur of your celebrations through timeless
                            imagery.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-800 font-medium">
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Engagement Ceremonies</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Grand Reception Coverage</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Cocktail Celebrations</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Signature Event Highlights</p>
                        </div>
                        <div class="pt-4">
                            <button onclick="toggleModal(true)"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1.5"></i> EXPLORE CELEBRATIONS
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE 05: BIRTHDAYS & SPECIAL EVENTS BLOCK -->
        <section id="birthdays-events"
            class="services-content-service-block py-14 sm:py-24 bg-brand-dark relative border-b border-white/5 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-birthdays-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-birthdays-info" class="lg:col-span-6 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-gold text-xs uppercase tracking-widest font-semibold">
                            <i class="fa-solid fa-cake-candles"></i>
                            <span>05 • HIGH-ENERGY EVENTS</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold leading-tight">
                            Celebrations & <span class="services-content-gold-text">Elite Galas</span>
                        </h2>
                        <p class="text-neutral-300 text-xs sm:text-base leading-relaxed font-light">
                            From lavish birthday soirées to exclusive private gatherings, we capture the energy, elegance
                            and unforgettable moments that make every celebration extraordinary.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-300">
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Luxury Birthday Coverage</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Anniversary Celebrations</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Private Parties & Galas</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Cinematic Event Highlights</p>
                        </div>
                        <div class="pt-4">
                            <button onclick="toggleModal(true)"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1.5"></i> RESERVE YOUR EVENT CREW
                            </button>
                        </div>
                    </div>
                    <div id="services-content-birthdays-media"
                        class="services-content-media-frame lg:col-span-6 relative rounded-2xl border border-brand-gold/30 shadow-2xl">
                        <img src="gallery/image_7.jpg.jpeg" alt="Celebrations & Elite Galas"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE 06: MATERNITY & BABY SHOOTS BLOCK (CREAM CONTRAST) -->
        <section id="maternity-baby"
            class="services-content-service-block py-14 sm:py-24 bg-[#F8F9FA] relative border-b border-neutral-300 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-maternity-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-maternity-media"
                        class="services-content-media-frame lg:col-span-6 order-2 lg:order-1 relative rounded-2xl border-2 border-brand-gold shadow-2xl">
                        <img src="gallery/image_8.jpg.jpeg" alt="The Beauty of New Beginnings"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                    <div id="services-content-maternity-info" class="lg:col-span-6 order-1 lg:order-2 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-goldDark text-xs uppercase tracking-widest font-bold">
                            <i class="fa-solid fa-baby-carriage"></i>
                            <span>06 • PRECIOUS BEGINNINGS</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-neutral-900 font-bold leading-tight">
                            The Beauty of <span class="services-content-gold-dark-text">New Beginnings</span>
                        </h2>
                        <p class="text-neutral-700 text-xs sm:text-base leading-relaxed">
                            Celebrate the magic of motherhood and the innocence of new life. We create delicate, heartfelt
                            portraits that preserve your most precious family moments with timeless elegance.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-800 font-medium">
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Fine-Art Maternity Portraits</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Newborn Photography</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Elegant Family Portraits</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Timeless Keepsakes</p>
                        </div>
                        <div class="pt-4">
                            <button onclick="toggleModal(true)"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1.5"></i> BOOK YOUR SESSION
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE 07: PREMIUM WEDDING ALBUMS BLOCK -->
        <section id="heritage-albums"
            class="services-content-service-block py-14 sm:py-24 bg-brand-dark relative border-b border-white/5 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-albums-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-albums-info" class="lg:col-span-6 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-gold text-xs uppercase tracking-widest font-semibold">
                            <i class="fa-solid fa-book-open"></i>
                            <span>07 • TIMELESS HEIRLOOMS</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold leading-tight">
                            Memories <span class="services-content-gold-text">Crafted to Last</span>
                        </h2>
                        <p class="text-neutral-300 text-xs sm:text-base leading-relaxed font-light">
                            Every cherished moment deserves a beautiful place in your story. Discover exquisite wedding
                            albums, thoughtfully designed to preserve your memories with elegance and sophistication.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-300">
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Bespoke Album Designs</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Luxurious Photo Layouts</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Personalised Covers</p>
                            <p><i class="fa-solid fa-check text-brand-gold mr-1.5"></i> Premium Print Finishes</p>
                        </div>
                        <div class="pt-4">
                            <button onclick="toggleModal(true)"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1.5"></i> DISCOVER OUR ALBUMS
                            </button>
                        </div>
                    </div>
                    <div id="services-content-albums-media"
                        class="services-content-media-frame lg:col-span-6 relative rounded-2xl border border-brand-gold/30 shadow-2xl">
                        <img src="gallery/image_4.jpg.jpeg" alt="Memories Crafted to Last"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE 08: DRONE 4K AERIAL COVERAGE BLOCK (CREAM CONTRAST) -->
        <section id="drone-aerial"
            class="services-content-service-block py-14 sm:py-24 bg-[#F8F9FA] relative border-b border-neutral-300 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div id="services-content-drone-grid"
                    class="services-content-split-grid grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                    <div id="services-content-drone-media"
                        class="services-content-media-frame lg:col-span-6 order-2 lg:order-1 relative rounded-2xl border-2 border-brand-gold shadow-2xl">
                        <img src="gallery/image_6.jpg.jpeg" alt="Grandeur from a Higher View"
                            class="w-full h-72 sm:h-96 object-cover hover:scale-105 transition duration-700">
                    </div>
                    <div id="services-content-drone-info" class="lg:col-span-6 order-1 lg:order-2 space-y-4">
                        <div
                            class="inline-flex items-center space-x-2 text-brand-goldDark text-xs uppercase tracking-widest font-bold">
                            <i class="fa-solid fa-helicopter"></i>
                            <span>08 • SPECTACULAR PERSPECTIVES</span>
                        </div>
                        <h2 class="font-serif text-2xl sm:text-5xl text-neutral-900 font-bold leading-tight">
                            Grandeur from a <span class="services-content-gold-dark-text">Higher View</span>
                        </h2>
                        <p class="text-neutral-700 text-xs sm:text-base leading-relaxed">
                            Experience your celebration from an extraordinary perspective. From magnificent venues to
                            spectacular wedding entries, capture breathtaking aerial visuals that elevate your wedding
                            story.
                        </p>
                        <div class="services-content-features-grid pt-2 text-xs text-neutral-800 font-medium">
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> 4K Aerial Cinematography</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Grand Venue Perspectives</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Spectacular Wedding Entries</p>
                            <p><i class="fa-solid fa-check text-brand-goldDark mr-1.5"></i> Cinematic Drone Footage</p>
                        </div>
                        <div class="pt-4">
                            <a href="films.html"
                                class="services-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:scale-105 transition transform inline-flex items-center">
                                <i class="fa-solid fa-play mr-1.5"></i> EXPLORE AERIAL FILMS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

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
                    <a href="gallery.html"
                        class="border border-brand-gold/50 text-brand-goldLight hover:border-brand-gold hover:text-white font-semibold text-xs uppercase tracking-wider px-8 py-3.5 rounded-full transition">
                        EXPLORE OUR WORK
                    </a>
                </div>
            </div>
        </section>

    </div>
@endsection