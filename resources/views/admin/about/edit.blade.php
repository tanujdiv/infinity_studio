@extends('layouts.admin')

@section('title', 'Manage About Page | Admin')
@section('page_title', 'About Page Manager')
@section('page_subtitle', 'Edit About page banner, story, stats, pillars, workflow steps, and offer content')

@section('content')
    <div class="admin-card admin-card-gold">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-900/50 border border-emerald-500/40 text-emerald-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.about.update') }}" method="POST" class="space-y-8 text-white">
            @csrf
            @method('PUT')

            <!-- 1. Banner -->
            <div class="space-y-4">
                <h2 class="text-lg font-bold text-brand-gold">1. Banner Section</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Badge</label>
                        <input type="text" name="banner_badge" value="{{ old('banner_badge', $aboutPage->banner_badge) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Title Prefix</label>
                        <input type="text" name="banner_title_prefix"
                            value="{{ old('banner_title_prefix', $aboutPage->banner_title_prefix) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Title Highlight</label>
                        <input type="text" name="banner_title_highlight"
                            value="{{ old('banner_title_highlight', $aboutPage->banner_title_highlight) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-neutral-400 mb-1">Subtitle</label>
                    <textarea name="banner_subtitle" rows="2"
                        class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">{{ old('banner_subtitle', $aboutPage->banner_subtitle) }}</textarea>
                </div>
            </div>

            <!-- 2. Genesis & Stats -->
            <div class="space-y-4 pt-6 border-t border-white/10">
                <h2 class="text-lg font-bold text-brand-gold">2. Who We Are & Stats</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Badge</label>
                        <input type="text" name="genesis_badge"
                            value="{{ old('genesis_badge', $aboutPage->genesis_badge) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Heading Prefix</label>
                        <input type="text" name="genesis_heading_prefix"
                            value="{{ old('genesis_heading_prefix', $aboutPage->genesis_heading_prefix) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Heading Highlight</label>
                        <input type="text" name="genesis_heading_highlight"
                            value="{{ old('genesis_heading_highlight', $aboutPage->genesis_heading_highlight) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-neutral-400 mb-1">Paragraph 1</label>
                    <textarea name="genesis_paragraph_1" rows="3"
                        class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">{{ old('genesis_paragraph_1', $aboutPage->genesis_paragraph_1) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-neutral-400 mb-1">Paragraph 2</label>
                    <textarea name="genesis_paragraph_2" rows="2"
                        class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">{{ old('genesis_paragraph_2', $aboutPage->genesis_paragraph_2) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @for ($s = 1; $s <= 3; $s++)
                        <div class="p-3 rounded-xl bg-black/30 border border-white/10 space-y-2">
                            <label class="block text-xs text-neutral-400">Stat {{ $s }} Value</label>
                            <input type="text" name="stat_{{ $s }}_value"
                                value="{{ old("stat_{$s}_value", $aboutPage->{"stat_{$s}_value"}) }}"
                                class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-1.5 text-sm">
                            <label class="block text-xs text-neutral-400">Stat {{ $s }} Label</label>
                            <input type="text" name="stat_{{ $s }}_label"
                                value="{{ old("stat_{$s}_label", $aboutPage->{"stat_{$s}_label"}) }}"
                                class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-1.5 text-sm">
                        </div>
                    @endfor
                </div>
            </div>

            <!-- 3. Why Families Trust Us (No Icon Input — Default Icons Kept) -->
            @php $pillars = old('pillars', $aboutPage->pillars ?? \App\Models\AboutPage::defaultPillars()); @endphp
            <div class="space-y-4 pt-6 border-t border-white/10">
                <h2 class="text-lg font-bold text-brand-gold">3. Why Families Trust Us (Heading & 4 Cards)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Section Badge</label>
                        <input type="text" name="pillars_badge"
                            value="{{ old('pillars_badge', $aboutPage->pillars_badge ?? 'The Infinity Difference') }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Section Heading</label>
                        <input type="text" name="pillars_heading"
                            value="{{ old('pillars_heading', $aboutPage->pillars_heading ?? 'Why Families Trust Us') }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($pillars as $idx => $pillar)
                        <div class="p-4 rounded-xl bg-black/30 border border-white/10 space-y-2">
                            <label class="block text-xs text-neutral-400">Card {{ $idx + 1 }} Title</label>
                            <input type="text" name="pillars[{{ $idx }}][title]" value="{{ $pillar['title'] ?? '' }}"
                                class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-1.5 text-sm">
                            <label class="block text-xs text-neutral-400">Card {{ $idx + 1 }} Description</label>
                            <textarea name="pillars[{{ $idx }}][description]" rows="2"
                                class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-1.5 text-sm">{{ $pillar['description'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 4. How We Bring Magic to Life -->
            @php $steps = old('process_steps', $aboutPage->process_steps ?? \App\Models\AboutPage::defaultProcessSteps()); @endphp
            <div class="space-y-4 pt-6 border-t border-white/10">
                <h2 class="text-lg font-bold text-brand-gold">4. How We Bring Magic to Life (Heading & 4 Steps)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Section Badge</label>
                        <input type="text" name="process_badge"
                            value="{{ old('process_badge', $aboutPage->process_badge ?? 'The Process') }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Section Heading</label>
                        <input type="text" name="process_heading"
                            value="{{ old('process_heading', $aboutPage->process_heading ?? 'How We Bring Magic to Life') }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($steps as $idx => $step)
                        <div class="p-4 rounded-xl bg-black/30 border border-white/10 space-y-2">
                            <label class="block text-xs text-neutral-400">Step {{ $idx + 1 }} Title</label>
                            <input type="text" name="process_steps[{{ $idx }}][title]" value="{{ $step['title'] ?? '' }}"
                                class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-1.5 text-sm">
                            <label class="block text-xs text-neutral-400">Step {{ $idx + 1 }} Description</label>
                            <textarea name="process_steps[{{ $idx }}][description]" rows="2"
                                class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-1.5 text-sm">{{ $step['description'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 5. Privilege Section -->
            <div class="space-y-4 pt-6 border-t border-white/10">
                <h2 class="text-lg font-bold text-brand-gold">5. Privilege & Offer Section</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Badge Override</label>
                        <input type="text" name="privilege_badge"
                            value="{{ old('privilege_badge', $aboutPage->privilege_badge) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Heading Prefix</label>
                        <input type="text" name="privilege_heading_prefix"
                            value="{{ old('privilege_heading_prefix', $aboutPage->privilege_heading_prefix) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-neutral-400 mb-1">Heading Highlight</label>
                        <input type="text" name="privilege_heading_highlight"
                            value="{{ old('privilege_heading_highlight', $aboutPage->privilege_heading_highlight) }}"
                            class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-neutral-400 mb-1">Subheadline</label>
                    <input type="text" name="privilege_subheadline"
                        value="{{ old('privilege_subheadline', $aboutPage->privilege_subheadline) }}"
                        class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-neutral-400 mb-1">Description</label>
                    <textarea name="privilege_description" rows="3"
                        class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">{{ old('privilege_description', $aboutPage->privilege_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-neutral-400 mb-1">Tagline</label>
                    <input type="text" name="privilege_tagline"
                        value="{{ old('privilege_tagline', $aboutPage->privilege_tagline) }}"
                        class="w-full rounded-lg bg-black/50 border border-white/15 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="admin-gold-btn px-6 py-2.5 rounded-full font-bold text-sm uppercase tracking-wider hover:opacity-95 transition">
                    Save About Page
                </button>
            </div>
        </form>
    </div>
@endsection