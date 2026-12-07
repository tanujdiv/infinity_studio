<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Infinity Studios Lush | Luxury Wedding & Event Photography')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Layout Styles & Responsive Media Queries -->
    <style>
        .layout-gold-gradient-text {
            background: linear-gradient(135deg, #F6E3B4 0%, #D4A359 50%, #9A6D2C 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .layout-gold-btn-gradient {
            background: linear-gradient(135deg, #ECC880 0%, #D4A359 60%, #9A6D2C 100%);
        }

        .layout-gold-btn-gradient:hover {
            background: linear-gradient(135deg, #F6E3B4 0%, #ECC880 60%, #D4A359 100%);
        }

        .layout-no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .layout-no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Booking Modal Zoom & Scroll Behavior */
        #bookingModal {
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            align-items: flex-start;
        }

        .booking-modal-card {
            margin: auto;
            max-height: none;
            overflow: visible;
        }

        .booking-modal-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .booking-modal-scroll::-webkit-scrollbar-track {
            background: #121212;
        }

        .booking-modal-scroll::-webkit-scrollbar-thumb {
            background: rgba(212, 163, 89, 0.45);
            border-radius: 9999px;
        }

        /* Small & Zoomed-in Viewports (<= 639px) */
        @media (max-width: 639px) {
            .layout-floating-trigger {
                bottom: 1.5rem;
                right: 1rem;
            }

            #bookingModal {
                padding: 0.625rem;
            }

            .booking-modal-card {
                padding: 0.875rem;
                border-radius: 1.125rem;
            }

            .booking-modal-grid-2 {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }
        }

        /* Compact Viewports (<= 480px) */
        @media (max-width: 480px) {
            #bookingModal {
                padding: 0.5rem;
            }

            .booking-modal-card {
                padding: 0.75rem;
            }

            .booking-modal-title {
                font-size: 1.05rem;
            }

            .booking-modal-actions {
                grid-template-columns: 1fr;
            }
        }

        /* Short-height & High-zoom Viewports (max-height: 700px) */
        @media (max-height: 700px) {
            #bookingModal {
                padding-top: 0.5rem;
                padding-bottom: 1.5rem;
            }

            .booking-modal-card {
                padding: 0.875rem 1rem;
            }

            .booking-modal-header-icon {
                width: 2.125rem;
                height: 2.125rem;
                margin-bottom: 0.35rem;
            }
        }

        /* Tablet & Desktop Viewports (>= 640px & >= 1024px) */
        @media (min-width: 640px) {
            #bookingModal {
                padding: 1.25rem;
            }

            .booking-modal-card {
                padding: 1.5rem;
                border-radius: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            #bookingModal {
                padding: 2rem 1.5rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body
    class="bg-brand-dark text-neutral-300 font-sans antialiased overflow-x-hidden selection:bg-brand-gold selection:text-black">

    @php
        $logoPath = $siteSettings?->logo ?? 'logo/logo infinity studio lush.png';
        $logoUrl = \Illuminate\Support\Str::startsWith($logoPath, 'storage/') ? asset($logoPath) : asset($logoPath);
        $phone = $siteSettings?->phone ?? '+91 9315689103';
        $whatsappDigits = preg_replace('/\D+/', '', $siteSettings?->whatsapp ?? '919315689103');
        $email = $siteSettings?->email ?? 'Infinitystudios.solutions@gmail.com';
    @endphp

    @if (session('booking_success'))
        <div id="bookingToast"
            class="fixed top-5 right-5 z-50 max-w-sm bg-brand-cardDeep border border-brand-gold text-white px-5 py-4 rounded-2xl shadow-2xl flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-brand-gold text-lg mt-0.5 shrink-0"></i>
            <div class="text-xs leading-relaxed">
                <p class="font-bold text-brand-goldLight uppercase tracking-wider mb-0.5">Inquiry Sent</p>
                <p>{{ session('booking_success') }}</p>
            </div>
            <button onclick="document.getElementById('bookingToast').remove()"
                class="text-neutral-400 hover:text-white text-xs shrink-0">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- Top Announcement Bar -->
    <div id="layout-announcement-bar"
        class="bg-gradient-to-r from-black via-[#16130d] to-black border-b border-brand-gold/20 text-[11px] sm:text-xs py-2 px-3 sm:px-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-1.5 sm:gap-2">
            <div class="flex items-center space-x-3 sm:space-x-4 text-neutral-400">
                <span><i class="fa-solid fa-phone text-brand-gold mr-1"></i> {{ $phone }}</span>
                <span class="text-neutral-600">|</span>
                <span><i class="fa-solid fa-location-dot text-brand-gold mr-1"></i>
                    {{ $siteSettings?->location_text ?? 'Delhi NCR & Pan India' }}</span>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-3 text-neutral-400">
                <span
                    class="text-brand-goldLight font-medium">{{ $siteSettings?->offer_badge_text ?? 'Flat 20% OFF + 5% Referral Reward' }}</span>
                <a href="{{ route('about') }}" class="underline text-brand-gold hover:text-white transition">Details</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header id="layout-header"
        class="sticky top-0 z-40 bg-black/95 backdrop-blur-md border-b border-white/10 transition-all">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-20 sm:h-28 md:h-32 flex items-center justify-between">

            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5 sm:space-x-4 group py-1">
                <img src="{{ $logoUrl }}"
                    alt="{{ $siteSettings?->brand_name ?? 'Infinity' }} {{ $siteSettings?->brand_subname ?? 'Studios Lush' }}"
                    class="h-14 sm:h-20 md:h-24 w-auto object-contain transition-transform duration-300 group-hover:scale-105 drop-shadow-[0_4px_16px_rgba(212,163,89,0.35)]">
                <div class="flex flex-col justify-center">
                    <span
                        class="font-serif text-lg sm:text-2xl md:text-3xl tracking-[0.18em] text-white font-bold group-hover:text-brand-goldLight transition leading-tight">{{ $siteSettings?->brand_name ?? 'INFINITY' }}</span>
                    <span
                        class="text-[9px] sm:text-xs tracking-[0.35em] text-brand-gold font-semibold uppercase">{{ $siteSettings?->brand_subname ?? 'Studios Lush' }}</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav id="layout-desktop-nav"
                class="hidden lg:flex items-center space-x-7 text-xs uppercase tracking-widest font-medium">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-brand-gold border-b-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} transition pb-1">Home</a>
                <a href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'text-brand-gold border-b-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} transition pb-1">About</a>

                <!-- Services Dropdown -->
                <div class="relative group py-6">
                    <a href="{{ route('services') }}"
                        class="{{ request()->routeIs('services') ? 'text-brand-gold border-b-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} transition pb-1 flex items-center gap-1.5 focus:outline-none">
                        <span>Services</span>
                        <i
                            class="fa-solid fa-chevron-down text-[9px] group-hover:rotate-180 transition-transform duration-300 text-brand-gold"></i>
                    </a>
                    <div
                        class="absolute top-full left-0 w-72 bg-brand-cardDeep/95 backdrop-blur-md border border-brand-gold/30 rounded-2xl shadow-2xl py-3 px-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                        @foreach ($navServices ?? [] as $navService)
                            <a href="{{ route('services') }}#{{ $navService->slug }}"
                                class="flex items-center space-x-3 px-3 py-2 rounded-xl text-neutral-300 hover:text-black hover:bg-brand-gold transition group/item">
                                <i
                                    class="{{ $navService->icon }} text-brand-gold group-hover/item:text-black text-xs w-4"></i>
                                <span
                                    class="text-[11px] font-semibold tracking-wider uppercase">{{ $navService->number_label }}.
                                    {{ $navService->title }}</span>
                            </a>
                        @endforeach
                        <div class="border-t border-white/10 mt-1 pt-1.5 px-3">
                            <a href="{{ route('services') }}"
                                class="text-[10px] text-brand-gold hover:text-white font-bold tracking-widest uppercase block text-center py-1">View
                                All Services →</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('gallery') }}"
                    class="{{ request()->routeIs('gallery') ? 'text-brand-gold border-b-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} transition pb-1">Gallery</a>
                <a href="{{ route('films') }}"
                    class="{{ request()->routeIs('films') ? 'text-brand-gold border-b-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} transition pb-1">Films</a>
            </nav>

            <!-- Direct Contact Action -->
            <div class="hidden sm:flex items-center space-x-4">
                <button onclick="toggleModal(true)"
                    class="layout-gold-btn-gradient text-black font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg shadow-brand-gold/20 hover:scale-105 transition transform">
                    <i class="fa-solid fa-calendar-check mr-1.5"></i> Direct Connect
                </button>
            </div>

            <!-- Mobile Hamburger Toggle -->
            <button id="mobileMenuBtn" aria-label="Toggle Navigation"
                class="lg:hidden text-white hover:text-brand-gold p-2 text-2xl focus:outline-none">
                <i class="fa-solid fa-bars" id="menuIcon"></i>
            </button>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobileMenu"
            class="hidden lg:hidden bg-brand-cardDark border-b border-brand-gold/20 px-6 py-6 transition-all duration-300">
            <div class="flex flex-col space-y-4 text-sm font-medium tracking-wider uppercase">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-brand-gold border-l-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} pl-3">Home</a>
                <a href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'text-brand-gold border-l-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} pl-3">About
                    Us</a>

                <div class="pl-3 border-l-2 border-white/10">
                    <div class="flex items-center justify-between text-neutral-300 hover:text-brand-gold cursor-pointer py-1"
                        onclick="toggleMobileServices()">
                        <span>Services</span>
                        <i class="fa-solid fa-chevron-down text-xs text-brand-gold transition-transform"
                            id="mobileServicesChevron"></i>
                    </div>
                    <div id="mobileServicesSubmenu" class="hidden pl-3 pt-2 space-y-2.5 text-xs text-neutral-400">
                        @foreach ($navServices ?? [] as $navService)
                            <a href="{{ route('services') }}#{{ $navService->slug }}"
                                class="block hover:text-brand-gold">{{ $navService->number_label }}.
                                {{ $navService->title }}</a>
                        @endforeach
                        <a href="{{ route('services') }}" class="block text-brand-gold font-bold pt-1">All Services
                            →</a>
                    </div>
                </div>

                <a href="{{ route('gallery') }}"
                    class="{{ request()->routeIs('gallery') ? 'text-brand-gold border-l-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} pl-3">Gallery</a>
                <a href="{{ route('films') }}"
                    class="{{ request()->routeIs('films') ? 'text-brand-gold border-l-2 border-brand-gold' : 'text-neutral-300 hover:text-brand-gold' }} pl-3">Wedding
                    Films</a>
                <button onclick="toggleModal(true); toggleMobileNav();"
                    class="layout-gold-btn-gradient text-black font-bold py-3 rounded-full text-center mt-2 shadow-md">
                    Connect With Us
                </button>
            </div>
        </div>
    </header>

    <!-- Dynamic Page Content Area -->
    <main id="layout-main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer id="layout-footer" class="bg-black border-t border-white/10 pt-12 sm:pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 pb-10 sm:pb-12 border-b border-white/10">

                <!-- Column 1: Brand Info -->
                <div class="space-y-3 sm:space-y-4">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $logoUrl }}"
                            alt="{{ $siteSettings?->brand_name ?? 'Infinity' }} {{ $siteSettings?->brand_subname ?? 'Studios Lush' }}"
                            class="h-14 sm:h-20 w-auto object-contain">
                        <div>
                            <span
                                class="font-serif text-lg sm:text-2xl tracking-widest text-white font-bold block">{{ $siteSettings?->brand_name ?? 'INFINITY' }}</span>
                            <span
                                class="text-[9px] sm:text-[10px] tracking-[0.35em] text-brand-gold font-semibold uppercase block">{{ $siteSettings?->brand_subname ?? 'Studios Lush' }}</span>
                        </div>
                    </div>
                    <p class="text-neutral-400 text-xs leading-relaxed">
                        Crafting timeless wedding films, capturing heartfelt moments, and creating exceptional
                        photography experiences for weddings and celebrations across India.
                    </p>
                    <div class="flex space-x-3 text-neutral-400 text-sm pt-1">
                        @if ($siteSettings?->instagram_url)
                            <a href="{{ $siteSettings->instagram_url }}" target="_blank" aria-label="Instagram"
                                class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center hover:border-brand-gold hover:text-brand-gold transition"><i
                                    class="fa-brands fa-instagram"></i></a>
                        @endif
                        @if ($siteSettings?->youtube_url)
                            <a href="{{ $siteSettings->youtube_url }}" target="_blank" aria-label="YouTube"
                                class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center hover:border-brand-gold hover:text-brand-gold transition"><i
                                    class="fa-brands fa-youtube"></i></a>
                        @endif
                        @if ($siteSettings?->facebook_url)
                            <a href="{{ $siteSettings->facebook_url }}" target="_blank" aria-label="Facebook"
                                class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center hover:border-brand-gold hover:text-brand-gold transition"><i
                                    class="fa-brands fa-facebook-f"></i></a>
                        @endif
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h4 class="text-white font-serif text-sm sm:text-base font-semibold mb-3 sm:mb-4 tracking-wider">
                        Quick Navigation</h4>
                    <ul class="space-y-1.5 sm:space-y-2 text-xs uppercase tracking-wider text-neutral-400">
                        <li><a href="{{ route('home') }}" class="hover:text-brand-gold transition">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-brand-gold transition">About Us</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-brand-gold transition">Our Services</a>
                        </li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-brand-gold transition">Photo Gallery</a>
                        </li>
                        <li><a href="{{ route('films') }}" class="hover:text-brand-gold transition">Cinematic Films</a>
                        </li>
                    </ul>
                </div>

                <!-- Column 3: Specialties -->
                <div class="hidden sm:block">
                    <h4 class="text-white font-serif text-base font-semibold mb-4 tracking-wider">Specialties</h4>
                    <ul class="space-y-1.5 text-xs text-neutral-400">
                        @foreach ($navServices ?? [] as $navService)
                            <li>• {{ $navService->title }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Column 4: Direct Booking Info -->
                <div>
                    <h4 class="text-white font-serif text-sm sm:text-base font-semibold mb-3 sm:mb-4 tracking-wider">
                        Direct Connect</h4>
                    <div class="space-y-2 text-xs text-neutral-300">
                        <p><i class="fa-solid fa-phone text-brand-gold mr-2"></i> {{ $phone }}</p>
                        <p><i class="fa-brands fa-whatsapp text-brand-gold mr-2"></i>
                            {{ $siteSettings?->whatsapp ?? $phone }}
                        </p>
                        <p><i class="fa-solid fa-envelope text-brand-gold mr-2"></i> {{ $email }}</p>
                        <p><i class="fa-solid fa-location-dot text-brand-gold mr-2"></i>
                            {{ $siteSettings?->location_text ?? 'Delhi NCR & Pan India' }}
                        </p>
                    </div>
                    <button onclick="toggleModal(true)"
                        class="mt-4 w-full layout-gold-btn-gradient text-black font-bold text-xs uppercase tracking-wider py-2.5 rounded-lg transition">
                        <i class="fa-solid fa-calendar-check mr-1.5"></i> Instant Booking Connect
                    </button>
                </div>

            </div>

            <div
                class="pt-6 sm:pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-neutral-500 gap-3">
                <p>{{ $siteSettings?->footer_copyright ?? '© 2026 Infinity Studios Lush. All Rights Reserved.' }}</p>
                <p>{{ $siteSettings?->footer_tagline ?? 'Designed for Luxury Visual Storytelling' }}</p>
            </div>
        </div>
    </footer>

    <!-- Fixed Floating Booking Trigger -->
    <div id="layout-floating-connect"
        class="layout-floating-trigger fixed bottom-8 right-4 sm:bottom-16 sm:right-8 z-50 flex flex-col items-end">
        <div id="quickPopup"
            class="hidden mb-3 bg-brand-cardDark/95 backdrop-blur-md border border-brand-gold/40 rounded-2xl shadow-2xl p-4 w-60 sm:w-64 text-left transition-all duration-300 transform scale-95 origin-bottom-right">
            <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-3">
                <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Direct Connect</span>
                <button onclick="toggleQuickOptions()" class="text-neutral-400 hover:text-white text-xs"><i
                        class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="space-y-2">
                <a href="https://wa.me/{{ $whatsappDigits }}?text=Hello%20Infinity%20Studios%20Lush,%20I%20want%20to%20inquire%20about%20booking"
                    target="_blank"
                    class="flex items-center space-x-2.5 px-3 py-2 rounded-lg bg-[#25D366]/15 hover:bg-[#25D366]/25 border border-[#25D366]/30 text-white text-xs transition">
                    <i class="fa-brands fa-whatsapp text-[#25D366] text-base shrink-0"></i>
                    <div>
                        <span class="font-medium block text-[#25D366]">Chat on WhatsApp</span>
                        <span class="text-[9px] text-neutral-400">Instant response</span>
                    </div>
                </a>
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                    class="flex items-center space-x-2.5 px-3 py-2 rounded-lg bg-blue-500/15 hover:bg-blue-500/25 border border-blue-500/30 text-white text-xs transition">
                    <i class="fa-solid fa-phone text-blue-400 text-xs shrink-0"></i>
                    <div>
                        <span class="font-medium block text-blue-300">Direct Phone Call</span>
                        <span class="text-[9px] text-neutral-400">{{ $phone }}</span>
                    </div>
                </a>
                <button type="button" onclick="toggleModal(true); toggleQuickOptions();"
                    class="w-full text-left flex items-center space-x-2.5 px-3 py-2 rounded-lg bg-brand-gold/15 hover:bg-brand-gold/25 border border-brand-gold/30 text-white text-xs transition">
                    <i class="fa-solid fa-calendar-plus text-brand-goldLight text-xs shrink-0"></i>
                    <div>
                        <span class="font-medium block text-brand-goldLight">Book Event Date</span>
                        <span class="text-[9px] text-neutral-400">Quick inquiry form</span>
                    </div>
                </button>
            </div>
        </div>

        <button onclick="toggleQuickOptions()"
            class="group relative flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-full layout-gold-btn-gradient text-black shadow-2xl shadow-brand-gold/40 hover:scale-110 active:scale-95 transition-transform duration-300 focus:outline-none"
            aria-label="Book Now Options">
            <span class="absolute -top-1 -right-1 flex h-3.5 w-3.5 sm:h-4 sm:w-4">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-goldLight opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3.5 w-3.5 sm:h-4 sm:w-4 bg-brand-goldDark"></span>
            </span>
            <i class="fa-solid fa-calendar-check text-lg sm:text-2xl group-hover:rotate-12 transition-transform"></i>
        </button>
    </div>

    <!-- Zoom-Safe & Scrollable Booking Modal -->
    <div id="bookingModal"
        class="booking-modal-scroll fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden justify-center"
        onclick="if(event.target === this) toggleModal(false)">
        <div
            class="booking-modal-card bg-brand-cardDark border border-brand-gold/40 max-w-md w-full relative shadow-2xl">
            <button type="button" onclick="toggleModal(false)" aria-label="Close modal"
                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 text-neutral-300 hover:text-white flex items-center justify-center transition z-10">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>

            <div class="text-center mb-3.5 pr-6">
                <div
                    class="booking-modal-header-icon w-10 h-10 rounded-full bg-brand-gold/20 border border-brand-gold/40 flex items-center justify-center mx-auto text-brand-gold text-base mb-2">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <h3 class="booking-modal-title font-serif text-lg sm:text-2xl text-white font-bold leading-tight">
                    Connect With
                    {{ $siteSettings?->brand_name ?? 'Infinity' }} Studios
                </h3>
                <p class="text-neutral-400 text-[11px] mt-0.5 leading-snug">Claim
                    <span class="text-brand-goldLight font-semibold">{{ $siteSettings?->discount_percent ?? '20%' }}
                        OFF</span>
                    + <span class="text-brand-goldLight font-semibold">{{ $siteSettings?->referral_percent ?? '5%' }}
                        referral</span> reward.
                </p>
            </div>

            <form method="POST" action="{{ route('bookings.store') }}" class="space-y-2.5 text-left">
                @csrf
                <div class="booking-modal-grid-2 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-neutral-400 mb-1">Your Name
                            *</label>
                        <input type="text" name="client_name" required placeholder="Full Name"
                            class="w-full px-3 py-2 rounded-xl bg-brand-cardDeep border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-neutral-400 mb-1">Phone / WhatsApp
                            *</label>
                        <input type="text" name="phone" required placeholder="+91 98XXXXXXXX"
                            class="w-full px-3 py-2 rounded-xl bg-brand-cardDeep border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div class="booking-modal-grid-2 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-neutral-400 mb-1">Event
                            Type</label>
                        <select name="event_type"
                            class="w-full px-3 py-2 rounded-xl bg-brand-cardDeep border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                            <option value="Wedding Cinematography & Photography">Wedding Coverage</option>
                            <option value="Pre-Wedding Story">Pre-Wedding Story</option>
                            <option value="Engagement & Celebration">Engagement & Celebration</option>
                            <option value="Birthday / Special Event">Birthday / Special Event</option>
                            <option value="Maternity & Baby Shoot">Maternity & Baby Shoot</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-neutral-400 mb-1">Event
                            Date</label>
                        <input type="date" name="event_date"
                            class="w-full px-3 py-2 rounded-xl bg-brand-cardDeep border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div class="booking-modal-grid-2 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-neutral-400 mb-1">City /
                            Venue</label>
                        <input type="text" name="location" placeholder="Delhi NCR / Udaipur"
                            class="w-full px-3 py-2 rounded-xl bg-brand-cardDeep border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-neutral-400 mb-1">Referral
                            (Optional)</label>
                        <input type="text" name="referral_code" placeholder="For 5% reward"
                            class="w-full px-3 py-2 rounded-xl bg-brand-cardDeep border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] uppercase tracking-wider text-neutral-400 mb-1">Notes</label>
                    <textarea name="message" rows="2" placeholder="Functions or package preference..."
                        class="w-full px-3 py-1.5 rounded-xl bg-brand-cardDeep border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white"></textarea>
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl layout-gold-btn-gradient text-black font-bold text-xs uppercase tracking-wider shadow-lg hover:scale-[1.01] transition flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-paper-plane shrink-0"></i>
                    <span>Submit Date Lock Request</span>
                </button>
            </form>

            <div class="booking-modal-actions grid grid-cols-2 gap-2 mt-3 pt-3 border-t border-white/10">
                <a href="https://wa.me/{{ $whatsappDigits }}?text=Hello%20Infinity%20Studios%20Lush,%20I%20want%20to%20book%20dates"
                    target="_blank"
                    class="py-2 px-3 rounded-xl bg-[#25D366]/15 border border-[#25D366]/40 text-[#25D366] font-semibold text-[11px] uppercase tracking-wider flex items-center justify-center gap-1.5 hover:bg-[#25D366]/25 transition">
                    <i class="fa-brands fa-whatsapp text-sm shrink-0"></i>
                    <span>WhatsApp</span>
                </a>
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                    class="py-2 px-3 rounded-xl bg-neutral-800 border border-white/10 text-white font-semibold text-[11px] uppercase tracking-wider flex items-center justify-center gap-1.5 hover:bg-neutral-700 transition">
                    <i class="fa-solid fa-phone text-brand-gold text-xs shrink-0"></i>
                    <span>Call Now</span>
                </a>
            </div>

            <p class="text-[10px] text-neutral-500 text-center mt-2.5 leading-tight">
                {{ $siteSettings?->working_hours ?? 'Available 7 days a week: 10:00 AM - 9:00 PM IST' }}
            </p>
        </div>
    </div>

    <!-- Photo Zoom Lightbox Modal -->
    <div id="photoModal"
        class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden items-center justify-center p-3 sm:p-6"
        onclick="closePhotoModal(event)">
        <div class="relative max-w-4xl max-h-[90vh] bg-brand-cardDeep border border-brand-gold/40 rounded-2xl overflow-hidden shadow-2xl flex flex-col"
            onclick="event.stopPropagation()">
            <button onclick="closePhotoModal(event)"
                class="absolute top-3 right-3 text-white/80 hover:text-white z-10 w-9 h-9 rounded-full bg-black/60 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
            <div class="overflow-hidden flex items-center justify-center bg-black max-h-[75vh]">
                <img id="photoModalImg" src="" alt="Zoomed Photo" class="max-h-[75vh] w-auto max-w-full object-contain">
            </div>
            <div class="p-4 sm:p-5 bg-brand-cardDeep border-t border-white/10 flex justify-between items-center">
                <div>
                    <span id="photoModalCategory"
                        class="text-[10px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block"></span>
                    <h3 id="photoModalTitle" class="font-serif text-sm sm:text-xl text-white font-bold"></h3>
                </div>
                <button onclick="toggleModal(true); closePhotoModal(event);"
                    class="layout-gold-btn-gradient text-black font-semibold text-[10px] sm:text-xs uppercase tracking-wider px-4 py-2 rounded-full shadow transition hover:scale-105">
                    Book Similar
                </button>
            </div>
        </div>
    </div>

    <!-- In-Page Film Preview Modal -->
    <div id="videoModal"
        class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden items-center justify-center p-3 sm:p-4"
        onclick="if(event.target === this) closeVideoModal()">
        <div
            class="relative w-full max-w-4xl bg-brand-cardDark border border-brand-gold/40 rounded-xl sm:rounded-2xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-4 py-2.5 bg-black/80 border-b border-white/10">
                <span class="text-[11px] uppercase tracking-widest text-brand-gold font-semibold">
                    <i class="fa-solid fa-film mr-1.5"></i> Studio Film Preview
                </span>
                <button type="button" onclick="closeVideoModal()" aria-label="Close video"
                    class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-neutral-300 hover:text-white flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="relative aspect-video w-full bg-black">
                <iframe id="videoIframe" class="w-full h-full" src="" title="Film Video Player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Common JavaScript Handlers -->
    <script>
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIcon = document.getElementById('menuIcon');

        function toggleMobileNav() {
            mobileMenu.classList.toggle('hidden');
            if (mobileMenu.classList.contains('hidden')) {
                menuIcon.classList.remove('fa-xmark');
                menuIcon.classList.add('fa-bars');
            } else {
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-xmark');
            }
        }
        mobileBtn.addEventListener('click', toggleMobileNav);

        function toggleMobileServices() {
            const submenu = document.getElementById('mobileServicesSubmenu');
            const chevron = document.getElementById('mobileServicesChevron');
            submenu.classList.toggle('hidden');
            chevron.classList.toggle('rotate-180');
        }

        function toggleQuickOptions() {
            const popup = document.getElementById('quickPopup');
            popup.classList.toggle('hidden');
        }

        function toggleModal(show) {
            const modal = document.getElementById('bookingModal');
            if (show) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.scrollTop = 0;
                document.body.classList.add('overflow-hidden');
            } else {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        function openPhotoModal(src, title, category) {
            const modal = document.getElementById('photoModal');
            const img = document.getElementById('photoModalImg');
            const titleEl = document.getElementById('photoModalTitle');
            const catEl = document.getElementById('photoModalCategory');

            img.src = src;
            titleEl.textContent = title;
            catEl.textContent = category;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePhotoModal(event) {
            if (event) event.stopPropagation();
            const modal = document.getElementById('photoModal');
            const img = document.getElementById('photoModalImg');
            img.src = '';
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        function extractYouTubeId(input) {
            if (!input) return '';
            const str = String(input).trim();
            if (/^[a-zA-Z0-9_-]{11}$/.test(str)) return str;
            const match = str.match(/(?:youtube\.com\/(?:watch\?.*v=|embed\/|v\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
            return match ? match[1] : str;
        }

        function openVideoModal(videoIdOrUrl) {
            const modal = document.getElementById('videoModal');
            const iframe = document.getElementById('videoIframe');
            const cleanId = extractYouTubeId(videoIdOrUrl);

            if (!cleanId) return;

            iframe.src = `https://www.youtube-nocookie.com/embed/${cleanId}?autoplay=1&rel=0&modestbranding=1`;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeVideoModal() {
            const modal = document.getElementById('videoModal');
            const iframe = document.getElementById('videoIframe');
            iframe.src = '';
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closePhotoModal();
                closeVideoModal();
                toggleModal(false);
            }
        });
    </script>

    @stack('scripts')
</body>

</html>