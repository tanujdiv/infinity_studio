<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        'banner_badge',
        'banner_title_prefix',
        'banner_title_highlight',
        'banner_subtitle',
        'genesis_badge',
        'genesis_heading_prefix',
        'genesis_heading_highlight',
        'genesis_paragraph_1',
        'genesis_paragraph_2',
        'stat_1_value',
        'stat_1_label',
        'stat_2_value',
        'stat_2_label',
        'stat_3_value',
        'stat_3_label',
        'pillars_badge',
        'pillars_heading',
        'pillars',
        'process_badge',
        'process_heading',
        'process_steps',
        'privilege_badge',
        'privilege_heading_prefix',
        'privilege_heading_highlight',
        'privilege_subheadline',
        'privilege_description',
        'privilege_tagline',
    ];

    protected $casts = [
        'pillars' => 'array',
        'process_steps' => 'array',
    ];

    // Fixed default icons for the 4 Why Families Trust Us cards
    public static function defaultPillarIcons(): array
    {
        return [
            'fa-solid fa-eye',
            'fa-solid fa-video',
            'fa-solid fa-bolt',
            'fa-solid fa-shield-halved',
        ];
    }

    public static function defaultPillars(): array
    {
        return [
            [
                'title' => 'Zero Awkward Posing',
                'description' => 'We document raw emotions and genuine smiles naturally without intrusive choreography or repeated takes.',
            ],
            [
                'title' => 'Hollywood 4K Color',
                'description' => 'Every wedding film undergoes custom cinematic color science, tone curves, and premium acoustic sound design.',
            ],
            [
                'title' => 'Express 48hr Reels',
                'description' => 'Get your Instagram Reels and teaser stills delivered within 48 hours to share your joy with the world instantly.',
            ],
            [
                'title' => 'Dual Card & Cloud Vault',
                'description' => 'Redundant on-site dual card backups and secured cloud storage guarantee that your memory is never lost.',
            ],
        ];
    }

    public static function defaultProcessSteps(): array
    {
        return [
            [
                'title' => 'Vision & Consultation',
                'description' => 'We connect with you to understand your celebration, personal style, event timeline and the special moments that deserve to be captured.',
            ],
            [
                'title' => 'Creative Planning & Curation',
                'description' => 'From personalized shoot concepts to detailed event planning, we curate every element to reflect your vision with elegance and perfection.',
            ],
            [
                'title' => 'The Art of Cinematic Capture',
                'description' => 'Our creative team captures every emotion, grand celebration and intimate detail through artistic photography and cinematic storytelling.',
            ],
            [
                'title' => 'The Masterpiece Delivery',
                'description' => 'Every frame is carefully refined, every film beautifully crafted and every album thoughtfully designed to preserve your most cherished memories for generations.',
            ],
        ];
    }
}