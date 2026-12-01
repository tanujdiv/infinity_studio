@extends('layouts.app')

@section('title', 'Cinematic Films | Infinity Studios Lush')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/films.css') }}">
@endpush

@section('content')
    <div id="films-content">

        <!-- Page Header Banner Block -->
        <section id="films-content-banner-section"
            class="films-content-banner-block relative py-14 sm:py-20 bg-gradient-to-b from-black via-[#141009] to-brand-dark border-b border-brand-gold/20 text-center">
            <div id="films-content-banner-inner" class="max-w-4xl mx-auto px-4">
                <span
                    class="inline-block text-brand-gold uppercase text-[10px] sm:text-xs tracking-[0.3em] font-semibold mb-2 border border-brand-gold/30 px-3.5 py-1 rounded-full bg-black/50">
                    THE ART OF CINEMATIC STORYTELLING
                </span>
                <h1 class="font-serif text-3xl sm:text-6xl text-white font-bold tracking-tight mt-2">
                    Stories in <span class="films-content-gold-text">Motion</span>
                </h1>
                <div class="w-16 h-1 bg-brand-gold mx-auto mt-4 rounded-full"></div>
                <p class="text-neutral-400 text-xs sm:text-base mt-4 max-w-2xl mx-auto leading-relaxed">
                    Relive every smile, every promise and every beautiful detail through cinematic wedding films crafted with creativity and passion.
                </p>
            </div>
        </section>

        <!-- 1. FEATURED CINEMATIC PREMIERE BLOCK (CREAM BACKGROUND) -->
        <section id="films-content-premiere-section"
            class="films-content-premiere-block py-12 sm:py-20 bg-[#F8F9FA] relative border-b border-neutral-300">
            <div class="max-w-6xl mx-auto px-4 sm:px-8">
                <div class="text-center mb-6">
                    <span
                        class="text-brand-goldDark text-[10px] sm:text-xs uppercase tracking-[0.25em] font-bold block">CINEMATIC GRANDEUR</span>
                    <h2 class="font-serif text-2xl sm:text-4xl text-neutral-900 font-bold mt-1">The Art of Timeless Weddings</h2>
                    <div class="w-12 h-1 bg-brand-gold mx-auto mt-2 rounded-full"></div>
                </div>

                <div id="films-content-premiere-card"
                    class="films-content-premiere-card relative rounded-2xl sm:rounded-3xl overflow-hidden border-2 border-brand-gold bg-black cursor-pointer shadow-2xl group"
                    onclick="openVideoModal('LXb3EKWsInQ')">
                    <div class="relative aspect-[16/9] sm:aspect-[21/9] overflow-hidden">
                        <img src="gallery/image_1.jpg.jpeg" alt="Udaipur Royal Wedding Premiere"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent flex items-center justify-center">
                            <div
                                class="w-14 h-14 sm:w-20 sm:h-20 rounded-full films-content-gold-btn text-black flex items-center justify-center shadow-2xl group-hover:scale-110 transition transform">
                                <i class="fa-solid fa-play text-lg sm:text-2xl ml-1"></i>
                            </div>
                        </div>
                        <span
                            class="absolute top-3 right-3 sm:top-5 sm:right-5 bg-black/80 backdrop-blur-md text-brand-gold text-[10px] sm:text-xs px-3 sm:px-4 py-1 sm:py-1.5 rounded-full border border-brand-gold/40 font-semibold tracking-wider uppercase">
                            Signature Wedding Film
                        </span>
                    </div>
                    <div
                        class="p-5 sm:p-8 bg-brand-cardDeep flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <span
                                class="text-[10px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold">Destination
                                Wedding Film</span>
                            <h3
                                class="font-serif text-xl sm:text-3xl text-white font-bold mt-1 group-hover:text-brand-goldLight transition">
                                Rohan & Ananya — The Royal Symphony, Udaipur</h3>
                            <p class="text-neutral-400 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
                                Grand celebrations, royal traditions and heartfelt emotions. We transform your wedding into an exquisite cinematic experience, preserving every beautiful detail through timeless storytelling.
                            </p>
                        </div>
                        <button
                            class="films-content-gold-btn text-black font-semibold text-xs uppercase tracking-wider px-6 py-2.5 rounded-full shadow transition hover:scale-105 whitespace-nowrap">
                            <i class="fa-solid fa-play mr-1.5 text-xs"></i> Play Premiere
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. 6 CURATED CINEMATIC FILMS BLOCK (Films 2 to 7) -->
        <section id="films-content-showcase-section"
            class="films-content-showcase-block py-12 sm:py-20 bg-brand-cardDark relative border-b border-white/5">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16">
                    <span
                        class="text-brand-gold text-[10px] sm:text-xs uppercase tracking-[0.25em] font-semibold">Documentary
                        Showcase</span>
                    <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold mt-1 sm:mt-2">Selected Wedding
                        Highlights</h2>
                    <div class="w-12 sm:w-16 h-0.5 bg-brand-gold mx-auto mt-2 sm:mt-4"></div>
                </div>

                <!-- 2-Column on Mobile, 3-Column on Desktop Grid -->
                <div id="films-content-showcase-grid"
                    class="films-content-films-grid grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 lg:gap-8">

                    <!-- Film 2 -->
                    <div class="films-content-film-card group rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-brand-cardDeep cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('ysz5S6PUM-U')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="gallery/image_5.jpg.jpeg" alt="Pre-Wedding Teaser"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div
                                class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition flex items-center justify-center">
                                <div
                                    class="w-10 h-10 sm:w-14 sm:h-14 rounded-full films-content-gold-btn text-black flex items-center justify-center shadow-lg group-hover:scale-110 transition transform">
                                    <i class="fa-solid fa-play text-sm sm:text-lg ml-0.5"></i>
                                </div>
                            </div>
                            <span
                                class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-black/80 text-brand-gold text-[9px] sm:text-xs px-2 sm:px-3 py-0.5 sm:py-1 rounded-full border border-brand-gold/30">
                                Pre-Wedding
                            </span>
                        </div>
                        <div class="p-3 sm:p-5">
                            <span
                                class="text-[9px] sm:text-[10px] uppercase tracking-wider text-brand-gold font-semibold block">Romantic
                                Escapades</span>
                            <h4
                                class="font-serif text-xs sm:text-lg text-white font-bold leading-tight mt-1 group-hover:text-brand-goldLight transition line-clamp-1">
                                Sameer & Meera — Dunes of Jaisalmer</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs mt-2 leading-relaxed">
                                Dreamlike locations, beautiful concepts and unforgettable chemistry celebrating your love story.
                            </p>
                        </div>
                    </div>

                    <!-- Film 3 -->
                    <div class="films-content-film-card group rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-brand-cardDeep cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('jNQXAC9IVRw')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="gallery/image_3.jpg.jpeg" alt="Sangeet Party Film"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div
                                class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition flex items-center justify-center">
                                <div
                                    class="w-10 h-10 sm:w-14 sm:h-14 rounded-full films-content-gold-btn text-black flex items-center justify-center shadow-lg group-hover:scale-110 transition transform">
                                    <i class="fa-solid fa-play text-sm sm:text-lg ml-0.5"></i>
                                </div>
                            </div>
                            <span
                                class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-black/80 text-brand-gold text-[9px] sm:text-xs px-2 sm:px-3 py-0.5 sm:py-1 rounded-full border border-brand-gold/30">
                                Cocktail Gala
                            </span>
                        </div>
                        <div class="p-3 sm:p-5">
                            <span
                                class="text-[9px] sm:text-[10px] uppercase tracking-wider text-brand-gold font-semibold block">Elegant
                                Affairs</span>
                            <h4
                                class="font-serif text-xs sm:text-lg text-white font-bold leading-tight mt-1 group-hover:text-brand-goldLight transition line-clamp-1">
                                The Sangeet Extravaganza Delhi</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs mt-2 leading-relaxed">
                                High-energy dance performances, cocktail celebrations, and signature event highlights.
                            </p>
                        </div>
                    </div>

                    <!-- Film 4 -->
                    <div class="films-content-film-card group rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-brand-cardDeep cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('LXb3EKWsInQ')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="gallery/image_2.jpg.jpeg" alt="Sacred Vows Ritual"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div
                                class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition flex items-center justify-center">
                                <div
                                    class="w-10 h-10 sm:w-14 sm:h-14 rounded-full films-content-gold-btn text-black flex items-center justify-center shadow-lg group-hover:scale-110 transition transform">
                                    <i class="fa-solid fa-play text-sm sm:text-lg ml-0.5"></i>
                                </div>
                            </div>
                            <span
                                class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-black/80 text-brand-gold text-[9px] sm:text-xs px-2 sm:px-3 py-0.5 sm:py-1 rounded-full border border-brand-gold/30">
                                Sacred Rituals
                            </span>
                        </div>
                        <div class="p-3 sm:p-5">
                            <span
                                class="text-[9px] sm:text-[10px] uppercase tracking-wider text-brand-gold font-semibold block">Wedding
                                Documentary</span>
                            <h4
                                class="font-serif text-xs sm:text-lg text-white font-bold leading-tight mt-1 group-hover:text-brand-goldLight transition line-clamp-1">
                                Aditya & Shreya — Sacred Vows</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs mt-2 leading-relaxed">
                                Gentle acoustic arrangements capturing spiritual phera rituals and tearful vidaai memories.
                            </p>
                        </div>
                    </div>

                    <!-- Film 5 -->
                    <div class="films-content-film-card group rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-brand-cardDeep cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('ysz5S6PUM-U')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="gallery/image_9.jpg.jpeg" alt="Mountain Pre-Wedding"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div
                                class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition flex items-center justify-center">
                                <div
                                    class="w-10 h-10 sm:w-14 sm:h-14 rounded-full films-content-gold-btn text-black flex items-center justify-center shadow-lg group-hover:scale-110 transition transform">
                                    <i class="fa-solid fa-play text-sm sm:text-lg ml-0.5"></i>
                                </div>
                            </div>
                            <span
                                class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-black/80 text-brand-gold text-[9px] sm:text-xs px-2 sm:px-3 py-0.5 sm:py-1 rounded-full border border-brand-gold/30">
                                Scenic Shoot
                            </span>
                        </div>
                        <div class="p-3 sm:p-5">
                            <span
                                class="text-[9px] sm:text-[10px] uppercase tracking-wider text-brand-gold font-semibold block">Destination
                                Teaser</span>
                            <h4
                                class="font-serif text-xs sm:text-lg text-white font-bold leading-tight mt-1 group-hover:text-brand-goldLight transition line-clamp-1">
                                Kabir & Tara — Above The Clouds, Mussoorie</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs mt-2 leading-relaxed">
                                Misty Himalayan ridge aesthetics, bespoke concepts, and warm cinematic golden hour highlights.
                            </p>
                        </div>
                    </div>

                    <!-- Film 6 -->
                    <div class="films-content-film-card group rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-brand-cardDeep cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('jNQXAC9IVRw')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="gallery/image_7.jpg.jpeg" alt="Festive Night Gala"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div
                                class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition flex items-center justify-center">
                                <div
                                    class="w-10 h-10 sm:w-14 sm:h-14 rounded-full films-content-gold-btn text-black flex items-center justify-center shadow-lg group-hover:scale-110 transition transform">
                                    <i class="fa-solid fa-play text-sm sm:text-lg ml-0.5"></i>
                                </div>
                            </div>
                            <span
                                class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-black/80 text-brand-gold text-[9px] sm:text-xs px-2 sm:px-3 py-0.5 sm:py-1 rounded-full border border-brand-gold/30">
                                4K Aerials
                            </span>
                        </div>
                        <div class="p-3 sm:p-5">
                            <span
                                class="text-[9px] sm:text-[10px] uppercase tracking-wider text-brand-gold font-semibold block">Spectacular
                                Perspectives</span>
                            <h4
                                class="font-serif text-xs sm:text-lg text-white font-bold leading-tight mt-1 group-hover:text-brand-goldLight transition line-clamp-1">
                                The Royal Baaraat & Aerial Symphony</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs mt-2 leading-relaxed">
                                4K aerial cinematography, grand venue perspectives, and spectacular wedding entries from above.
                            </p>
                        </div>
                    </div>

                    <!-- Film 7 -->
                    <div class="films-content-film-card group rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-brand-cardDeep cursor-pointer shadow-lg hover:border-brand-gold/60"
                        onclick="openVideoModal('LXb3EKWsInQ')">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="gallery/image_10.jpg.jpeg" alt="Private Milestone Celebration"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div
                                class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition flex items-center justify-center">
                                <div
                                    class="w-10 h-10 sm:w-14 sm:h-14 rounded-full films-content-gold-btn text-black flex items-center justify-center shadow-lg group-hover:scale-110 transition transform">
                                    <i class="fa-solid fa-play text-sm sm:text-lg ml-0.5"></i>
                                </div>
                            </div>
                            <span
                                class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-black/80 text-brand-gold text-[9px] sm:text-xs px-2 sm:px-3 py-0.5 sm:py-1 rounded-full border border-brand-gold/30">
                                Celebrations
                            </span>
                        </div>
                        <div class="p-3 sm:p-5">
                            <span
                                class="text-[9px] sm:text-[10px] uppercase tracking-wider text-brand-gold font-semibold block">High-Energy
                                Events</span>
                            <h4
                                class="font-serif text-xs sm:text-lg text-white font-bold leading-tight mt-1 group-hover:text-brand-goldLight transition line-clamp-1">
                                Milestone Anniversary & Private Gala</h4>
                            <p class="hidden sm:block text-neutral-400 text-xs mt-2 leading-relaxed">
                                Lavish birthday soirées and private gatherings captured with energy, elegance, and cinematic highlights.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- YouTube Channel Direct CTA -->
                <div id="films-content-youtube-cta" class="text-center mt-10 sm:mt-14">
                    <a href="https://youtube.com/@infinitystudioslush?si=92_OeJg-Ws8FyHEp" target="_blank"
                        class="inline-flex items-center space-x-2 border border-brand-gold text-brand-gold hover:bg-brand-gold hover:text-black font-semibold text-xs uppercase tracking-widest px-8 py-3.5 rounded-full transition duration-300">
                        <i class="fa-brands fa-youtube text-base"></i>
                        <span>Subscribe on YouTube</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 3. BEYOND EVERY EXPECTATION CTA BANNER BLOCK -->
        <section id="films-content-callout-section"
            class="films-content-callout-block py-10 sm:py-20 bg-white relative overflow-hidden border-y border-neutral-300">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div id="films-content-callout-card"
                    class="relative bg-brand-cardDeep border-2 border-brand-gold rounded-2xl sm:rounded-3xl p-5 sm:p-14 shadow-2xl overflow-hidden">
                    <div class="max-w-2xl">
                        <div
                            class="inline-flex items-center space-x-1.5 bg-brand-gold/15 border border-brand-gold/40 px-2.5 py-1 rounded-full mb-3">
                            <i class="fa-solid fa-video text-brand-gold text-xs"></i>
                            <span
                                class="text-[10px] sm:text-xs uppercase tracking-wider text-brand-goldLight font-bold">BEYOND EVERY EXPECTATION</span>
                        </div>

                        <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold leading-tight">
                            Is Your Big Day Ready <span class="films-content-gold-text">for the Spotlight?</span>
                        </h2>
                        <p class="text-neutral-300 text-xs sm:text-base mt-3 leading-relaxed font-light">
                            From breathtaking celebrations to the finest details, we capture the grandeur of your occasion with refined artistry and cinematic vision.
                        </p>

                        <div id="films-content-callout-actions" class="mt-6 flex flex-row flex-wrap gap-3 items-center">
                            <button onclick="toggleModal(true)"
                                class="films-content-gold-btn text-black font-bold text-xs sm:text-sm uppercase tracking-wider px-6 sm:px-8 py-3 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1.5"></i> DIRECT DATE LOCK
                            </button>
                            <a href="gallery.html"
                                class="border border-brand-gold/50 text-[#FAF7F2] font-semibold text-xs sm:text-sm uppercase tracking-wider px-5 sm:px-6 py-3 rounded-full hover:border-brand-gold transition">
                                EXPLORE OUR WORK
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection