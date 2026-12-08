@extends('layouts.app')

@section('title', 'About Us | Infinity Studios Lush')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
    @php
        $whatsappDigits = preg_replace('/\D+/', '', $siteSettings?->whatsapp ?? '919315689103');
        $discountPercent = $siteSettings?->discount_percent ?? '20%';
        $referralPercent = $siteSettings?->referral_percent ?? '5%';
        $offerBadge = $siteSettings?->offer_badge_text ?? 'Exclusive Booking & Referral Privileges';
        $brandFull = trim(($siteSettings?->brand_name ?? 'INFINITY') . ' ' . ($siteSettings?->brand_subname ?? 'STUDIOS LUSH'));

        $fallbackImages = [
            'gallery/image_1.jpg.jpeg',
            'gallery/image_4.jpg.jpeg',
            'gallery/image_6.jpg.jpeg',
            'gallery/image_2.jpg.jpeg',
        ];

        $resolveAboutPhotoUrl = function ($rawPath, $fallbackPath) {
            $fallbackDisk = public_path($fallbackPath);
            $fallbackUrl = asset($fallbackPath) . (is_file($fallbackDisk) ? '?v=' . filemtime($fallbackDisk) : '');
            $path = trim((string) $rawPath);

            if ($path === '') {
                return $fallbackUrl;
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            $clean = ltrim($path, '/');
            if (str_starts_with($clean, 'public/')) {
                $clean = substr($clean, 7);
            }

            $fullDiskPath = public_path($clean);
            if (is_file($fullDiskPath)) {
                return asset($clean) . '?v=' . filemtime($fullDiskPath);
            }

            if (!str_starts_with($clean, 'storage/')) {
                $storageCandidate = 'storage/' . $clean;
                if (is_file(public_path($storageCandidate))) {
                    return asset($storageCandidate) . '?v=' . filemtime(public_path($storageCandidate));
                }
            }

            return $fallbackUrl;
        };

        $resolvedAboutPhotos = [];
        for ($i = 0; $i < 4; $i++) {
            $galleryItem = $aboutPhotos[$i] ?? null;
            $fallback = $fallbackImages[$i];
            $itemPath = $galleryItem?->image_path ?? ($galleryItem?->image ?? '');

            $resolvedAboutPhotos[] = [
                'url' => $resolveAboutPhotoUrl($itemPath, $fallback),
                'fallback' => asset($fallback),
                'alt' => $galleryItem?->alt_text ?? ($galleryItem?->title ?? 'Infinity Studios Lush Moment'),
            ];
        }
    @endphp

    <div id="about-content">

        <!-- Page Header Banner Block -->
        <section id="about-content-banner-section"
            class="about-content-banner-block relative py-16 sm:py-24 bg-gradient-to-b from-black via-[#141009] to-brand-dark border-b border-brand-gold/20 text-center">
            <div id="about-content-banner-inner" class="max-w-4xl mx-auto px-4">
                <span
                    class="inline-block text-brand-gold uppercase text-[10px] sm:text-xs tracking-[0.3em] font-semibold mb-2 border border-brand-gold/30 px-3.5 py-1 rounded-full bg-black/50">
                    The Art of Timeless Memories
                </span>
                <h1 class="font-serif text-3xl sm:text-6xl text-white font-bold tracking-tight mt-2">
                    Our Story & <span class="about-content-gold-text">Vision</span>
                </h1>
                <div class="w-16 h-1 bg-brand-gold mx-auto mt-4 rounded-full"></div>
                <p class="text-neutral-400 text-xs sm:text-base mt-4 max-w-2xl mx-auto leading-relaxed">
                    Capturing heartfelt love stories, grand celebrations, and cherished moments through timeless photography
                    and cinematic storytelling across India & beyond.
                </p>
            </div>
        </section>

        <!-- 1. Genesis & Philosophy Block -->
        <section id="about-content-genesis-section"
            class="about-content-genesis-block py-12 sm:py-24 bg-brand-dark relative border-b border-white/5">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                <div id="about-content-genesis-grid" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">

                    <!-- Left Narrative -->
                    <div id="about-content-genesis-narrative" class="lg:col-span-7 space-y-5">
                        <span class="text-brand-gold text-[10px] sm:text-xs uppercase tracking-[0.25em] font-bold block">Who
                            We Are</span>
                        <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold leading-tight">
                            The Art of Capturing <span class="about-content-gold-text">What Matters Most</span>
                        </h2>
                        <p class="about-content-justified-copy text-neutral-300 text-xs sm:text-base leading-relaxed font-light">
                            At <strong class="text-brand-goldLight font-medium">{{ strtoupper($brandFull) }}</strong>, we
                            transform
                            life's most precious celebrations into timeless visual stories. Through artistic photography and
                            cinematic filmmaking, we capture genuine emotions, grand celebrations and unforgettable moments
                            with creativity and elegance.
                        </p>
                        <p class="about-content-justified-copy text-neutral-400 text-xs sm:text-sm leading-relaxed">
                            From intimate ceremonies to royal weddings, our passion is to preserve every detail and create
                            memories that last for generations.
                        </p>

                        <!-- Core Metrics Grid -->
                        <div id="about-content-metrics-grid"
                            class="grid grid-cols-3 gap-3 pt-4 border-t border-white/10 text-center">
                            <div class="p-3 rounded-xl bg-brand-cardDark border border-white/5">
                                <span class="block font-serif text-xl sm:text-3xl text-brand-gold font-bold">300+</span>
                                <span class="text-[9px] sm:text-xs text-neutral-400 uppercase tracking-wider">Weddings
                                    Documented</span>
                            </div>
                            <div class="p-3 rounded-xl bg-brand-cardDark border border-white/5">
                                <span class="block font-serif text-xl sm:text-3xl text-brand-gold font-bold">10+</span>
                                <span class="text-[9px] sm:text-xs text-neutral-400 uppercase tracking-wider">States
                                    Covered</span>
                            </div>
                            <div class="p-3 rounded-xl bg-brand-cardDark border border-white/5">
                                <span class="block font-serif text-xl sm:text-3xl text-brand-gold font-bold">100%</span>
                                <span class="text-[9px] sm:text-xs text-neutral-400 uppercase tracking-wider">Dedicated to
                                    Every Detail</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Visuals -->
                    <div id="about-content-genesis-visuals" class="lg:col-span-5 grid grid-cols-2 gap-3 sm:gap-4">
                        <div class="space-y-3 sm:space-y-4">
                            <div
                                class="about-content-photo-frame rounded-xl overflow-hidden border border-white/10 shadow-lg">
                                <img src="{{ $resolvedAboutPhotos[0]['url'] }}" alt="{{ $resolvedAboutPhotos[0]['alt'] }}"
                                    onerror="this.onerror=null;this.src='{{ $resolvedAboutPhotos[0]['fallback'] }}';"
                                    class="w-full h-44 sm:h-64 object-cover hover:scale-105 transition duration-500">
                            </div>
                            <div
                                class="about-content-photo-frame rounded-xl overflow-hidden border border-white/10 shadow-lg">
                                <img src="{{ $resolvedAboutPhotos[1]['url'] }}" alt="{{ $resolvedAboutPhotos[1]['alt'] }}"
                                    onerror="this.onerror=null;this.src='{{ $resolvedAboutPhotos[1]['fallback'] }}';"
                                    class="w-full h-32 sm:h-44 object-cover hover:scale-105 transition duration-500">
                            </div>
                        </div>
                        <div class="about-content-photo-offset space-y-3 sm:space-y-4">
                            <div
                                class="about-content-photo-frame rounded-xl overflow-hidden border border-white/10 shadow-lg">
                                <img src="{{ $resolvedAboutPhotos[2]['url'] }}" alt="{{ $resolvedAboutPhotos[2]['alt'] }}"
                                    onerror="this.onerror=null;this.src='{{ $resolvedAboutPhotos[2]['fallback'] }}';"
                                    class="w-full h-32 sm:h-44 object-cover hover:scale-105 transition duration-500">
                            </div>
                            <div
                                class="about-content-photo-frame rounded-xl overflow-hidden border border-white/10 shadow-lg">
                                <img src="{{ $resolvedAboutPhotos[3]['url'] }}" alt="{{ $resolvedAboutPhotos[3]['alt'] }}"
                                    onerror="this.onerror=null;this.src='{{ $resolvedAboutPhotos[3]['fallback'] }}';"
                                    class="w-full h-44 sm:h-64 object-cover hover:scale-105 transition duration-500">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 2. Pillars / Why Choose Us Block -->
        <section id="about-content-pillars-section"
            class="about-content-pillars-block py-12 sm:py-24 bg-[#F8F9FA] relative border-b border-neutral-300">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-16">
                    <span class="text-brand-goldDark text-[10px] sm:text-xs uppercase tracking-[0.25em] font-bold">The
                        Infinity Difference</span>
                    <h2 class="font-serif text-2xl sm:text-5xl text-neutral-900 font-bold mt-1 sm:mt-2">Why Families Trust
                        Us</h2>
                    <div class="w-12 sm:w-16 h-1 bg-brand-gold mx-auto mt-2 sm:mt-4 rounded-full"></div>
                </div>

                <div id="about-content-pillars-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-6">

                    <div
                        class="about-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-xl">
                        <div
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-lg mb-3 sm:mb-4 group-hover:scale-110 transition">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Zero Awkward Posing</h3>
                        <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 leading-relaxed font-light">
                            We document raw emotions and genuine smiles naturally without intrusive choreography or repeated
                            takes.
                        </p>
                    </div>

                    <div
                        class="about-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-xl">
                        <div
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-lg mb-3 sm:mb-4 group-hover:scale-110 transition">
                            <i class="fa-solid fa-video"></i>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Hollywood 4K Color</h3>
                        <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 leading-relaxed font-light">
                            Every wedding film undergoes custom cinematic color science, tone curves, and premium acoustic
                            sound design.
                        </p>
                    </div>

                    <div
                        class="about-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-xl">
                        <div
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-lg mb-3 sm:mb-4 group-hover:scale-110 transition">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Express 48hr Reels</h3>
                        <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 leading-relaxed font-light">
                            Get your Instagram Reels and teaser stills delivered within 48 hours to share your joy with the
                            world instantly.
                        </p>
                    </div>

                    <div
                        class="about-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 hover:border-brand-gold rounded-xl sm:rounded-2xl p-4 sm:p-6 flex flex-col justify-start group shadow-xl">
                        <div
                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg bg-brand-gold/15 border border-brand-gold/40 flex items-center justify-center text-brand-gold text-lg mb-3 sm:mb-4 group-hover:scale-110 transition">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3
                            class="font-serif text-sm sm:text-xl text-white font-bold leading-tight group-hover:text-brand-goldLight transition">
                            Dual Card & Cloud Vault</h3>
                        <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-2 leading-relaxed font-light">
                            Redundant on-site dual card backups and secured cloud storage guarantee that your memory is
                            never lost.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 3. Step-by-Step Workflow Block -->
        <section id="about-content-process-section"
            class="about-content-process-block py-12 sm:py-24 bg-brand-dark relative border-b border-white/5">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">

                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16">
                    <span class="text-brand-gold text-[10px] sm:text-xs uppercase tracking-[0.25em] font-semibold">The
                        Process</span>
                    <h2 class="font-serif text-2xl sm:text-5xl text-white font-bold mt-1 sm:mt-2">How We Bring Magic to Life
                    </h2>
                    <div class="w-12 sm:w-16 h-0.5 bg-brand-gold mx-auto mt-2 sm:mt-4"></div>
                </div>

                <div id="about-content-process-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">

                    <div
                        class="about-content-step-card bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 rounded-xl sm:rounded-2xl p-4 sm:p-6 relative">
                        <h4 class="font-serif text-sm sm:text-xl text-white font-bold">Vision & Consultation</h4>
                        <p class="text-neutral-400 text-[11px] sm:text-xs mt-1.5 leading-relaxed">
                            We connect with you to understand your celebration, personal style, event timeline and the
                            special moments that deserve to be captured.
                        </p>
                    </div>

                    <div
                        class="about-content-step-card bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 rounded-xl sm:rounded-2xl p-4 sm:p-6 relative">
                        <h4 class="font-serif text-sm sm:text-xl text-white font-bold">Creative Planning & Curation</h4>
                        <p class="text-neutral-400 text-[11px] sm:text-xs mt-1.5 leading-relaxed">
                            From personalized shoot concepts to detailed event planning, we curate every element to reflect
                            your vision with elegance and perfection.
                        </p>
                    </div>

                    <div
                        class="about-content-step-card bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 rounded-xl sm:rounded-2xl p-4 sm:p-6 relative">
                        <h4 class="font-serif text-sm sm:text-xl text-white font-bold">The Art of Cinematic Capture</h4>
                        <p class="text-neutral-400 text-[11px] sm:text-xs mt-1.5 leading-relaxed">
                            Our creative team captures every emotion, grand celebration and intimate detail through artistic
                            photography and cinematic storytelling.
                        </p>
                    </div>

                    <div
                        class="about-content-step-card bg-brand-cardDark border border-white/10 hover:border-brand-gold/40 rounded-xl sm:rounded-2xl p-4 sm:p-6 relative">
                        <h4 class="font-serif text-sm sm:text-xl text-white font-bold">The Masterpiece Delivery</h4>
                        <p class="text-neutral-400 text-[11px] sm:text-xs mt-1.5 leading-relaxed">
                            Every frame is carefully refined, every film beautifully crafted and every album thoughtfully
                            designed to preserve your most cherished memories for generations.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 4. Exclusive Booking & Referral Privileges Block -->
        <section id="privilege-offer"
            class="about-content-privilege-block py-10 sm:py-16 bg-white relative overflow-hidden border-y border-neutral-300 scroll-mt-24">
            <div class="about-content-privilege-container max-w-6xl mx-auto px-3 sm:px-6 lg:px-8 relative z-10">
                <div id="about-content-privilege-card"
                    class="relative bg-brand-cardDeep border-2 border-brand-gold rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-10 shadow-2xl overflow-hidden">

                    <div class="absolute top-3 right-3 sm:top-6 sm:right-8 z-10">
                        <div
                            class="about-content-offer-badge relative flex items-center justify-center w-16 h-16 sm:w-24 sm:h-24 rounded-full about-content-gold-btn text-black shadow-lg shadow-brand-gold/40">
                            <div class="text-center">
                                <span
                                    class="block text-base sm:text-2xl font-extrabold leading-none">{{ $discountPercent }}</span>
                                <span class="block text-[8px] sm:text-[10px] font-black uppercase tracking-wider">OFF</span>
                            </div>
                        </div>
                    </div>

                    <div id="about-content-privilege-content" class="about-content-privilege-inner w-full max-w-4xl pr-20 sm:pr-32">
                        <div
                            class="inline-flex items-center space-x-1.5 bg-brand-gold/15 border border-brand-gold/40 px-2.5 py-1 rounded-full mb-2 sm:mb-3">
                            <i class="fa-solid fa-tags text-brand-gold text-[10px]"></i>
                            <span
                                class="text-[9px] sm:text-xs uppercase tracking-wider text-brand-goldLight font-bold">{{ $offerBadge }}</span>
                        </div>

                        <h2 class="font-serif text-xl sm:text-4xl lg:text-[2.65rem] text-white font-bold leading-tight text-left">
                            Book Your Celebration. <span class="about-content-gold-text">Unlock More Rewards.</span>
                        </h2>
                        <p class="text-brand-goldLight font-bold text-xs sm:text-base mt-1.5 text-left">
                            Enjoy Flat {{ $discountPercent }} OFF on Advance Bookings + Earn {{ $referralPercent }} Referral
                            Rewards!
                        </p>

                        <p class="about-content-privilege-copy text-[#EAE5DE] text-xs sm:text-sm lg:text-[15px] mt-2 font-light">
                            Reserve your special date with <strong
                                class="text-white font-semibold">{{ strtoupper($brandFull) }}</strong>
                            and enjoy an exclusive <strong class="text-white font-semibold">{{ $discountPercent }} advance
                                booking discount</strong>. Refer friends and family, and earn an additional <strong
                                class="text-brand-goldLight font-semibold underline decoration-brand-gold">{{ $referralPercent }}
                                reward on the total booking deal value</strong> when your referral converts into a confirmed booking.
                        </p>
                        <p class="text-brand-goldLight/90 text-xs sm:text-sm mt-1.5 font-medium italic text-left">
                            Your Referral. Their Celebration. Your Reward!
                        </p>

                        <div id="about-content-privilege-actions"
                            class="about-content-privilege-actions flex flex-row flex-wrap gap-2.5 sm:gap-4 items-center">
                            <button onclick="toggleModal(true)"
                                class="about-content-gold-btn text-black font-bold text-[10px] sm:text-xs lg:text-sm uppercase tracking-wider px-5 sm:px-7 py-2 sm:py-2.5 rounded-full shadow-lg hover:scale-105 transition transform">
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

    </div>
@endsection