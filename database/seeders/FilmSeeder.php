<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $films = [
            [
                'title' => 'Rohan & Ananya — The Royal Symphony, Udaipur',
                'category_tag' => 'Destination Wedding Film',
                'sub_label' => 'Signature Wedding Film',
                'youtube_id' => 'LXb3EKWsInQ',
                'thumbnail' => 'gallery/image_1.jpg.jpeg',
                'description' => 'Grand celebrations, royal traditions and heartfelt emotions. We transform your wedding into an exquisite cinematic experience, preserving every beautiful detail through timeless storytelling.',
                'sort_order' => 1,
                'is_premiere' => true,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Sameer & Meera — Dunes of Jaisalmer',
                'category_tag' => 'Romantic Escapades',
                'sub_label' => 'Pre-Wedding',
                'youtube_id' => 'ysz5S6PUM-U',
                'thumbnail' => 'gallery/image_5.jpg.jpeg',
                'description' => 'Dreamlike locations, beautiful concepts and unforgettable chemistry celebrating your love story.',
                'sort_order' => 2,
                'is_premiere' => false,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'The Sangeet Extravaganza Delhi',
                'category_tag' => 'Elegant Affairs',
                'sub_label' => 'Cocktail Gala',
                'youtube_id' => 'jNQXAC9IVRw',
                'thumbnail' => 'gallery/image_3.jpg.jpeg',
                'description' => 'High-energy dance performances, cocktail celebrations, and signature event highlights.',
                'sort_order' => 3,
                'is_premiere' => false,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Aditya & Shreya — Sacred Vows',
                'category_tag' => 'Wedding Documentary',
                'sub_label' => 'Sacred Rituals',
                'youtube_id' => 'LXb3EKWsInQ',
                'thumbnail' => 'gallery/image_2.jpg.jpeg',
                'description' => 'Gentle acoustic arrangements capturing spiritual phera rituals and tearful vidaai memories.',
                'sort_order' => 4,
                'is_premiere' => false,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Kabir & Tara — Above The Clouds, Mussoorie',
                'category_tag' => 'Destination Teaser',
                'sub_label' => 'Scenic Shoot',
                'youtube_id' => 'ysz5S6PUM-U',
                'thumbnail' => 'gallery/image_9.jpg.jpeg',
                'description' => 'Misty Himalayan ridge aesthetics, bespoke concepts, and warm cinematic golden hour highlights.',
                'sort_order' => 5,
                'is_premiere' => false,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'The Royal Baaraat & Aerial Symphony',
                'category_tag' => 'Spectacular Perspectives',
                'sub_label' => '4K Aerials',
                'youtube_id' => 'jNQXAC9IVRw',
                'thumbnail' => 'gallery/image_7.jpg.jpeg',
                'description' => '4K aerial cinematography, grand venue perspectives, and spectacular wedding entries from above.',
                'sort_order' => 6,
                'is_premiere' => false,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'Milestone Anniversary & Private Gala',
                'category_tag' => 'High-Energy Events',
                'sub_label' => 'Celebrations',
                'youtube_id' => 'LXb3EKWsInQ',
                'thumbnail' => 'gallery/image_10.jpg.jpeg',
                'description' => 'Lavish birthday soirées and private gatherings captured with energy, elegance, and cinematic highlights.',
                'sort_order' => 7,
                'is_premiere' => false,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($films as $film) {
            Film::updateOrCreate(
                ['title' => $film['title']],
                $film
            );
        }
    }
}