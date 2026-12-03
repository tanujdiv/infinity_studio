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
        .admin-gold-text {
            background: linear-gradient(135deg, #F6E3B4 0%, #D4A359 50%, #9A6D2C 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .admin-gold-btn {
            background: linear-gradient(135deg, #ECC880 0%, #D4A359 60%, #9A6D2C 100%);
        }

        .admin-gold-btn:hover {
            background: linear-gradient(135deg, #F6E3B4 0%, #ECC880 60%, #D4A359 100%);
        }
    </style>

    @stack('styles')
</head>

<body class="bg-brand-dark text-neutral-300 font-sans antialiased selection:bg-brand-gold selection:text-black">

    @php
        $logoPath = $siteSettings?->logo ?? 'logo/logo infinity studio lush.png';
        $logoUrl = asset($logoPath);
    @endphp

    <div class="min-h-screen flex">

        <!-- Mobile Sidebar Backdrop -->
        <div id="adminSidebarOverlay" onclick="toggleAdminSidebar(false)"
            class="fixed inset-0 z-40 bg-black/75 backdrop-blur-xs hidden lg:hidden"></div>

        <!-- Left Sidebar -->
        <aside id="adminSidebar"
            class="fixed lg:sticky top-0 left-0 z-50 h-screen w-68 bg-brand-cardDeep border-r border-brand-gold/25 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

            <div>
                <!-- Brand Header -->
                <div class="h-20 px-5 border-b border-white/10 flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                        <img src="{{ $logoUrl }}" alt="Logo" class="h-11 w-auto object-contain">
                        <div>
                            <span class="font-serif text-lg tracking-[0.18em] text-white font-bold block leading-none">
                                {{ $siteSettings?->brand_name ?? 'INFINITY' }}
                            </span>
                            <span
                                class="text-[9px] tracking-[0.3em] text-brand-gold font-semibold uppercase block mt-1">
                                Admin Studio
                            </span>
                        </div>
                    </a>
                    <button onclick="toggleAdminSidebar(false)" class="lg:hidden text-neutral-400 hover:text-white">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <nav
                    class="p-4 space-y-1.5 text-xs uppercase tracking-wider font-medium overflow-y-auto max-h-[calc(100vh-11rem)]">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'admin-gold-btn text-black font-bold shadow-lg shadow-brand-gold/20' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-chart-line w-4 text-center"></i>
                        <span>Dashboard & Graphs</span>
                    </a>

                    <p class="px-3.5 pt-3 pb-1 text-[10px] tracking-[0.25em] text-neutral-500 font-semibold">Content
                        Modules</p>

                    <a href="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : '#' }}"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bookings.*') ? 'admin-gold-btn text-black font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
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
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.sliders.*') ? 'admin-gold-btn text-black font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-sliders w-4 text-center"></i>
                        <span>Hero Sliders</span>
                    </a>

                    <a href="{{ Route::has('admin.services.index') ? route('admin.services.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.services.*') ? 'admin-gold-btn text-black font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-camera-retro w-4 text-center"></i>
                        <span>Services</span>
                    </a>

                    <a href="{{ Route::has('admin.galleries.index') ? route('admin.galleries.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.galleries.*') ? 'admin-gold-btn text-black font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-images w-4 text-center"></i>
                        <span>Photo Gallery</span>
                    </a>

                    <a href="{{ Route::has('admin.films.index') ? route('admin.films.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.films.*') ? 'admin-gold-btn text-black font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-film w-4 text-center"></i>
                        <span>Cinematic Films</span>
                    </a>

                    <a href="{{ Route::has('admin.reviews.index') ? route('admin.reviews.index') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reviews.*') ? 'admin-gold-btn text-black font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-star w-4 text-center"></i>
                        <span>Client Reviews</span>
                    </a>

                    <p class="px-3.5 pt-3 pb-1 text-[10px] tracking-[0.25em] text-neutral-500 font-semibold">Studio
                        Configuration</p>

                    <a href="{{ Route::has('admin.settings.edit') ? route('admin.settings.edit') : '#' }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'admin-gold-btn text-black font-bold' : 'text-neutral-300 hover:bg-white/5 hover:text-brand-gold' }}">
                        <i class="fa-solid fa-gear w-4 text-center"></i>
                        <span>Logo & Site Settings</span>
                    </a>
                </nav>
            </div>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-white/10 space-y-2">
                <a href="{{ route('home') }}" target="_blank"
                    class="w-full flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-brand-gold/40 text-brand-goldLight hover:bg-brand-gold hover:text-black text-[11px] font-semibold uppercase tracking-wider transition">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>View Live Site</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-red-300 text-[11px] font-semibold uppercase tracking-wider transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Header Bar -->
            <header
                class="sticky top-0 z-30 h-20 bg-black/90 backdrop-blur-md border-b border-white/10 px-4 sm:px-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button onclick="toggleAdminSidebar(true)"
                        class="lg:hidden w-10 h-10 rounded-xl bg-brand-cardDeep border border-white/10 text-brand-gold flex items-center justify-center">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="font-serif text-xl sm:text-2xl text-white font-bold tracking-wide">
                            @yield('page_title', 'Dashboard Overview')
                        </h1>
                        <p class="text-[11px] text-neutral-400 hidden sm:block">
                            @yield('page_subtitle', 'Infinity Studios Lush — Command & Analytics Center')
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-brand-gold uppercase tracking-widest">Administrator</p>
                    </div>
                    <div
                        class="w-10 h-10 rounded-full bg-brand-gold/20 border border-brand-gold/50 text-brand-gold flex items-center justify-center font-serif font-bold text-base">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-4 sm:px-8 pt-5">
                @if (session('success'))
                    <div
                        class="mb-4 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs flex items-center justify-between">
                        <span><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-emerald-200 hover:text-white"><i
                                class="fa-solid fa-xmark"></i></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-4 px-4 py-3 rounded-xl bg-red-500/15 border border-red-500/40 text-red-300 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p><i class="fa-solid fa-circle-exclamation mr-1.5"></i>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 px-4 sm:px-8 pb-12">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminSidebarOverlay');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
    </script>

    @stack('scripts')
</body>

</html>