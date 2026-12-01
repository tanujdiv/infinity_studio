@extends('layouts.app')

@section('title', 'Infinity Studios Lush | Luxury Wedding & Event Photography')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home-content.css') }}">
@endpush

@section('content')
    <div id="home-content">

        <!-- 1. Hero Slider Block -->
        <section id="home-content-hero-section"
            class="home-content-hero-block relative min-h-[500px] sm:min-h-[600px] lg:min-h-[720px] flex items-center justify-center overflow-hidden bg-black">

            <!-- Slide 1 -->
            <div class="home-content-slide home-content-slide-active absolute inset-0 z-0" id="slide-0">
                <img src="slider/image_1.png" alt="Timeless Royal Celebrations"
                    class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/40"></div>
                <div class="relative z-10 max-w-4xl mx-auto px-4 text-center pt-16 sm:pt-24 pb-36">
                    <span
                        class="inline-block text-brand-gold uppercase text-[10px] sm:text-xs md:text-sm tracking-[0.25em] font-semibold mb-2.5 border border-brand-gold/30 px-3 py-1 rounded-full bg-black/40 backdrop-blur-sm">
                        TIMELESS ROYAL CELEBRATIONS
                    </span>
                    <h1
                        class="font-serif text-3xl sm:text-6xl lg:text-7xl text-white font-bold tracking-tight mb-3 leading-tight">
                        Every Emotion, <span class="italic text-brand-goldLight">Beautifully</span> Preserved.
                    </h1>
                    <p class="text-neutral-300 max-w-2xl mx-auto text-xs sm:text-base leading-relaxed">
                        From heartfelt moments to grand celebrations, we capture the beauty of your wedding through timeless
                        photography.
                    </p>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="home-content-slide home-content-slide-inactive absolute inset-0 z-0" id="slide-1">
                <img src="slider/image_2.png" alt="The Art of Cinematic Storytelling"
                    class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/40"></div>
                <div class="relative z-10 max-w-4xl mx-auto px-4 text-center pt-16 sm:pt-24 pb-36">
                    <span
                        class="inline-block text-brand-gold uppercase text-[10px] sm:text-xs md:text-sm tracking-[0.25em] font-semibold mb-2.5 border border-brand-gold/30 px-3 py-1 rounded-full bg-black/40 backdrop-blur-sm">
                        THE ART OF CINEMATIC STORYTELLING
                    </span>
                    <h2
                        class="font-serif text-3xl sm:text-6xl lg:text-7xl text-white font-bold tracking-tight mb-3 leading-tight">
                        Your Story, Captured Like a <span class="italic text-brand-goldLight">Masterpiece.</span>
                    </h2>
                    <p class="text-neutral-300 max-w-2xl mx-auto text-xs sm:text-base leading-relaxed">
                        Relive every smile, every promise and every beautiful detail through cinematic wedding films crafted
                        with creativity and passion.
                    </p>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="home-content-slide home-content-slide-inactive absolute inset-0 z-0" id="slide-2">
                <img src="slider/image_3.png" alt="Celebrating Love & Togetherness"
                    class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/40"></div>
                <div class="relative z-10 max-w-4xl mx-auto px-4 text-center pt-16 sm:pt-24 pb-36">
                    <span
                        class="inline-block text-brand-gold uppercase text-[10px] sm:text-xs md:text-sm tracking-[0.25em] font-semibold mb-2.5 border border-brand-gold/30 px-3 py-1 rounded-full bg-black/40 backdrop-blur-sm">
                        CELEBRATING LOVE & TOGETHERNESS
                    </span>
                    <h2
                        class="font-serif text-3xl sm:text-6xl lg:text-7xl text-white font-bold tracking-tight mb-3 leading-tight">
                        Little Moments. <span class="italic text-brand-goldLight">Endless Memories.</span>
                    </h2>
                    <p class="text-neutral-300 max-w-2xl mx-auto text-xs sm:text-base leading-relaxed">
                        From pre-wedding tales to life's most cherished celebrations, we turn your special moments into
                        memories that last forever.
                    </p>
                </div>
            </div>

            <!-- Hero Action Buttons -->
            <div id="home-content-hero-actions"
                class="absolute bottom-12 sm:bottom-20 z-20 w-full flex justify-center items-center px-4">
                <div
                    class="flex flex-row items-center gap-2.5 sm:gap-4 w-full sm:w-auto justify-center max-w-md sm:max-w-none">
                    <button onclick="toggleModal(true)"
                        class="home-content-gold-btn text-black font-semibold text-[11px] sm:text-sm uppercase tracking-wider px-4 sm:px-8 py-3 sm:py-3.5 rounded-full shadow-xl shadow-brand-gold/25 hover:scale-105 transition transform flex items-center justify-center flex-1 sm:flex-initial sm:min-w-[190px]">
                        <i class="fa-solid fa-calendar-check mr-1.5 sm:mr-2"></i> BOOK DATE
                    </button>
                    <a id="heroDynamicBtn" href="services.html"
                        class="border border-brand-gold/60 bg-black/60 backdrop-blur-md hover:border-brand-gold text-brand-goldLight hover:text-white font-semibold text-[11px] sm:text-sm uppercase tracking-wider px-4 sm:px-8 py-3 sm:py-3.5 rounded-full transition transform hover:scale-105 flex items-center justify-center flex-1 sm:flex-initial sm:min-w-[200px]">
                        <i id="heroDynamicIcon" class="fa-solid fa-gem mr-1.5 sm:mr-2 text-brand-gold"></i>
                        <span id="heroDynamicText">VIEW PACKAGE</span>
                    </a>
                </div>
            </div>

            <!-- Slider Arrow Navigation Controls -->
            <button onclick="prevSlide()"
                class="absolute left-2 sm:left-8 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-11 sm:h-11 rounded-full border border-white/20 bg-black/50 text-white hover:text-brand-gold hover:border-brand-gold transition flex items-center justify-center">
                <i class="fa-solid fa-chevron-left text-xs sm:text-sm"></i>
            </button>
            <button onclick="nextSlide()"
                class="absolute right-2 sm:right-8 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-11 sm:h-11 rounded-full border border-white/20 bg-black/50 text-white hover:text-brand-gold hover:border-brand-gold transition flex items-center justify-center">
                <i class="fa-solid fa-chevron-right text-xs sm:text-sm"></i>
            </button>

            <!-- Slider Indicators -->
            <div id="home-content-hero-dots" class="absolute bottom-4 sm:bottom-6 z-20 flex space-x-2">
                <button onclick="goToSlide(0)" class="w-6 sm:w-8 h-1 rounded-full bg-brand-gold transition-all duration-300"
                    id="dot-0"></button>
                <button onclick="goToSlide(1)" class="w-2 sm:w-2.5 h-1 rounded-full bg-white/40 transition-all duration-300"
                    id="dot-1"></button>
                <button onclick="goToSlide(2)" class="w-2 sm:w-2.5 h-1 rounded-full bg-white/40 transition-all duration-300"
                    id="dot-2"></button>
            </div>
        </section>

        <!-- 2. Expertise Services Block -->
        <section id="home-content-expertise-section"
            class="home-content-expertise-block py-12 sm:py-24 bg-[#F8F9FA] relative border-b border-neutral-300">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-16">
                    <span
                        class="text-brand-goldDark text-[10px] sm:text-xs uppercase tracking-[0.25em] font-bold block">THE
                        ART
                        OF CELEBRATION</span>
                    <h2 class="font-serif text-2xl sm:text-5xl text-neutral-900 font-bold mt-1 sm:mt-2">OUR EXPERTISE</h2>
                    <p class="text-neutral-600 text-xs sm:text-sm mt-2 font-medium tracking-wide">
                        The Art of Capturing Every Occasion.
                    </p>
                    <div class="w-12 sm:w-16 h-1 bg-brand-gold mx-auto mt-3 sm:mt-4 rounded-full"></div>
                </div>

                <!-- 8 Service Cards Grid -->
                <div id="home-content-expertise-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-5 lg:gap-6">

                    <!-- Service Card 01 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-film"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">01</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Grand Wedding Cinematography</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Cinematic storytelling, breathtaking visuals & timeless wedding films.
                        </p>
                    </div>

                    <!-- Service Card 02 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-camera-retro"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">02</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Candid Photography</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Authentic emotions, spontaneous moments & beautiful memories captured naturally.
                        </p>
                    </div>

                    <!-- Service Card 03 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-heart"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">03</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Pre-Wedding Stories</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Creative concepts, romantic portraits & cinematic love story experiences.
                        </p>
                    </div>

                    <!-- Service Card 04 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-champagne-glasses"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">04</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Engagement & Celebrations</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Elegant coverage of ring ceremonies, receptions, cocktail nights & special celebrations.
                        </p>
                    </div>

                    <!-- Service Card 05 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-cake-candles"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">05</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Birthdays & Special Events</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Vibrant photography, cinematic films & unforgettable celebration moments.
                        </p>
                    </div>

                    <!-- Service Card 06 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-baby-carriage"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">06</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Maternity & Baby Shoots</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Beautiful portraits, precious beginnings & heartwarming family memories.
                        </p>
                    </div>

                    <!-- Service Card 07 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">07</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Premium Wedding Albums</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Exquisitely designed luxury albums preserving your most cherished memories.
                        </p>
                    </div>

                    <!-- Service Card 08 -->
                    <div
                        class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                        <div class="flex items-center justify-between mb-3 sm:mb-5">
                            <div
                                class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                <i class="fa-solid fa-helicopter"></i>
                            </div>
                            <span class="font-serif text-brand-gold/40 text-base sm:text-xl font-bold">08</span>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Drone 4K Aerial Coverage</h3>
                        <p
                            class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                            Spectacular 4K aerial perspectives, breathtaking venue views & cinematic wedding entries.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 3. Portfolio Showcase Block -->
        <section id="home-content-portfolio-section"
            class="home-content-portfolio-block py-12 sm:py-24 bg-brand-dark relative border-b border-white/5">
            <div class="max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-16">
                    <span class="text-brand-gold text-[10px] sm:text-xs uppercase tracking-[0.25em] font-semibold">VISUAL
                        ANTHOLOGY</span>
                    <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold mt-1 sm:mt-2">Moments Eternalized
                    </h2>
                    <div class="w-12 sm:w-16 h-0.5 bg-brand-gold mx-auto mt-2 sm:mt-4"></div>
                </div>

                <!-- Responsive Columns Grid -->
                <div id="home-content-masonry-container" class="home-content-masonry-grid">

                    <!-- Photo 1 -->
                    <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                        onclick="openPhotoModal('gallery/image_1.jpg.jpeg', 'Royal Heritage Series', 'Bridal Elegance')">
                        <img src="gallery/image_1.jpg.jpeg" alt="Royal Heritage Series"
                            class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-5">
                            <div class="flex justify-end">
                                <span
                                    class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs sm:text-sm transform -translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </span>
                            </div>
                            <div
                                class="transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">Bridal
                                    Elegance</span>
                                <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">Royal Heritage
                                    Series</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 2 -->
                    <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                        onclick="openPhotoModal('gallery/image_2.jpg.jpeg', 'Palace Lake Ceremony', 'Sacred Vows')">
                        <img src="gallery/image_2.jpg.jpeg" alt="Palace Lake Ceremony"
                            class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-5">
                            <div class="flex justify-end">
                                <span
                                    class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs sm:text-sm transform -translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </span>
                            </div>
                            <div
                                class="transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">Sacred
                                    Vows</span>
                                <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">Palace Lake
                                    Ceremony</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 3 -->
                    <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                        onclick="openPhotoModal('gallery/image_3.jpg.jpeg', 'Sangeet Beats & Celebrations', 'High Energy')">
                        <img src="gallery/image_3.jpg.jpeg" alt="Sangeet Beats & Celebrations"
                            class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-5">
                            <div class="flex justify-end">
                                <span
                                    class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs sm:text-sm transform -translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </span>
                            </div>
                            <div
                                class="transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">High
                                    Energy</span>
                                <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">Sangeet Beats &
                                    Celebrations</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 4 -->
                    <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                        onclick="openPhotoModal('gallery/image_4.jpg.jpeg', 'Solitaire Intimates', 'Fine Jewelry')">
                        <img src="gallery/image_4.jpg.jpeg" alt="Solitaire Intimates"
                            class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-5">
                            <div class="flex justify-end">
                                <span
                                    class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs sm:text-sm transform -translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </span>
                            </div>
                            <div
                                class="transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">Fine
                                    Jewelry</span>
                                <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">Solitaire
                                    Intimates</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 5 -->
                    <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                        onclick="openPhotoModal('gallery/image_5.jpg.jpeg', 'Sunset Pre-Wedding Bliss', 'Candid Moments')">
                        <img src="gallery/image_5.jpg.jpeg" alt="Sunset Pre-Wedding Bliss"
                            class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-5">
                            <div class="flex justify-end">
                                <span
                                    class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs sm:text-sm transform -translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </span>
                            </div>
                            <div
                                class="transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">Candid
                                    Moments</span>
                                <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">Sunset
                                    Pre-Wedding Bliss</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 6 -->
                    <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                        onclick="openPhotoModal('gallery/image_6.jpg.jpeg', 'The Grand Mandap Setup', 'Opulent Decor')">
                        <img src="gallery/image_6.jpg.jpeg" alt="The Grand Mandap Setup"
                            class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-5">
                            <div class="flex justify-end">
                                <span
                                    class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs sm:text-sm transform -translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </span>
                            </div>
                            <div
                                class="transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">Opulent
                                    Decor</span>
                                <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">The Grand
                                    Mandap Setup</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Photo 7 -->
                    <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                        onclick="openPhotoModal('gallery/image_7.jpg.jpeg', 'Illuminated Festivities', 'Festive Night')">
                        <img src="gallery/image_7.jpg.jpeg" alt="Illuminated Festivities"
                            class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-5">
                            <div class="flex justify-end">
                                <span
                                    class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs sm:text-sm transform -translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </span>
                            </div>
                            <div
                                class="transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">Festive
                                    Night</span>
                                <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">Illuminated
                                    Festivities</h4>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- View Full Gallery Link Pre-wired -->
                <div class="text-center mt-6 sm:mt-12">
                    <a href="gallery.html"
                        class="inline-flex items-center space-x-2 border border-brand-gold text-brand-gold hover:bg-brand-gold hover:text-black font-semibold text-[11px] sm:text-xs uppercase tracking-widest px-6 sm:px-8 py-2.5 sm:py-3.5 rounded-full transition duration-300">
                        <span>Explore Full Gallery</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>

            </div>
        </section>

        <!-- 4. Privilege & Referral Block -->
        <section id="home-content-privilege-section"
            class="home-content-privilege-block py-10 sm:py-20 bg-white relative overflow-hidden border-y border-neutral-300">
            <div class="max-w-6xl mx-auto px-3 sm:px-6 lg:px-8 relative z-10">
                <div
                    class="relative bg-brand-cardDeep border-2 border-brand-gold rounded-2xl sm:rounded-3xl p-5 sm:p-14 shadow-2xl overflow-hidden">

                    <!-- Floating Offer Badge -->
                    <div class="absolute -top-2 -right-2 sm:top-6 sm:right-8">
                        <div
                            class="home-content-offer-badge relative flex items-center justify-center w-16 h-16 sm:w-28 sm:h-28 rounded-full home-content-gold-btn text-black shadow-lg shadow-brand-gold/40">
                            <div class="text-center">
                                <span class="block text-base sm:text-3xl font-extrabold leading-none">20%</span>
                                <span class="block text-[8px] sm:text-xs font-black uppercase tracking-wider">OFF</span>
                            </div>
                        </div>
                    </div>

                    <div class="max-w-2xl pr-14 sm:pr-0">
                        <div
                            class="inline-flex items-center space-x-1.5 bg-brand-gold/15 border border-brand-gold/40 px-2.5 py-1 rounded-full mb-2 sm:mb-4">
                            <i class="fa-solid fa-tags text-brand-gold text-[10px]"></i>
                            <span
                                class="text-[9px] sm:text-xs uppercase tracking-wider text-brand-goldLight font-bold">Exclusive
                                Booking & Referral Privileges</span>
                        </div>

                        <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold leading-tight">
                            Book Your Celebration. <span class="home-content-gold-text">Unlock More Rewards.</span>
                        </h2>
                        <p class="text-brand-goldLight font-bold text-xs sm:text-lg mt-1 sm:mt-2">
                            Enjoy Flat 20% OFF on Advance Bookings + Earn 5% Referral Rewards!
                        </p>

                        <p class="text-[#EAE5DE] text-xs sm:text-base mt-2 sm:mt-4 leading-relaxed font-light">
                            Reserve your special date with <strong class="text-white font-semibold">INFINITY STUDIOS
                                LUSH</strong> and enjoy an exclusive <strong class="text-white font-semibold">20% advance
                                booking discount</strong>. Refer friends and family, and earn an additional <strong
                                class="text-brand-goldLight font-semibold underline decoration-brand-gold">5% reward on the
                                total booking deal value</strong> when your referral converts into a confirmed booking.
                        </p>
                        <p class="text-brand-goldLight/90 text-xs sm:text-sm mt-2 font-medium italic">
                            Your Referral. Their Celebration. Your Reward!
                        </p>

                        <div class="mt-4 sm:mt-8 flex flex-row flex-wrap gap-2.5 sm:gap-4 items-center">
                            <button onclick="toggleModal(true)"
                                class="home-content-gold-btn text-black font-bold text-[10px] sm:text-sm uppercase tracking-wider px-5 sm:px-8 py-2.5 sm:py-3.5 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1"></i> Book Your Date
                            </button>
                            <a href="https://wa.me/919315689103?text=Hello%20Infinity%20Studios%20Lush,%20I%20would%20like%20to%20refer%20a%20friend%20and%20earn%20the%205%25%20referral%20reward!"
                                target="_blank"
                                class="border border-brand-gold/50 text-[#FAF7F2] font-semibold text-[10px] sm:text-sm uppercase tracking-wider px-4 sm:px-6 py-2.5 sm:py-3.5 rounded-full hover:border-brand-gold hover:text-brand-goldLight transition">
                                <i class="fa-solid fa-gift mr-1"></i> Refer & Earn
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 5. Featured Films Block -->
        <section id="home-content-films-section"
            class="home-content-films-block py-12 sm:py-24 bg-brand-cardDark relative border-b border-white/5">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-16">
                    <span
                        class="text-brand-gold text-[10px] sm:text-xs uppercase tracking-[0.25em] font-semibold">Cinematography</span>
                    <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold mt-1 sm:mt-2">Featured Films</h2>
                    <div class="w-12 sm:w-16 h-0.5 bg-brand-gold mx-auto mt-2 sm:mt-4"></div>
                </div>

                <div id="home-content-films-grid" class="grid grid-cols-2 gap-2.5 sm:gap-8">

                    <!-- Video 1 -->
                    <div class="home-content-film-card group relative rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-black cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('LXb3EKWsInQ')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=800&auto=format&fit=crop&q=80"
                                alt="Udaipur Film" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <div
                                    class="w-9 h-9 sm:w-16 sm:h-16 rounded-full home-content-gold-btn text-black flex items-center justify-center shadow-lg">
                                    <i class="fa-solid fa-play text-xs sm:text-xl ml-0.5 sm:ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-2.5 sm:p-6">
                            <h4
                                class="font-serif text-xs sm:text-2xl text-white font-bold leading-tight line-clamp-1 group-hover:text-brand-goldLight">
                                Rohan & Ananya</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs sm:text-sm mt-2">A 3-day royal palace
                                celebration packed with vibrant rituals.</p>
                        </div>
                    </div>

                    <!-- Video 2 -->
                    <div class="home-content-film-card group relative rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-black cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('ysz5S6PUM-U')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&auto=format&fit=crop&q=80"
                                alt="Pre-Wedding Film" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <div
                                    class="w-9 h-9 sm:w-16 sm:h-16 rounded-full home-content-gold-btn text-black flex items-center justify-center shadow-lg">
                                    <i class="fa-solid fa-play text-xs sm:text-xl ml-0.5 sm:ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-2.5 sm:p-6">
                            <h4
                                class="font-serif text-xs sm:text-2xl text-white font-bold leading-tight line-clamp-1 group-hover:text-brand-goldLight">
                                Sameer & Meera</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs sm:text-sm mt-2">Cinematic romance shot
                                against sunset desert dunes.</p>
                        </div>
                    </div>

                    <!-- Video 3 -->
                    <div class="home-content-film-card group relative rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-black cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('jNQXAC9IVRw')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800&auto=format&fit=crop&q=80"
                                alt="Sangeet Film" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <div
                                    class="w-9 h-9 sm:w-16 sm:h-16 rounded-full home-content-gold-btn text-black flex items-center justify-center shadow-lg">
                                    <i class="fa-solid fa-play text-xs sm:text-xl ml-0.5 sm:ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-2.5 sm:p-6">
                            <h4
                                class="font-serif text-xs sm:text-2xl text-white font-bold leading-tight line-clamp-1 group-hover:text-brand-goldLight">
                                Sangeet Gala</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs sm:text-sm mt-2">High voltage dance
                                performances and champagne toasts.</p>
                        </div>
                    </div>

                    <!-- Video 4 -->
                    <div class="home-content-film-card group relative rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-black cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('LXb3EKWsInQ')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=800&auto=format&fit=crop&q=80"
                                alt="Ring Story" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <div
                                    class="w-9 h-9 sm:w-16 sm:h-16 rounded-full home-content-gold-btn text-black flex items-center justify-center shadow-lg">
                                    <i class="fa-solid fa-play text-xs sm:text-xl ml-0.5 sm:ml-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-2.5 sm:p-6">
                            <h4
                                class="font-serif text-xs sm:text-2xl text-white font-bold leading-tight line-clamp-1 group-hover:text-brand-goldLight">
                                Forever Begins</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs sm:text-sm mt-2">Emotional ring exchanges and
                                vows with gentle acoustic score.</p>
                        </div>
                    </div>

                </div>

                <!-- Full Films Link Pre-wired -->
                <div class="text-center mt-6 sm:mt-12">
                    <a href="films.html"
                        class="inline-flex items-center space-x-2 border border-brand-gold text-brand-gold hover:bg-brand-gold hover:text-black font-semibold text-[11px] sm:text-xs uppercase tracking-widest px-6 sm:px-8 py-2.5 sm:py-3.5 rounded-full transition duration-300">
                        <span>Watch More Films</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>

            </div>
        </section>

        <!-- 6. Client Reviews Block -->
        <section id="home-content-reviews-section" class="home-content-reviews-block py-12 sm:py-24 bg-brand-dark relative">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-14">
                    <span class="text-brand-gold text-[10px] sm:text-xs uppercase tracking-[0.25em] font-semibold">KIND
                        WORDS</span>
                    <h2 class="font-serif text-2xl sm:text-4xl text-white font-bold mt-1 sm:mt-2">CLIENT OVERVIEW</h2>
                    <div class="w-12 sm:w-16 h-0.5 bg-brand-gold mx-auto mt-2 sm:mt-4"></div>
                    <p class="text-neutral-500 text-[10px] sm:text-xs mt-2"><i
                            class="fa-solid fa-arrows-left-right mr-1 text-brand-gold"></i> Swipe or scroll horizontally to
                        read all 7 client stories</p>
                </div>

                <!-- Horizontal Scroll Container Wrapper -->
                <div id="home-content-reviews-wrapper" class="relative group">
                    <!-- Desktop Left/Right Scroll Arrows -->
                    <button onclick="scrollReviews(-1)" aria-label="Previous Reviews"
                        class="hidden sm:flex absolute -left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full border border-brand-gold/40 bg-black/90 text-brand-gold hover:bg-brand-gold hover:text-black transition items-center justify-center shadow-lg">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button onclick="scrollReviews(1)" aria-label="Next Reviews"
                        class="hidden sm:flex absolute -right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full border border-brand-gold/40 bg-black/90 text-brand-gold hover:bg-brand-gold hover:text-black transition items-center justify-center shadow-lg">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>

                    <!-- Horizontal Scroll Track (Mobile & Desktop) -->
                    <div id="reviewsTrack"
                        class="home-content-reviews-track flex gap-3 sm:gap-6 overflow-x-auto snap-x snap-mandatory pb-4 scroll-smooth">

                        <!-- Review 1: Rahul Thakur -->
                        <div
                            class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                            <div>
                                <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                    "We had a wonderful experience with INFINITY STUDIOS LUSH. The team captured our wedding
                                    so beautifully. Every picture feels special, and the moments were covered perfectly.
                                    Really happy with their work!"
                                </p>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                    R</div>
                                <div>
                                    <h4 class="text-white text-xs sm:text-sm font-semibold">Rahul Thakur</h4>
                                    <span class="text-[10px] sm:text-xs text-neutral-500">Wedding Photography</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review 2: Priya Sharma -->
                        <div
                            class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                            <div>
                                <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                    "Absolutely loved our pre-wedding pictures! The locations, poses and overall creativity
                                    were amazing. The team made us feel very comfortable throughout the shoot. Highly
                                    recommended."
                                </p>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                    P</div>
                                <div>
                                    <h4 class="text-white text-xs sm:text-sm font-semibold">Priya Sharma</h4>
                                    <span class="text-[10px] sm:text-xs text-neutral-500">Pre-Wedding Shoot</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review 3: Ankit Kale -->
                        <div
                            class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                            <div>
                                <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                    "The wedding film turned out better than we expected. The editing, music and
                                    storytelling were on point. They also delivered everything on time, which made the
                                    experience even better."
                                </p>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                    A</div>
                                <div>
                                    <h4 class="text-white text-xs sm:text-sm font-semibold">Ankit Kale</h4>
                                    <span class="text-[10px] sm:text-xs text-neutral-500">Wedding Cinematography</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review 4: Neha Arora -->
                        <div
                            class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                            <div>
                                <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                    "Booked them for our engagement and had a great experience. The pictures came out
                                    beautiful, especially the candid moments. Very cooperative team and smooth
                                    coordination."
                                </p>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                    N</div>
                                <div>
                                    <h4 class="text-white text-xs sm:text-sm font-semibold">Neha Arora</h4>
                                    <span class="text-[10px] sm:text-xs text-neutral-500">Engagement Ceremony</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review 5: Yogesh Pandey -->
                        <div
                            class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                            <div>
                                <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                    "Got photography and video coverage for my daughter's birthday. They captured so many
                                    lovely moments without disturbing the celebration. Overall, very satisfying work."
                                </p>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                    Y</div>
                                <div>
                                    <h4 class="text-white text-xs sm:text-sm font-semibold">Yogesh Pandey</h4>
                                    <span class="text-[10px] sm:text-xs text-neutral-500">Birthday Celebration</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review 6: Ritu Agarwal -->
                        <div
                            class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                            <div>
                                <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                    "A beautiful experience from start to finish. The photographer was patient and helped us
                                    feel comfortable. The pictures came out elegant and natural. Loved the final results!"
                                </p>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                    R</div>
                                <div>
                                    <h4 class="text-white text-xs sm:text-sm font-semibold">Ritu Agarwal</h4>
                                    <span class="text-[10px] sm:text-xs text-neutral-500">Candid Portraits</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review 7: Mohit Jha -->
                        <div
                            class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                            <div>
                                <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                </div>
                                <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                    "The aerial shots added a completely different feel to our wedding video. The venue and
                                    celebrations looked spectacular from above. Great addition to the overall coverage!"
                                </p>
                            </div>
                            <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                    M</div>
                                <div>
                                    <h4 class="text-white text-xs sm:text-sm font-semibold">Mohit Jha</h4>
                                    <span class="text-[10px] sm:text-xs text-neutral-500">4K Drone & Wedding Film</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script>
        let currentSlide = 0;
        const totalSlides = 3;
        let slideInterval;

        const slideButtonData = [
            { text: "VIEW PACKAGE", href: "services.html", icon: "fa-gem" },
            { text: "EXPLORE GALLERY", href: "gallery.html", icon: "fa-images" },
            { text: "STORIES IN MOTION", href: "films.html", icon: "fa-play" },
        ];

        function showSlide(index) {
            for (let i = 0; i < totalSlides; i++) {
                const slide = document.getElementById(`slide-${i}`);
                const dot = document.getElementById(`dot-${i}`);
                if (i === index) {
                    slide.classList.remove('home-content-slide-inactive');
                    slide.classList.add('home-content-slide-active');
                    dot.classList.remove('bg-white/40', 'w-2', 'sm:w-2.5');
                    dot.classList.add('bg-brand-gold', 'w-6', 'sm:w-8');
                } else {
                    slide.classList.remove('home-content-slide-active');
                    slide.classList.add('home-content-slide-inactive');
                    dot.classList.remove('bg-brand-gold', 'w-6', 'sm:w-8');
                    dot.classList.add('bg-white/40', 'w-2', 'sm:w-2.5');
                }
            }

            const dynamicBtn = document.getElementById('heroDynamicBtn');
            const dynamicText = document.getElementById('heroDynamicText');
            const dynamicIcon = document.getElementById('heroDynamicIcon');

            if (dynamicBtn && dynamicText && dynamicIcon) {
                dynamicBtn.href = slideButtonData[index].href;
                dynamicText.textContent = slideButtonData[index].text;
                dynamicIcon.className = `fa-solid ${slideButtonData[index].icon} mr-1.5 sm:mr-2 text-brand-gold`;
            }

            currentSlide = index;
        }

        function nextSlide() {
            let next = (currentSlide + 1) % totalSlides;
            showSlide(next);
            resetSlideTimer();
        }

        function prevSlide() {
            let prev = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(prev);
            resetSlideTimer();
        }

        function goToSlide(index) {
            showSlide(index);
            resetSlideTimer();
        }

        function resetSlideTimer() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5500);
        }

        slideInterval = setInterval(nextSlide, 5500);

        // Horizontal Review Track Scroll Controls
        function scrollReviews(direction) {
            const track = document.getElementById('reviewsTrack');
            if (track) {
                const scrollAmount = 400 * direction;
                track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }
    </script>
@endpush