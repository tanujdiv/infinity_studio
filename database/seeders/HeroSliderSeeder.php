<?php

namespace Database\Seeders;

use App\Models\HeroSlider;
use Illuminate\Database\Seeder;

class HeroSliderSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'badge_text' => 'TIMELESS ROYAL CELEBRATIONS',
                'heading_prefix' => 'Every Emotion,',
                'heading_highlight' => 'Beautifully',
                'heading_suffix' => 'Preserved.',
                'description' => 'From heartfelt moments to grand celebrations, we capture the beauty of your wedding through timeless photography.',
                'image_path' => 'slider/image_1.png',
                'cta_text' => 'VIEW PACKAGE',
                'cta_route' => 'services',
                'cta_icon' => 'fa-gem',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'badge_text' => 'THE ART OF CINEMATIC STORYTELLING',
                'heading_prefix' => 'Your Story, Captured Like a',
                'heading_highlight' => 'Masterpiece.',
                'heading_suffix' => '',
                'description' => 'Relive every smile, every promise and every beautiful detail through cinematic wedding films crafted with creativity and passion.',
                'image_path' => 'slider/image_2.png',
                'cta_text' => 'EXPLORE GALLERY',
                'cta_route' => 'gallery',
                'cta_icon' => 'fa-images',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'badge_text' => 'CELEBRATING LOVE & TOGETHERNESS',
                'heading_prefix' => 'Little Moments.',
                'heading_highlight' => 'Endless Memories.',
                'heading_suffix' => '',
                'description' => 'From pre-wedding tales to life\'s most cherished celebrations, we turn your special moments into memories that last forever.',
                'image_path' => 'slider/image_3.png',
                'cta_text' => 'STORIES IN MOTION',
                'cta_route' => 'films',
                'cta_icon' => 'fa-play',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlider::updateOrCreate(
                ['image_path' => $slide['image_path']],
                $slide
            );
        }
    }
}