<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'brand_name' => 'INFINITY',
                'brand_subname' => 'Studios Lush',
                'logo' => 'logo/logo infinity studio lush.png',
                'phone' => '+91 9315689103',
                'whatsapp' => '+91 9315689103',
                'email' => 'Infinitystudios.solutions@gmail.com',
                'location_text' => 'Delhi NCR & Pan India',
                'offer_badge_text' => 'Flat 20% OFF + 5% Referral Reward',
                'discount_percent' => '20%',
                'referral_percent' => '5%',
                'instagram_url' => 'https://www.instagram.com/infinitystudioslush.info?exln=bWwzNGM0d2w1dDJ0',
                'youtube_url' => 'https://youtube.com/@infinitystudioslush?si=92_OeJg-Ws8FyHEp',
                'facebook_url' => 'https://www.facebook.com/share/1HtYKMyaES/?mibextid=wwXIfr',
                'working_hours' => 'Available 7 days a week: 10:00 AM - 9:00 PM IST',
                'footer_copyright' => '© 2026 Infinity Studios Lush. All Rights Reserved.',
                'footer_tagline' => 'Designed for Luxury Visual Storytelling',
            ]
        );
    }
}