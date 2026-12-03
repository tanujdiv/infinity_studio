@extends('layouts.admin')

@section('title', 'Hero Sliders | Admin')
@section('page_title', 'Hero Sliders Manager')
@section('page_subtitle', 'Add or update home banner slides—slider auto-adapts to active slide count')

@section('content')
    <div class="space-y-8">

        <!-- Add New Slider Form -->
        <div class="admin-card admin-card-gold">
            <h2 class="font-serif-luxury text-xl text-white font-bold mb-4">Add New Slider Slide</h2>
            <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Badge Text</label>
                        <input type="text" name="badge_text" placeholder="TIMELESS ROYAL CELEBRATIONS"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Heading
                            Prefix</label>
                        <input type="text" name="heading_prefix" placeholder="Every Emotion,"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Gold
                            Highlight</label>
                        <input type="text" name="heading_highlight" placeholder="Beautifully"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Heading
                            Suffix</label>
                        <input type="text" name="heading_suffix" placeholder="Preserved."
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Upload Image</label>
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-xs text-neutral-300 bg-brand-cardDark border border-white/15 rounded-xl p-1.5">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Or Image
                            Path</label>
                        <input type="text" name="image_path" placeholder="slider/image_1.png"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">CTA Button
                            Text</label>
                        <input type="text" name="cta_text" placeholder="VIEW PACKAGE"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Route</label>
                            <select name="cta_route"
                                class="w-full px-2.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                                <option value="services">services</option>
                                <option value="gallery">gallery</option>
                                <option value="films">films</option>
                                <option value="about">about</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Order</label>
                            <input type="number" name="sort_order" value="1" min="0"
                                class="w-full px-2.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Description</label>
                    <input type="text" name="description" placeholder="Short description for hero slide..."
                        class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-neutral-300 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-brand-gold">
                        <span>Active on Home Slider</span>
                    </label>
                    <button type="submit"
                        class="admin-gold-btn font-bold text-xs uppercase tracking-wider px-6 py-2.5 rounded-full shadow">
                        <i class="fa-solid fa-plus mr-1"></i> Add Slide
                    </button>
                </div>
            </form>
        </div>

        <!-- Existing Sliders List -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($sliders as $slide)
                <div class="admin-card space-y-3">
                    <div class="relative aspect-video rounded-xl overflow-hidden border border-white/10 bg-black">
                        <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->heading_highlight }}"
                            class="w-full h-full object-cover">
                        <span
                            class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $slide->is_active ? 'bg-emerald-500/80 text-black' : 'bg-neutral-700 text-white' }}">
                            {{ $slide->is_active ? 'Active' : 'Hidden' }}
                        </span>
                        <span
                            class="absolute top-2 right-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-black/75 text-brand-gold">
                            #{{ $slide->sort_order }}
                        </span>
                    </div>

                    <div>
                        <p class="text-[10px] uppercase tracking-widest text-brand-gold">{{ $slide->badge_text }}</p>
                        <h3 class="font-serif-luxury text-lg text-white font-bold">
                            {{ $slide->heading_prefix }} <span
                                class="text-brand-goldLight">{{ $slide->heading_highlight }}</span> {{ $slide->heading_suffix }}
                        </h3>
                        <p class="text-xs text-neutral-400 line-clamp-2 mt-1">{{ $slide->description }}</p>
                    </div>

                    <form method="POST" action="{{ route('admin.sliders.update', $slide) }}" enctype="multipart/form-data"
                        class="space-y-2 pt-2 border-t border-white/10">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="heading_highlight" value="{{ $slide->heading_highlight }}"
                                class="px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                            <input type="number" name="sort_order" value="{{ $slide->sort_order }}" min="0"
                                class="px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                        </div>
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-[11px] text-neutral-400 bg-brand-cardDark border border-white/15 rounded-lg p-1">
                        <div class="flex items-center justify-between pt-1">
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-neutral-300">
                                <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                                <span>Active</span>
                            </label>
                            <div class="flex items-center gap-2">
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-lg bg-brand-gold/20 hover:bg-brand-gold hover:text-black text-brand-goldLight text-[11px] font-semibold transition">
                                    Update
                                </button>
                            </div>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.sliders.destroy', $slide) }}"
                        onsubmit="return confirm('Delete this slider?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-300 text-[11px] font-semibold transition">
                            <i class="fa-solid fa-trash mr-1"></i> Delete Slide
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

    </div>
@endsection