<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel | Infinity Studios Lush')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --gold: #D4A359;
            --gold-light: #ECC880;
            --gold-lighter: #F6E3B4;
            --gold-dark: #9A6D2C;
            --bg-dark: #080808;
            --card-dark: #121212;
            --card-deep: #161616;
            --border-subtle: rgba(255, 255, 255, 0.1);
            --border-gold: rgba(212, 163, 89, 0.32);
        }

        body {
            background-color: var(--bg-dark);
            color: #d4d4d4;
            font-family: "Montserrat", sans-serif;
            overflow-x: hidden;
        }

        .font-serif-luxury {
            font-family: "Cormorant Garamond", serif;
        }

        .admin-gold-text {
            background: linear-gradient(135deg, #F6E3B4 0%, #D4A359 50%, #9A6D2C 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .admin-gold-btn {
            background: linear-gradient(135deg, #ECC880 0%, #D4A359 60%, #9A6D2C 100%);
            color: #000000;
        }

        .admin-gold-btn:hover {
            background: linear-gradient(135deg, #F6E3B4 0%, #ECC880 60%, #D4A359 100%);
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background-color: var(--bg-dark);
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 50;
            width: 260px;
            height: 100dvh;
            background-color: var(--card-deep);
            border-right: 1px solid var(--border-gold);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            transform: translateX(-100%);
            transition: transform 0.28s ease;
        }

        .admin-sidebar.is-open {
            transform: translateX(0);
        }

        .admin-sidebar-top {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-sidebar-nav {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: rgba(212, 163, 89, 0.45) rgba(255, 255, 255, 0.03);
        }

        .admin-sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }

        .admin-sidebar-nav::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 9999px;
        }

        .admin-sidebar-nav::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, rgba(236, 200, 128, 0.65) 0%, rgba(154, 109, 44, 0.65) 100%);
            border-radius: 9999px;
        }

        .admin-sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #F6E3B4 0%, #D4A359 100%);
        }

        .admin-sidebar-footer {
            flex-shrink: 0;
        }

        .admin-overlay {
            position: fixed;
            inset: 0;
            z-index: 40;
            background: rgba(0, 0, 0, 0.75);
            display: none;
        }

        .admin-overlay.is-open {
            display: block;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            min-height: 76px;
            background-color: rgba(8, 8, 8, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .admin-content {
            flex: 1;
            padding: 18px 16px 48px;
        }

        .admin-card {
            background-color: var(--card-deep);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
        }

        .admin-card-gold {
            border-color: var(--border-gold);
        }

        /* Media Queries */
        @media (min-width: 640px) {
            .admin-topbar {
                padding: 14px 24px;
            }

            .admin-content {
                padding: 24px 24px 56px;
            }

            .admin-card {
                padding: 22px;
            }
        }

        @media (min-width: 1024px) {
            .admin-sidebar {
                position: sticky;
                top: 0;
                transform: translateX(0);
                flex-shrink: 0;
            }

            .admin-overlay,
            .admin-mobile-toggle,
            .admin-sidebar-close {
                display: none !important;
            }

            .admin-topbar {
                padding: 14px 32px;
            }

            .admin-content {
                padding: 28px 32px 64px;
            }
        }

        @media (max-width: 480px) {
            .admin-topbar-title {
                font-size: 1.1rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="antialiased selection:bg-brand-gold selection:text-black">

    @php
        /** @var \App\Models\User|null $currentAdminUser */
        $currentAdminUser = auth()->user();
        $rawLogo = $siteSettings?->logo ?? 'logo/logo infinity studio lush.png';
        $logoPath = public_path($rawLogo);
        $hasLogoFile = is_file($logoPath);
        $logoUrl = asset($rawLogo);
    @endphp

    <div class="admin-shell">

        <!-- Mobile Overlay -->
        <div id="adminSidebarOverlay" class="admin-overlay" onclick="toggleAdminSidebar(false)"></div>

        <!-- Sidebar -->
        <aside id="adminSidebar" class="admin-sidebar">
            <div class="admin-sidebar-top">
                <div class="h-20 px-5 border-b border-white/10 flex items-center justify-between shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                        @if ($hasLogoFile)
                            <img src="{{ $logoUrl }}" alt="Infinity Studios Lush"
                                class="h-11 w-auto object-contain shrink-0">
                        @else
                            <div
                                class="w-10 h-10 rounded-xl admin-gold-btn flex items-center justify-center font-serif-luxury font-bold text-lg shrink-0">
                                IS
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span
                                class="font-serif-luxury text-lg tracking-[0.16em] text-white font-bold block leading-none truncate">
                                {{ $siteSettings?->brand_name ?? 'INFINITY' }}
                            </span>
                            <span
                                class="text-[9px] tracking-[0.28em] text-brand-gold font-semibold uppercase block mt-1 truncate">
                                Admin Studio
                            </span>
                        </div>
                    </a>

                    <button type="button" onclick="toggleAdminSidebar(false)"
                        class="admin-sidebar-close text-neutral-400 hover:text-white p-1.5" aria-label="Close Sidebar">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <nav class="admin-sidebar-nav p-3.5 space-y-1 text-xs uppercase tracking-wider font-medium">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'admin-gold-btn font-bold shadow-md' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-chart-line w-4 text-center"></i>
                        <span>Dashboard & Graphs</span>
                    </a>

                    <p class="px-3.5 pt-3 pb-1 text-[10px] tracking-[0.22em] text-neutral-500 font-semibold">Content
                        Modules</p>

                    <a href="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : '#' }}"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bookings.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-calendar-check w-4 text-center"></i>
                            <span>Bookings</span>
                        </span>
                        <span
                            class="text-[10px] px-2 py-0.5 rounded-full bg-brand-gold/20 text-brand-goldLight font-bold">
                            {{ \App\Models\Booking::where('status', 'new')->count() }}
                        </span>
                    </a>

                    <a href="{{ Route::has('admin.sliders.index') ? route('admin.sliders.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.sliders.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-sliders w-4 text-center"></i>
                        <span>Hero Sliders</span>
                    </a>

                    <a href="{{ Route::has('admin.about.edit') ? route('admin.about.edit') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.about.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-circle-info w-4 text-center"></i>
                        <span>About Page</span>
                    </a>

                    <a href="{{ Route::has('admin.services.index') ? route('admin.services.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.services.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-camera-retro w-4 text-center"></i>
                        <span>Services</span>
                    </a>

                    <a href="{{ Route::has('admin.galleries.index') ? route('admin.galleries.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.galleries.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-images w-4 text-center"></i>
                        <span>Photo Gallery</span>
                    </a>

                    <a href="{{ Route::has('admin.films.index') ? route('admin.films.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.films.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-film w-4 text-center"></i>
                        <span>Cinematic Films</span>
                    </a>

                    <a href="{{ Route::has('admin.reviews.index') ? route('admin.reviews.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reviews.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-star w-4 text-center"></i>
                        <span>Client Reviews</span>
                    </a>

                    <p class="px-3.5 pt-3 pb-1 text-[10px] tracking-[0.22em] text-neutral-500 font-semibold">Studio
                        Settings</p>

                    <a href="{{ Route::has('admin.settings.edit') ? route('admin.settings.edit') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-gear w-4 text-center"></i>
                        <span>Logo & Settings</span>
                    </a>

                    @if ($currentAdminUser?->isAdmin() && Route::has('admin.team.index'))
                        <a href="{{ route('admin.team.index') }}"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.team.*') ? 'admin-gold-btn font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                            <i class="fa-solid fa-user-shield w-4 text-center"></i>
                            <span>Team & OTP</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="admin-sidebar-footer p-3.5 border-t border-white/10 bg-brand-cardDeep space-y-2">
                <a href="{{ route('home') }}" target="_blank"
                    class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl border border-brand-gold/40 text-brand-goldLight hover:bg-brand-gold hover:text-black text-[11px] font-semibold uppercase tracking-wider transition">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>View Live Site</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-red-300 text-[11px] font-semibold uppercase tracking-wider transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="admin-main">
            <header class="admin-topbar">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleAdminSidebar(true)"
                        class="admin-mobile-toggle w-10 h-10 rounded-xl bg-brand-cardDeep border border-brand-gold/30 text-brand-gold flex items-center justify-center shrink-0"
                        aria-label="Open Menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h1
                            class="admin-topbar-title font-serif-luxury text-2xl text-white font-bold tracking-wide truncate">
                            @yield('page_title', 'Dashboard Overview')
                        </h1>
                        <p class="text-[11px] text-neutral-400 hidden sm:block truncate">
                            @yield('page_subtitle', 'Infinity Studios Lush — Command & Analytics Center')
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-semibold text-white">{{ $currentAdminUser?->name ?? 'User' }}</p>
                        <p class="text-[10px] text-brand-gold uppercase tracking-widest">
                            {{ $currentAdminUser?->isAdmin() ? 'Administrator' : 'Manager' }}
                        </p>
                    </div>
                    <div
                        class="w-10 h-10 rounded-full bg-brand-gold/20 border border-brand-gold/50 text-brand-gold flex items-center justify-center font-serif-luxury font-bold text-lg">
                        {{ strtoupper(substr($currentAdminUser?->name ?? 'U', 0, 1)) }}
                    </div>
                </div>
            </header>

            <div class="admin-content">
                @if (session('success'))
                    <div
                        class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs flex items-center justify-between gap-3">
                        <span><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()"
                            class="text-emerald-200 hover:text-white">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-5 px-4 py-3 rounded-xl bg-red-500/15 border border-red-500/40 text-red-300 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p><i class="fa-solid fa-circle-exclamation mr-1.5"></i>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

    </div>

    <script>
        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminSidebarOverlay');
            if (!sidebar || !overlay) return;

            if (open) {
                sidebar.classList.add('is-open');
                overlay.classList.add('is-open');
            } else {
                sidebar.classList.remove('is-open');
                overlay.classList.remove('is-open');
            }
        }

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                toggleAdminSidebar(false);
            }
        });
    </script>

    @stack('scripts')
</body>

</html>