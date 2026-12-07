@extends('layouts.admin')

@section('title', 'Cinematic Films | Admin')
@section('page_title', 'Cinematic Films Manager')
@section('page_subtitle', 'Add YouTube wedding films, set featured premiere, and manage thumbnails')

@section('content')
    <div class="space-y-8">
        <div class="admin-card admin-card-gold">
            <h2 class="font-serif-luxury text-xl text-white font-bold mb-4">Add Cinematic Film</h2>
            <form method="POST" action="{{ route('admin.films.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Film Title *</label>
                        <input type="text" name="title" required placeholder="Rohan & Ananya — Udaipur"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">YouTube Link or ID
                            *</label>
                        <input type="text" name="youtube_id" required placeholder="https://youtu.be/... or LXb3EKWsInQ"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Category Tag</label>
                        <input type="text" name="category_tag" placeholder="Destination Wedding Film"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Thumbnail
                            Image</label>
                        <input type="file" name="thumbnail_file" accept="image/*"
                            class="w-full text-xs text-neutral-300 bg-brand-cardDark border border-white/15 rounded-xl p-1.5">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Description</label>
                    <textarea name="description" rows="2" placeholder="Film story summary..."
                        class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white"></textarea>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-5 text-xs text-neutral-300">
                        <label class="inline-flex items-center gap-1.5">
                            <input type="checkbox" name="is_premiere" value="1">
                            <span>Set as Featured Premiere (Latest Only)</span>
                        </label>
                        <label class="inline-flex items-center gap-1.5">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span>Active</span>
                        </label>
                    </div>
                    <button type="submit"
                        class="admin-gold-btn font-bold text-xs uppercase tracking-wider px-6 py-2.5 rounded-full shadow">
                        <i class="fa-solid fa-plus mr-1"></i> Add Film
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($films as $film)
                @php
                    $rawThumb = trim((string) ($film->thumbnail ?? ''));
                    if ($rawThumb === '') {
                        $thumbUrl = "https://img.youtube.com/vi/{$film->youtube_id}/hqdefault.jpg";
                    } elseif (str_starts_with($rawThumb, 'http://') || str_starts_with($rawThumb, 'https://')) {
                        $thumbUrl = $rawThumb;
                    } else {
                        $cleanThumb = ltrim($rawThumb, '/');
                        $thumbUrl = asset($cleanThumb) . (is_file(public_path($cleanThumb)) ? '?v=' . filemtime(public_path($cleanThumb)) : '');
                    }
                @endphp
                <div class="admin-card space-y-3">
                    <div class="relative aspect-video rounded-xl overflow-hidden border border-white/10 bg-black">
                        <img src="{{ $thumbUrl }}" alt="{{ $film->title }}"
                            onerror="this.onerror=null;this.src='https://img.youtube.com/vi/{{ $film->youtube_id }}/hqdefault.jpg';"
                            class="w-full h-full object-cover">
                        @if ($film->is_premiere)
                            <span
                                class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase admin-gold-btn">
                                Premiere
                            </span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.films.update', $film) }}" enctype="multipart/form-data"
                        class="space-y-2">
                        @csrf
                        @method('PUT')
                        <input type="text" name="title" value="{{ $film->title }}" required
                            class="w-full px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="youtube_id" value="{{ $film->youtube_id }}" required
                                class="px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                            <input type="number" name="sort_order" value="{{ $film->sort_order }}" min="0"
                                class="px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-xs text-white">
                        </div>
                        <input type="file" name="thumbnail_file" accept="image/*"
                            class="w-full text-[11px] text-neutral-300 bg-brand-cardDark border border-white/15 rounded-lg p-1">
                        <div class="flex items-center justify-between text-[11px] text-neutral-300 pt-1">
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="is_premiere" value="1" {{ $film->is_premiere ? 'checked' : '' }}>
                                <span>Premiere</span>
                            </label>
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="is_active" value="1" {{ $film->is_active ? 'checked' : '' }}>
                                <span>Active</span>
                            </label>
                            <button type="submit"
                                class="px-2.5 py-1 rounded-lg bg-brand-gold/20 hover:bg-brand-gold hover:text-black text-brand-goldLight font-semibold transition">
                                Save
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.films.destroy', $film) }}"
                        onsubmit="return confirm('Delete this film?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-300 text-[11px] font-semibold transition">
                            <i class="fa-solid fa-trash mr-1"></i> Delete Film
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection