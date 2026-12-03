@extends('layouts.admin')

@section('title', 'Services | Admin')
@section('page_title', 'Services Manager')
@section('page_subtitle', 'Add, edit, or reorder photography, cinema, album, and drone services')

@section('content')
    <div class="space-y-8">

        <!-- Add Service Form -->
        <div class="admin-card admin-card-gold">
            <h2 class="font-serif-luxury text-xl text-white font-bold mb-4">Add New Service</h2>
            <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data"
                class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Number Label</label>
                        <input type="text" name="number_label" placeholder="09"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Service Title
                            *</label>
                        <input type="text" name="title" required placeholder="Destination Portraits"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Subtitle</label>
                        <input type="text" name="subtitle" placeholder="09 • EXCLUSIVE EDITORIAL"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">FA Icon
                            Class</label>
                        <input type="text" name="icon" value="fa-solid fa-camera"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Upload Image</label>
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-xs text-neutral-300 bg-brand-cardDark border border-white/15 rounded-xl p-1.5">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Section
                            Theme</label>
                        <select name="theme_variant"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                            <option value="dark">Dark Luxury</option>
                            <option value="light">Light Contrast</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="9" min="0"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Description</label>
                    <textarea name="description" rows="2" placeholder="Detailed service description..."
                        class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white"></textarea>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Features (one per line
                        or comma separated)</label>
                    <textarea name="features_text" rows="2" placeholder="4K Cinema Coverage, Candid Portraits, Album Design"
                        class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white"></textarea>
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-neutral-300">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Active</span>
                    </label>
                    <button type="submit"
                        class="admin-gold-btn font-bold text-xs uppercase tracking-wider px-6 py-2.5 rounded-full shadow">
                        <i class="fa-solid fa-plus mr-1"></i> Add Service
                    </button>
                </div>
            </form>
        </div>

        <!-- Services List -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($services as $service)
                <div class="admin-card space-y-3">
                    <div class="flex items-start gap-4">
                        <img src="{{ asset($service->image) }}" alt="{{ $service->title }}"
                            class="w-20 h-20 rounded-xl object-cover border border-white/10 shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] uppercase tracking-widest text-brand-gold font-bold">
                                    {{ $service->number_label }} • {{ strtoupper($service->theme_variant) }}
                                </span>
                                <span
                                    class="text-[10px] px-2 py-0.5 rounded-full {{ $service->is_active ? 'bg-emerald-500/20 text-emerald-300' : 'bg-neutral-700 text-neutral-300' }}">
                                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <h3 class="font-serif-luxury text-lg text-white font-bold truncate">{{ $service->title }}</h3>
                            <p class="text-xs text-neutral-400 line-clamp-2 mt-0.5">{{ $service->description }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data"
                        class="space-y-2 pt-2 border-t border-white/10">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <input type="text" name="title" value="{{ $service->title }}" required
                                class="sm:col-span-2 px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                            <input type="number" name="sort_order" value="{{ $service->sort_order }}" min="0"
                                class="px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                        </div>
                        <textarea name="description" rows="2"
                            class="w-full px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">{{ $service->description }}</textarea>
                        <input type="file" name="image_file" accept="image/*"
                            class="w-full text-[11px] text-neutral-400 bg-brand-cardDark border border-white/15 rounded-lg p-1">
                        <div class="flex items-center justify-between pt-1">
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-neutral-300">
                                <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}>
                                <span>Active</span>
                            </label>
                            <button type="submit"
                                class="px-3.5 py-1.5 rounded-lg bg-brand-gold/20 hover:bg-brand-gold hover:text-black text-brand-goldLight text-[11px] font-semibold transition">
                                Update Service
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                        onsubmit="return confirm('Delete this service?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-300 text-[11px] font-semibold transition">
                            <i class="fa-solid fa-trash mr-1"></i> Delete Service
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

    </div>
@endsection