@extends('layouts.admin')

@section('title', 'Logo & Site Settings | Admin')
@section('page_title', 'Logo & Studio Settings')
@section('page_subtitle', 'Manage brand logo, contact details, offers, social links, and footer text')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Brand & Logo Card -->
            <div class="lg:col-span-5 admin-card admin-card-gold space-y-4">
                <h2 class="font-serif-luxury text-xl text-white font-bold border-b border-white/10 pb-2">
                    Brand Identity & Logo
                </h2>

                <div class="p-4 rounded-xl bg-black/60 border border-white/10 flex items-center gap-4">
                    <img src="{{ asset($setting->logo ?? 'logo/logo infinity studio lush.png') }}" alt="Current Logo"
                        class="h-16 w-auto object-contain bg-brand-cardDark p-2 rounded-lg">
                    <div class="text-xs">
                        <p class="text-white font-semibold">Current Active Logo</p>
                        <p class="text-neutral-400 break-all mt-0.5">{{ $setting->logo }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Upload New
                        Logo</label>
                    <input type="file" name="logo_file" accept="image/*"
                        class="w-full text-xs text-neutral-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:admin-gold-btn file:cursor-pointer bg-brand-cardDark border border-white/15 rounded-xl p-2">
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Or Logo Path</label>
                    <input type="text" name="logo_path" value="{{ old('logo_path', $setting->logo) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Brand Name
                            *</label>
                        <input type="text" name="brand_name" value="{{ old('brand_name', $setting->brand_name) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Brand Subname
                            *</label>
                        <input type="text" name="brand_subname" value="{{ old('brand_subname', $setting->brand_subname) }}"
                            required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>
            </div>

            <!-- Contact, Offers & Socials Card -->
            <div class="lg:col-span-7 admin-card space-y-4">
                <h2 class="font-serif-luxury text-xl text-white font-bold border-b border-white/10 pb-2">
                    Contact, Offers & Social Links
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Location
                            Text</label>
                        <input type="text" name="location_text" value="{{ old('location_text', $setting->location_text) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Discount %</label>
                        <input type="text" name="discount_percent"
                            value="{{ old('discount_percent', $setting->discount_percent) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Referral %</label>
                        <input type="text" name="referral_percent"
                            value="{{ old('referral_percent', $setting->referral_percent) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Top Offer Badge
                        Text</label>
                    <input type="text" name="offer_badge_text"
                        value="{{ old('offer_badge_text', $setting->offer_badge_text) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Instagram
                            URL</label>
                        <input type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">YouTube
                            URL</label>
                        <input type="url" name="youtube_url" value="{{ old('youtube_url', $setting->youtube_url) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Facebook
                            URL</label>
                        <input type="url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Working
                            Hours</label>
                        <input type="text" name="working_hours" value="{{ old('working_hours', $setting->working_hours) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Footer
                            Tagline</label>
                        <input type="text" name="footer_tagline"
                            value="{{ old('footer_tagline', $setting->footer_tagline) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1.5">Footer
                        Copyright</label>
                    <input type="text" name="footer_copyright"
                        value="{{ old('footer_copyright', $setting->footer_copyright) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                </div>

                <div class="pt-4">
                    <button type="submit"
                        style="padding: 12px 28px; gap: 10px;"
                        class="admin-gold-btn inline-flex items-center justify-center font-bold text-xs uppercase tracking-wider rounded-full shadow-lg hover:scale-[1.01] transition whitespace-nowrap">
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        <span>Save Studio Settings</span>
                    </button>
                </div>
            </div>

        </div>
    </form>
@endsection