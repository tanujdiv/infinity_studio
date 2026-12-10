@extends('layouts.app')

@section('title', 'Infinity Studios Lush | Luxury Wedding & Event Photography')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home-content.css') }}">
@endpush

@section('content')
    @php
        if (!isset($aboutPage)) {
            try {
                $aboutPage = \Illuminate\Support\Facades\Schema::hasTable('about_pages')
                    ? \App\Models\AboutPage::first()
                    : null;
            } catch (\Throwable $e) {
                $aboutPage = null;
            }
        }

        $whatsappDigits = preg_replace('/\D+/', '', $siteSettings?->whatsapp ?? '919315689103');
        $discountPercent = $siteSettings?->discount_percent ?? '20%';
        $referralPercent = $siteSettings?->referral_percent ?? '5%';
        $offerBadge = filled($aboutPage?->privilege_badge)
            ? $aboutPage->privilege_badge
            : ($siteSettings?->offer_badge_text ?? 'Exclusive Booking & Referral Privileges');
        $brandFull = trim(($siteSettings?->brand_name ?? 'INFINITY') . ' ' . ($siteSettings?->brand_subname ?? 'STUDIOS LUSH'));

        $privilegeHeadingPrefix = filled($aboutPage?->privilege_heading_prefix)
            ? $aboutPage->privilege_heading_prefix
            : 'Book Your Celebration.';
        $privilegeHeadingHighlight = filled($aboutPage?->privilege_heading_highlight)
            ? $aboutPage->privilege_heading_highlight
            : 'Unlock More Rewards.';
        $privilegeSubheadline = filled($aboutPage?->privilege_subheadline)
            ? $aboutPage->privilege_subheadline
            : "Enjoy Flat {$discountPercent} OFF on Advance Bookings + Earn {$referralPercent} Referral Rewards!";
        $privilegeDescription = filled($aboutPage?->privilege_description)
            ? $aboutPage->privilege_description
            : null;
        $privilegeTagline = filled($aboutPage?->privilege_tagline)
            ? $aboutPage->privilege_tagline
            : 'Your Referral. Their Celebration. Your Reward!';

        $firstSlide = $sliders->first();
        $initialCtaText = $firstSlide?->cta_text ?? 'VIEW PACKAGE';
        $initialCtaHref = ($firstSlide?->cta_route && Route::has($firstSlide->cta_route)) ? route($firstSlide->cta_route) : route('services');
        $initialCtaIcon = $firstSlide?->cta_icon ?? 'fa-gem';
    @endphp

    <div id="home-content">

        <!-- 1. Hero Slider Block -->
        <section id="home-content-hero-section"
            class="home-content-hero-block relative w-full flex items-center justify-center overflow-hidden bg-black">

            @forelse ($sliders as $index => $slide)
                @php
                    $slideImg = asset($slide->image_path);
                    $ctaUrl = ($slide->cta_route && Route::has($slide->cta_route)) ? route($slide->cta_route) : route('services');
                @endphp
                <div class="home-content-slide {{ $index === 0 ? 'home-content-slide-active' : 'home-content-slide-inactive' }} absolute inset-0 w-full h-full"
                    id="slide-{{ $index }}"
                    data-cta-text="{{ $slide->cta_text ?? 'VIEW PACKAGE' }}"
                    data-cta-href="{{ $ctaUrl }}"
                    data-cta-icon="{{ $slide->cta_icon ?? 'fa-gem' }}">
                    <img src="{{ $slideImg }}" alt="{{ $slide->heading_highlight ?? $slide->badge_text ?? 'Hero Slide' }}"
                        class="home-content-slide-img absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/65 to-black/35"></div>
                    <div class="home-content-hero-inner relative z-10 w-full h-full flex flex-col items-center justify-center max-w-4xl mx-auto px-4 text-center">
                        <div class="home-content-hero-text-group">
                            @if ($slide->badge_text)
                                <span
                                    class="home-content-hero-badge inline-block text-brand-gold uppercase text-[9px] sm:text-[11px] tracking-[0.25em] font-semibold border border-brand-gold/30 px-3.5 py-1 rounded-full bg-black/40 backdrop-blur-sm">
                                    {{ $slide->badge_text }}
                                </span>
                            @endif

                            @if ($index === 0)
                                <h1
                                    class="home-content-hero-title font-serif text-2xl sm:text-4xl lg:text-5xl text-white font-bold tracking-tight">
                                    {{ $slide->heading_prefix }}
                                    @if ($slide->heading_prefix && ($slide->heading_highlight || $slide->heading_suffix))
                                        <br>
                                    @endif
                                    @if ($slide->heading_highlight)
                                        <span class="italic text-brand-goldLight">{{ $slide->heading_highlight }}</span>
                                    @endif
                                    {{ $slide->heading_suffix }}
                                </h1>
                            @else
                                <h2
                                    class="home-content-hero-title font-serif text-2xl sm:text-4xl lg:text-5xl text-white font-bold tracking-tight">
                                    {{ $slide->heading_prefix }}
                                    @if ($slide->heading_prefix && ($slide->heading_highlight || $slide->heading_suffix))
                                        <br>
                                    @endif
                                    @if ($slide->heading_highlight)
                                        <span class="italic text-brand-goldLight">{{ $slide->heading_highlight }}</span>
                                    @endif
                                    {{ $slide->heading_suffix }}
                                </h2>
                            @endif

                            @if ($slide->description)
                                <p class="home-content-hero-desc text-neutral-300 mx-auto text-xs sm:text-sm lg:text-[15px] line-clamp-3">
                                    {{ $slide->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="home-content-slide home-content-slide-active absolute inset-0 w-full h-full" id="slide-0"
                    data-cta-text="VIEW PACKAGE" data-cta-href="{{ route('services') }}" data-cta-icon="fa-gem">
                    <img src="{{ asset('slider/image_1.png') }}" alt="Timeless Royal Celebrations"
                        class="home-content-slide-img absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/65 to-black/35"></div>
                    <div class="home-content-hero-inner relative z-10 w-full h-full flex flex-col items-center justify-center max-w-4xl mx-auto px-4 text-center">
                        <div class="home-content-hero-text-group">
                            <span
                                class="home-content-hero-badge inline-block text-brand-gold uppercase text-[9px] sm:text-[11px] tracking-[0.25em] font-semibold border border-brand-gold/30 px-3.5 py-1 rounded-full bg-black/40 backdrop-blur-sm">
                                TIMELESS ROYAL CELEBRATIONS
                            </span>
                            <h1
                                class="home-content-hero-title font-serif text-2xl sm:text-4xl lg:text-5xl text-white font-bold tracking-tight">
                                Every Emotion,<br><span class="italic text-brand-goldLight">Beautifully</span> Preserved.
                            </h1>
                            <p class="home-content-hero-desc text-neutral-300 mx-auto text-xs sm:text-sm lg:text-[15px] line-clamp-3">
                                From heartfelt moments to grand celebrations,<br class="hidden sm:inline"> we capture the beauty of your wedding through timeless photography.
                            </p>
                        </div>
                    </div>
                </div>
            @endforelse

            <!-- Raised Hero Action Buttons (BOOK DATE + Dynamic Slide CTA) -->
            <div id="home-content-hero-actions"
                class="absolute z-20 w-full flex justify-center items-center px-4">
                <div class="flex flex-row items-center gap-2.5 sm:gap-4 justify-center">
                    <button type="button" onclick="toggleModal(true)"
                        class="home-content-hero-btn home-content-gold-btn text-black font-semibold uppercase tracking-wider rounded-full shadow-lg shadow-brand-gold/25 hover:scale-105 transition transform inline-flex items-center justify-center whitespace-nowrap">
                        <i class="fa-solid fa-calendar-check mr-1.5"></i> BOOK DATE
                    </button>
                    <a id="heroDynamicBtn" href="{{ $initialCtaHref }}"
                        class="home-content-hero-btn border border-brand-gold/60 bg-black/60 backdrop-blur-md hover:border-brand-gold text-brand-goldLight hover:text-white font-semibold uppercase tracking-wider rounded-full transition transform hover:scale-105 inline-flex items-center justify-center whitespace-nowrap">
                        <i id="heroDynamicIcon" class="fa-solid {{ $initialCtaIcon }} mr-1.5 text-brand-gold"></i>
                        <span id="heroDynamicText">{{ $initialCtaText }}</span>
                    </a>
                </div>
            </div>

            <!-- Slider Arrow Navigation Controls -->
            @if ($sliders->count() > 1)
                <button type="button" onclick="prevSlide()"
                    class="absolute left-2 sm:left-8 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-white/20 bg-black/50 text-white hover:text-brand-gold hover:border-brand-gold transition flex items-center justify-center">
                    <i class="fa-solid fa-chevron-left text-xs sm:text-sm"></i>
                </button>
                <button type="button" onclick="nextSlide()"
                    class="absolute right-2 sm:right-8 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-white/20 bg-black/50 text-white hover:text-brand-gold hover:border-brand-gold transition flex items-center justify-center">
                    <i class="fa-solid fa-chevron-right text-xs sm:text-sm"></i>
                </button>
            @endif

            <!-- Slider Indicators Anchored at Bottom -->
            <div id="home-content-hero-dots" class="flex space-x-2">
                @foreach ($sliders as $index => $slide)
                    <button type="button" onclick="goToSlide({{ $index }})"
                        class="{{ $index === 0 ? 'w-6 sm:w-8 h-1 rounded-full bg-brand-gold' : 'w-2 sm:w-2.5 h-1 rounded-full bg-white/40' }} transition-all duration-300"
                        id="dot-{{ $index }}"></button>
                @endforeach
            </div>
        </section>

        <!-- 2. Expertise Services Block -->
        <section id="home-content-expertise-section"
            class="home-content-expertise-block py-12 sm:py-24 bg-[#F8F9FA] relative border-b border-neutral-300">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-16">
                    <span class="text-brand-goldDark text-[10px] sm:text-xs uppercase tracking-[0.25em] font-bold block">THE
                        ART OF CELEBRATION</span>
                    <h2 class="font-serif text-2xl sm:text-5xl text-neutral-900 font-bold mt-1 sm:mt-2">OUR EXPERTISE</h2>
                    <p class="text-neutral-600 text-xs sm:text-sm mt-2 font-medium tracking-wide">
                        The Art of Capturing Every Occasion.
                    </p>
                    <div class="w-12 sm:w-16 h-1 bg-brand-gold mx-auto mt-3 sm:mt-4 rounded-full"></div>
                </div>

                <!-- Dynamic Service Cards Grid -->
                <div id="home-content-expertise-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-5 lg:gap-6">
                    @foreach ($services as $service)
                        <a href="{{ route('services') }}#{{ $service->slug }}"
                            class="home-content-expertise-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-lg">
                            <div class="flex items-center justify-between mb-3 sm:mb-5">
                                <div
                                    class="w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-base sm:text-xl group-hover:scale-105 transition">
                                    <i class="{{ $service->icon ?: 'fa-solid fa-camera' }}"></i>
                                </div>
                            </div>
                            <h3
                                class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                                {{ $service->title }}</h3>
                            <p
                                class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 sm:mt-3 leading-snug sm:leading-relaxed font-light">
                                {{ $service->short_description ?? $service->description }}
                            </p>
                        </a>
                    @endforeach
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
                    @foreach ($galleries as $photo)
                        @php
                            $imgUrl = asset($photo->image_path);
                            $catLabel = $photo->category_label ?? ucwords(str_replace('-', ' ', $photo->category));
                        @endphp
                        <div class="home-content-masonry-card group relative overflow-hidden rounded-xl sm:rounded-2xl border border-white/10 bg-brand-cardDark cursor-pointer"
                            onclick="openPhotoModal('{{ $imgUrl }}', '{{ addslashes($photo->title) }}', '{{ addslashes($catLabel) }}')">
                            <img src="{{ $imgUrl }}" alt="{{ $photo->alt_text ?? $photo->title }}"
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
                                        class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5 sm:mb-1">{{ $catLabel }}</span>
                                    <h4 class="font-serif text-xs sm:text-lg text-white font-bold leading-tight">{{ $photo->title }}</h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- View Full Gallery Link -->
                <div class="text-center mt-6 sm:mt-12">
                    <a href="{{ route('gallery') }}"
                        class="inline-flex items-center space-x-2 border border-brand-gold text-brand-gold hover:bg-brand-gold hover:text-black font-semibold text-[11px] sm:text-xs uppercase tracking-widest px-6 sm:px-8 py-2.5 sm:py-3.5 rounded-full transition duration-300">
                        <span>Explore Full Gallery</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>

            </div>
        </section>

        <!-- 4. Privilege & Referral Block (Synced with About Page Offer Data) -->
        <section id="home-content-privilege-section"
            class="home-content-privilege-block py-10 sm:py-16 bg-white relative overflow-hidden border-y border-neutral-300">
            <div class="home-content-privilege-container max-w-6xl mx-auto px-3 sm:px-6 lg:px-8 relative z-10">
                <div
                    class="relative bg-brand-cardDeep border-2 border-brand-gold rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-10 shadow-2xl overflow-hidden">

                    <!-- Floating Offer Badge -->
                    <div class="absolute top-3 right-3 sm:top-6 sm:right-8 z-10">
                        <div
                            class="home-content-offer-badge relative flex items-center justify-center p-2 rounded-full home-content-gold-btn text-black shadow-lg shadow-brand-gold/40">
                            <div class="text-center">
                                <span class="block text-sm sm:text-xl font-extrabold leading-none">{{ $discountPercent }}</span>
                                <span class="block text-[7px] sm:text-[9px] font-black uppercase tracking-wider">OFF</span>
                            </div>
                        </div>
                    </div>

                    <div class="home-content-privilege-inner w-full max-w-4xl">
                        <div
                            class="inline-flex items-center space-x-1.5 bg-brand-gold/15 border border-brand-gold/40 px-2.5 py-1 rounded-full mb-2 sm:mb-3">
                            <i class="fa-solid fa-tags text-brand-gold text-[10px]"></i>
                            <span
                                class="text-[9px] sm:text-xs uppercase tracking-wider text-brand-goldLight font-bold">{{ $offerBadge }}</span>
                        </div>

                        <h2 class="home-content-privilege-title font-serif text-xl sm:text-4xl lg:text-[2.65rem] text-white font-bold leading-tight text-left">
                            {{ $privilegeHeadingPrefix }} <span class="home-content-gold-text">{{ $privilegeHeadingHighlight }}</span>
                        </h2>
                        <p class="text-brand-goldLight font-bold text-xs sm:text-base mt-1.5 text-left">
                            {{ $privilegeSubheadline }}
                        </p>

                        <p class="home-content-privilege-copy text-[#EAE5DE] text-xs sm:text-sm lg:text-[15px] mt-2 font-light">
                            @if ($privilegeDescription)
                                {{ $privilegeDescription }}
                            @else
                                Reserve your special date with <strong class="text-white font-semibold">{{ strtoupper($brandFull) }}</strong>
                                and enjoy an exclusive <strong class="text-white font-semibold">{{ $discountPercent }} advance
                                booking discount</strong>. Refer friends and family, and earn an additional <strong
                                    class="text-brand-goldLight font-semibold underline decoration-brand-gold">{{ $referralPercent }} reward on the
                                    total booking deal value</strong> when your referral converts into a confirmed booking.
                            @endif
                        </p>
                        <p class="text-brand-goldLight/90 text-xs sm:text-sm mt-1.5 font-medium italic text-left">
                            {{ $privilegeTagline }}
                        </p>

                        <div class="home-content-privilege-actions flex flex-row flex-wrap gap-2.5 sm:gap-4 items-center">
                            <button type="button" onclick="toggleModal(true)"
                                class="home-content-gold-btn text-black font-bold text-[10px] sm:text-xs lg:text-sm uppercase tracking-wider px-5 sm:px-7 py-2 sm:py-2.5 rounded-full shadow-lg hover:scale-105 transition transform">
                                <i class="fa-solid fa-calendar-check mr-1"></i> Book Your Date
                            </button>
                            <a href="https://wa.me/{{ $whatsappDigits }}?text=Hello%20{{ rawurlencode($brandFull) }},%20I%20would%20like%20to%20refer%20a%20friend%20and%20earn%20the%20{{ rawurlencode($referralPercent) }}%20referral%20reward!"
                                target="_blank"
                                class="border border-brand-gold/50 text-[#FAF7F2] font-semibold text-[10px] sm:text-xs lg:text-sm uppercase tracking-wider px-4 sm:px-6 py-2 sm:py-2.5 rounded-full hover:border-brand-gold hover:text-brand-goldLight transition">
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
                    @foreach ($films as $film)
                        @php
                            $thumbUrl = $film->thumbnail
                                ? (\Illuminate\Support\Str::startsWith($film->thumbnail, ['http://', 'https://']) ? $film->thumbnail : asset($film->thumbnail))
                                : asset('gallery/image_1.jpg.jpeg');
                        @endphp
                        <div class="home-content-film-card group relative rounded-xl sm:rounded-2xl overflow-hidden border border-white/10 bg-black cursor-pointer shadow-lg hover:border-brand-gold/60"
                            onclick="openVideoModal('{{ $film->youtube_id }}')">
                            <div class="relative aspect-video overflow-hidden">
                                <img src="{{ $thumbUrl }}" alt="{{ $film->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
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
                                    {{ $film->title }}</h4>
                                @if ($film->description)
                                    <p class="hidden sm:block text-neutral-400 text-xs sm:text-sm mt-2 line-clamp-2">{{ $film->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Full Films Link -->
                <div class="text-center mt-6 sm:mt-12">
                    <a href="{{ route('films') }}"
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
                        read all {{ $reviews->count() }} client stories</p>
                </div>

                <!-- Horizontal Scroll Container Wrapper -->
                <div id="home-content-reviews-wrapper" class="relative group">
                    @if ($reviews->count() > 1)
                        <button type="button" onclick="scrollReviews(-1)" aria-label="Previous Reviews"
                            class="hidden sm:flex absolute -left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full border border-brand-gold/40 bg-black/90 text-brand-gold hover:bg-brand-gold hover:text-black transition items-center justify-center shadow-lg">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button type="button" onclick="scrollReviews(1)" aria-label="Next Reviews"
                            class="hidden sm:flex absolute -right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full border border-brand-gold/40 bg-black/90 text-brand-gold hover:bg-brand-gold hover:text-black transition items-center justify-center shadow-lg">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    @endif

                    <!-- Horizontal Scroll Track -->
                    <div id="reviewsTrack"
                        class="home-content-reviews-track flex gap-3 sm:gap-6 overflow-x-auto snap-x snap-mandatory pb-4 scroll-smooth">

                        @foreach ($reviews as $review)
                            @php
                                $initial = strtoupper(mb_substr($review->client_name, 0, 1));
                                $stars = max(1, min(5, (int) ($review->rating ?? 5)));
                            @endphp
                            <div
                                class="min-w-[85%] sm:min-w-[360px] lg:min-w-[380px] snap-center bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 transition rounded-xl sm:rounded-2xl p-5 sm:p-7 flex flex-col justify-between shadow-md">
                                <div>
                                    <div class="flex text-brand-gold text-xs sm:text-sm mb-3 space-x-1">
                                        @for ($s = 0; $s < $stars; $s++)
                                            <i class="fa-solid fa-star"></i>
                                        @endfor
                                    </div>
                                    <p class="text-neutral-300 text-xs sm:text-sm italic leading-relaxed">
                                        "{{ $review->comment }}"
                                    </p>
                                </div>
                                <div class="mt-5 pt-3.5 border-t border-white/5 flex items-center space-x-3">
                                    <div
                                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center font-bold text-brand-gold text-xs sm:text-sm">
                                        {{ $initial }}</div>
                                    <div>
                                        <h4 class="text-white text-xs sm:text-sm font-semibold">{{ $review->client_name }}</h4>
                                        <span class="text-[10px] sm:text-xs text-neutral-500">{{ $review->service_type ?? 'Client Story' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script>
        let currentSlide = 0;
        const slideElements = Array.from(document.querySelectorAll('#home-content-hero-section .home-content-slide'));
        const totalSlides = slideElements.length;
        let slideInterval;

        function showSlide(index) {
            if (!totalSlides) return;

            slideElements.forEach((slide, i) => {
                const dot = document.getElementById(`dot-${i}`);
                if (i === index) {
                    slide.classList.remove('home-content-slide-inactive');
                    slide.classList.add('home-content-slide-active');
                    if (dot) {
                        dot.classList.remove('bg-white/40', 'w-2', 'sm:w-2.5');
                        dot.classList.add('bg-brand-gold', 'w-6', 'sm:w-8');
                    }
                } else {
                    slide.classList.remove('home-content-slide-active');
                    slide.classList.add('home-content-slide-inactive');
                    if (dot) {
                        dot.classList.remove('bg-brand-gold', 'w-6', 'sm:w-8');
                        dot.classList.add('bg-white/40', 'w-2', 'sm:w-2.5');
                    }
                }
            });

            const activeSlide = slideElements[index];
            const dynamicBtn = document.getElementById('heroDynamicBtn');
            const dynamicText = document.getElementById('heroDynamicText');
            const dynamicIcon = document.getElementById('heroDynamicIcon');

            if (activeSlide && dynamicBtn && dynamicText && dynamicIcon) {
                dynamicBtn.href = activeSlide.dataset.ctaHref || "{{ route('services') }}";
                dynamicText.textContent = activeSlide.dataset.ctaText || 'VIEW PACKAGE';
                dynamicIcon.className = `fa-solid ${activeSlide.dataset.ctaIcon || 'fa-gem'} mr-1.5 sm:mr-2 text-brand-gold`;
            }

            currentSlide = index;
        }

        function nextSlide() {
            if (totalSlides <= 1) return;
            const next = (currentSlide + 1) % totalSlides;
            showSlide(next);
            resetSlideTimer();
        }

        function prevSlide() {
            if (totalSlides <= 1) return;
            const prev = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(prev);
            resetSlideTimer();
        }

        function goToSlide(index) {
            if (index < 0 || index >= totalSlides) return;
            showSlide(index);
            resetSlideTimer();
        }

        function resetSlideTimer() {
            clearInterval(slideInterval);
            if (totalSlides > 1) {
                slideInterval = setInterval(nextSlide, 5500);
            }
        }

        resetSlideTimer();

        function scrollReviews(direction) {
            const track = document.getElementById('reviewsTrack');
            if (track) {
                const scrollAmount = 400 * direction;
                track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }
    </script>
@endpush