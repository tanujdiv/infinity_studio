<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_name',
        'brand_subname',
        'logo',
        'phone',
        'whatsapp',
        'email',
        'location_text',
        'offer_badge_text',
        'discount_percent',
        'referral_percent',
        'instagram_url',
        'youtube_url',
        'facebook_url',
        'working_hours',
        'footer_copyright',
        'footer_tagline',
    ];
}