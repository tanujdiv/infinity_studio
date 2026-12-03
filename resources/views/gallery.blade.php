@extends('layouts.app')

@section('title', 'Photo Gallery | Infinity Studios Lush')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
@endpush

@section('content')
    <div id="gallery-content">

        <!-- Page Header & Category Filter Block -->
        <section id="gallery-content-header-section"
            class="gallery-content-header-block relative py-14 sm:py-20 bg-gradient-to-b from-black via-[#141009] to-brand-dark border-b border-brand-gold/20 text-center">
            <div id="gallery-content-header-inner" class="max-w-4xl mx-auto px-4">
                <span
                    class="inline-block text-brand-gold uppercase text-[10px] sm:text-xs tracking-[0.3em] font-semibold mb-2 border border-brand-gold/30 px-3.5 py-1 rounded-full bg-black/50">
                    Visual Anthology
                </span>
                <h1 class="font-serif text-3xl sm:text-6xl text-white font-bold tracking-tight mt-2">
                    Moments <span class="gallery-content-gold-text">Eternalized</span>
                </h1>
                <div class="w-16 h-1 bg-brand-gold mx-auto mt-4 rounded-full"></div>
                <p class="text-neutral-400 text-xs sm:text-base mt-4 max-w-2xl mx-auto leading-relaxed">
                    Browse our complete continuous collection of royal wedding rituals, destination pre-weddings, energetic
                    party celebrations, and heirloom portraits.
                </p>

                <!-- Category Filter Tabs -->
                <div id="gallery-content-filter-tabs" class="flex flex-wrap justify-center gap-2 sm:gap-3 mt-8">
                    <button onclick="filterGallery('all', this)"
                        class="gallery-content-filter-btn active text-[10px] sm:text-xs uppercase tracking-widest px-4 sm:px-6 py-2 sm:py-2.5 rounded-full border border-brand-gold/40 text-neutral-300 transition duration-300">
                        All Works
                    </button>
                    <button onclick="filterGallery('wedding', this)"
                        class="gallery-content-filter-btn text-[10px] sm:text-xs uppercase tracking-widest px-4 sm:px-6 py-2 sm:py-2.5 rounded-full border border-brand-gold/40 text-neutral-300 transition duration-300 hover:border-brand-gold hover:text-white">
                        Weddings
                    </button>
                    <button onclick="filterGallery('pre-wedding', this)"
                        class="gallery-content-filter-btn text-[10px] sm:text-xs uppercase tracking-widest px-4 sm:px-6 py-2 sm:py-2.5 rounded-full border border-brand-gold/40 text-neutral-300 transition duration-300 hover:border-brand-gold hover:text-white">
                        Pre-Wedding
                    </button>
                    <button onclick="filterGallery('parties', this)"
                        class="gallery-content-filter-btn text-[10px] sm:text-xs uppercase tracking-widest px-4 sm:px-6 py-2 sm:py-2.5 rounded-full border border-brand-gold/40 text-neutral-300 transition duration-300 hover:border-brand-gold hover:text-white">
                        Parties & Galas
                    </button>
                    <button onclick="filterGallery('details', this)"
                        class="gallery-content-filter-btn text-[10px] sm:text-xs uppercase tracking-widest px-4 sm:px-6 py-2 sm:py-2.5 rounded-full border border-brand-gold/40 text-neutral-300 transition duration-300 hover:border-brand-gold hover:text-white">
                        Details & Decor
                    </button>
                </div>
            </div>
        </section>

        <!-- COMPLETE UNBROKEN GALLERY BLOCK -->
            <section id="gallery-content-grid-section" class="gallery-content-grid-block py-12 sm:py-20 bg-brand-dark relative">
                <div class="max-w-[1400px] mx-auto px-5 sm:px-10 lg:px-16">

                    <div id="galleryContainer" class="gallery-content-masonry-grid">
                        @foreach ($galleries as $photo)
                            @php $imgUrl = asset($photo->image_path); @endphp
                            <div class="gallery-content-masonry-card group relative overflow-hidden rounded-xl border border-white/10 bg-brand-cardDark cursor-pointer"
                                data-category="{{ $photo->category }}"
                                onclick="openPhotoModal('{{ $imgUrl }}', '{{ addslashes($photo->title) }}', '{{ addslashes($photo->category_label ?? ucfirst($photo->category)) }}')">
                                <img src="{{ $imgUrl }}" alt="{{ $photo->alt_text ?? $photo->title }}"
                                    class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3 sm:p-4">
                                    <div class="flex justify-end">
                                        <span
                                            class="w-7 h-7 rounded-full bg-brand-gold/30 backdrop-blur-sm border border-brand-gold/60 text-brand-gold flex items-center justify-center text-xs">
                                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <span
                                            class="text-[9px] sm:text-xs uppercase tracking-widest text-brand-gold font-semibold block mb-0.5">{{ $photo->category_label ?? ucfirst($photo->category) }}</span>
                                        <h4 class="font-serif text-xs sm:text-base text-white font-bold leading-tight">{{ $photo->title }}</h4>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </section>

            <!-- EYE-BREAK SECTION BLOCK -->
            <section id="gallery-content-eyebreak-section"
                class="gallery-content-eyebreak-block py-14 sm:py-24 bg-[#F8F9FA] relative border-y border-neutral-300">
                <div class="max-w-6xl mx-auto px-4 sm:px-8">

                    <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
                        <span
                            class="text-brand-goldDark text-[10px] sm:text-xs uppercase tracking-[0.25em] font-bold block">Behind
                            The Art</span>
                        <h2 class="font-serif text-2xl sm:text-4xl text-neutral-900 font-bold mt-1">Light, Emotion & Legacy</h2>
                        <div class="w-12 h-1 bg-brand-gold mx-auto mt-2 rounded-full"></div>
                        <p class="text-neutral-600 text-xs sm:text-sm mt-3 leading-relaxed">
                            Every still in our gallery is treated as a fine-art canvas, balanced for lifelike skin tones,
                            authentic ambient shadows, and heirloom permanence.
                        </p>
                    </div>

                    <div id="gallery-content-pillars-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                        <div class="gallery-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 rounded-xl p-4 sm:p-6 shadow-lg">
                            <span class="text-brand-gold text-lg mb-2 block"><i class="fa-solid fa-palette"></i></span>
                            <h4 class="font-serif text-sm sm:text-lg text-white font-bold">Artistic Direction</h4>
                            <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-1.5 leading-relaxed font-light">
                                Moodboards and lighting tailored to your ceremony aesthetic.
                            </p>
                        </div>

                        <div class="gallery-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 rounded-xl p-4 sm:p-6 shadow-lg">
                            <span class="text-brand-gold text-lg mb-2 block"><i class="fa-solid fa-camera"></i></span>
                            <h4 class="font-serif text-sm sm:text-lg text-white font-bold">4K Cinema Glass</h4>
                            <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-1.5 leading-relaxed font-light">
                                Shot with high-end prime lenses for organic depth and bokeh.
                            </p>
                        </div>

                        <div class="gallery-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 rounded-xl p-4 sm:p-6 shadow-lg">
                            <span class="text-brand-gold text-lg mb-2 block"><i class="fa-solid fa-heart-pulse"></i></span>
                            <h4 class="font-serif text-sm sm:text-lg text-white font-bold">Unfiltered Soul</h4>
                            <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-1.5 leading-relaxed font-light">
                                Raw candid reactions captured without awkward directions.
                            </p>
                        </div>

                        <div class="gallery-content-pillar-card bg-brand-cardDeep border border-brand-gold/30 rounded-xl p-4 sm:p-6 shadow-lg">
                            <span class="text-brand-gold text-lg mb-2 block"><i class="fa-solid fa-gem"></i></span>
                            <h4 class="font-serif text-sm sm:text-lg text-white font-bold">Italian Leather</h4>
                            <p class="text-[#E5E0D8] text-[11px] sm:text-xs mt-1.5 leading-relaxed font-light">
                                Hand-bound archival albums designed to last for lifetimes.
                            </p>
                        </div>
                    </div>

                    <div id="gallery-content-cta-box" class="text-center mt-10">
                        <button onclick="toggleModal(true)"
                            class="gallery-content-gold-btn text-black font-semibold text-xs sm:text-sm uppercase tracking-wider px-8 py-3.5 rounded-full shadow-lg hover:scale-105 transition transform">
                            <i class="fa-solid fa-calendar-check mr-2"></i> Plan Your Shoot With Us
                        </button>
                    </div>

                </div>
            </section>

        </div>
@endsection

@push('scripts')
    <script>
        function filterGallery(category, clickedBtn) {
            const items = document.querySelectorAll('#gallery-content .gallery-content-masonry-card');
            const buttons = document.querySelectorAll('#gallery-content .gallery-content-filter-btn');

            buttons.forEach(btn => btn.classList.remove('active'));
            if (clickedBtn) {
                clickedBtn.classList.add('active');
            }

            items.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.classList.remove('hidden-item');
                } else {
                    item.classList.add('hidden-item');
                }
            });
        }
    </script>
@endpush