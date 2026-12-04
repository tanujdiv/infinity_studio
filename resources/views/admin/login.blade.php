<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | {{ $siteSettings?->brand_name ?? 'Infinity' }} {{ $siteSettings?->brand_subname ?? 'Studios Lush' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            gold: '#D4A359',
                            goldLight: '#ECC880',
                            goldDark: '#9A6D2C',
                            dark: '#080808',
                            cardDark: '#121212',
                            cardDeep: '#161616'
                        }
                    },
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['"Montserrat"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .gold-btn-gradient {
            background: linear-gradient(135deg, #ECC880 0%, #D4A359 60%, #9A6D2C 100%);
        }

        .gold-btn-gradient:hover {
            background: linear-gradient(135deg, #F6E3B4 0%, #ECC880 60%, #D4A359 100%);
        }
    </style>
</head>

<body
    class="bg-brand-dark text-neutral-300 font-sans antialiased min-h-screen flex items-center justify-center p-4 selection:bg-brand-gold selection:text-black">

    @php
        $configuredLogo = ltrim((string) ($siteSettings?->logo ?? 'logo/logo infinity studio lush.png'), '/');
        $resolvedLogoPath = $configuredLogo;

        if (!is_file(public_path($resolvedLogoPath))) {
            $fallbackLogo = 'logo/logo infinity studio lush.png';
            if (is_file(public_path($fallbackLogo))) {
                $resolvedLogoPath = $fallbackLogo;
            } else {
                $logoFiles = glob(public_path('logo/*.*')) ?: [];
                if (!empty($logoFiles)) {
                    $resolvedLogoPath = 'logo/' . basename($logoFiles[0]);
                }
            }
        }

        $hasLogo = is_file(public_path($resolvedLogoPath));
        $logoUrl = asset($resolvedLogoPath) . ($hasLogo ? '?v=' . filemtime(public_path($resolvedLogoPath)) : '');
    @endphp

    <div class="w-full max-w-md bg-brand-cardDeep border border-brand-gold/40 rounded-3xl p-6 sm:p-10 shadow-2xl">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center group">
                @if ($hasLogo)
                    <img src="{{ $logoUrl }}" alt="{{ $siteSettings?->brand_name ?? 'Infinity' }} {{ $siteSettings?->brand_subname ?? 'Studios Lush' }}"
                        class="h-16 w-auto object-contain mb-2 group-hover:scale-105 transition">
                @else
                    <div class="w-16 h-16 rounded-2xl gold-btn-gradient text-black flex items-center justify-center font-serif text-2xl font-bold mb-2 shadow-lg">
                        IS
                    </div>
                @endif
                <span class="font-serif text-2xl tracking-[0.18em] text-white font-bold">{{ $siteSettings?->brand_name ?? 'INFINITY' }}</span>
                <span class="text-[10px] tracking-[0.35em] text-brand-gold font-semibold uppercase">{{ $siteSettings?->brand_subname ?? 'Studios Lush' }}</span>
            </a>
            <p class="text-xs uppercase tracking-widest text-neutral-400 mt-4">Admin Portal Sign In</p>
        </div>

        @if (session('status'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-500/15 border border-red-500/40 text-red-300 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs uppercase tracking-wider text-neutral-300 mb-2">Email
                    Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-brand-gold text-xs">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="admin@infinitystudioslush.com"
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-sm text-white placeholder-neutral-500">
                </div>
            </div>

            <div>
                <label for="password"
                    class="block text-xs uppercase tracking-wider text-neutral-300 mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-brand-gold text-xs">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input id="password" type="password" name="password" required placeholder="••••••••••••"
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-sm text-white placeholder-neutral-500">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center space-x-2 text-neutral-400 cursor-pointer">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                        class="rounded border-white/20 bg-brand-cardDark text-brand-gold focus:ring-brand-gold">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('home') }}" class="text-brand-gold hover:text-brand-goldLight transition">
                    ← Back to Website
                </a>
            </div>

            <button type="submit"
                class="w-full gold-btn-gradient text-black font-bold text-xs uppercase tracking-widest py-3.5 rounded-full shadow-lg shadow-brand-gold/20 hover:scale-[1.02] transition transform">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Sign In to Admin Panel
            </button>
        </form>
    </div>

</body>

</html>