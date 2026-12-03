@extends('layouts.admin')

@section('title', 'Photo Gallery | Admin')
@section('page_title', 'Photo Gallery Manager')
@section('page_subtitle', 'Upload portraits, assign categories, and toggle home showcase visibility')

@section('content')
    <div class="space-y-8">

        <!-- Add Photo Form -->
        <div class="admin-card admin-card-gold">
            <h2 class="font-serif-luxury text-xl text-white font-bold mb-4">Add Gallery Photo</h2>
            <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Photo Title *</label>
                        <input type="text" name="title" required placeholder="Royal Palace Bride"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Category *</label>
                        <select name="category" required
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                            <option value="wedding">wedding</option>
                            <option value="pre-wedding">pre-wedding</option>
                            <option value="parties">parties</option>
                            <option value="details">details</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Category Label</label>
                        <input type="text" name="category_label" placeholder="Royal Wedding"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="1" min="0"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Upload Image *</label>
                        <input type="file" name="image_file" accept="image/*" required
                            class="w-full text-xs text-neutral-300 bg-brand-cardDark border border-white/15 rounded-xl p-1.5">
                    </div>
                    <div class="flex items-end gap-5 pb-1">
                        <label class="inline-flex items-center gap-2 text-xs text-neutral-300">
                            <input type="checkbox" name="show_on_home" value="1">
                            <span>Show on Home</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs text-neutral-300">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span>Active</span>
                        </label>
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" class="admin-gold-btn font-bold text-xs uppercase tracking-wider px-6 py-2.5 rounded-full shadow">
                        <i class="fa-solid fa-upload mr-1"></i> Upload Photo
                    </button>
                </div>
            </form>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach ($galleries as $photo)
                <div class="admin-card space-y-3">
                    <div class="relative aspect-square rounded-xl overflow-hidden border border-white/10 bg-black">
                        <img src="{{ asset($photo->image_path) }}" alt="{{ $photo->title }}" class="w-full h-full object-cover">
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-black/75 text-brand-gold">
                            {{ $photo->category }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.galleries.update', $photo) }}" class="space-y-2">
                        @csrf
                        @method('PUT')
                        <input type="text" name="title" value="{{ $photo->title }}" required
                            class="w-full px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                        <div class="grid grid-cols-2 gap-2">
                            <select name="category" class="px-2 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                                <option value="wedding" {{ $photo->category === 'wedding' ? 'selected' : '' }}>wedding</option>
                                <option value="pre-wedding" {{ $photo->category === 'pre-wedding' ? 'selected' : '' }}>pre-wedding</option>
                                <option value="parties" {{ $photo->category === 'parties' ? 'selected' : '' }}>parties</option>
                                <option value="details" {{ $photo->category === 'details' ? 'selected' : '' }}>details</option>
                            </select>
                            <input type="number" name="sort_order" value="{{ $photo->sort_order }}" min="0"
                                class="px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-neutral-300">
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="show_on_home" value="1" {{ $photo->show_on_home ? 'checked' : '' }}>
                                <span>Home</span>
                            </label>
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="is_active" value="1" {{ $photo->is_active ? 'checked' : '' }}>
                                <span>Active</span>
                            </label>
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-brand-gold/20 hover:bg-brand-gold hover:text-black text-brand-goldLight font-semibold transition">
                                Save
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.galleries.destroy', $photo) }}" onsubmit="return confirm('Delete this photo?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-300 text-[11px] font-semibold transition">
                            <i class="fa-solid fa-trash mr-1"></i> Delete
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

    </div>
@endsection