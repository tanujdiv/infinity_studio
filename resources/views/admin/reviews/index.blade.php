@extends('layouts.admin')

@section('title', 'Client Reviews | Admin')
@section('page_title', 'Client Reviews Manager')
@section('page_subtitle', 'Add or moderate testimonials shown on the website')

@section('content')
    <div class="space-y-8">
        <div class="admin-card admin-card-gold">
            <h2 class="font-serif-luxury text-xl text-white font-bold mb-4">Add Client Review</h2>
            <form method="POST" action="{{ route('admin.reviews.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Client Name
                            *</label>
                        <input type="text" name="client_name" required placeholder="Aarav & Kavya"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Service Type</label>
                        <input type="text" name="service_type" placeholder="Wedding Cinematography"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Rating (1-5)
                            *</label>
                        <select name="rating"
                            class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white">
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Review Comment *</label>
                    <textarea name="comment" rows="2" required placeholder="Client feedback..."
                        class="w-full px-3.5 py-2 rounded-xl bg-brand-cardDark border border-white/15 text-xs text-white"></textarea>
                </div>

                <div class="text-right">
                    <button type="submit"
                        class="admin-gold-btn font-bold text-xs uppercase tracking-wider px-6 py-2.5 rounded-full shadow">
                        <i class="fa-solid fa-plus mr-1"></i> Add Review
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($reviews as $review)
                <div class="admin-card space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-serif-luxury text-lg text-white font-bold">{{ $review->client_name }}</h3>
                            <p class="text-[11px] text-brand-gold">{{ $review->service_type }}</p>
                        </div>
                        <span class="text-xs text-brand-goldLight font-bold">{{ $review->rating }} ★</span>
                    </div>
                    <p class="text-xs text-neutral-300 leading-relaxed">"{{ $review->comment }}"</p>

                    <div class="flex items-center justify-between pt-2 border-t border-white/10">
                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}"
                            class="flex items-center gap-3 text-[11px]">
                            @csrf
                            @method('PUT')
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="is_approved" value="1" {{ $review->is_approved ? 'checked' : '' }}>
                                <span>Approved</span>
                            </label>
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="is_active" value="1" {{ $review->is_active ? 'checked' : '' }}>
                                <span>Active</span>
                            </label>
                            <button type="submit"
                                class="px-2.5 py-1 rounded-lg bg-brand-gold/20 hover:bg-brand-gold hover:text-black text-brand-goldLight font-semibold transition">
                                Update
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                            onsubmit="return confirm('Delete review?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-2.5 py-1 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-300 text-[11px]">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection