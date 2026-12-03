<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Royal Heritage Bride', 'category' => 'wedding', 'category_label' => 'Royal Wedding', 'image_path' => 'gallery/image_1.jpg.jpeg', 'sort_order' => 1, 'show_on_home' => true],
            ['title' => 'Palace Lake Vows', 'category' => 'wedding', 'category_label' => 'Traditional Rituals', 'image_path' => 'gallery/image_2.jpg.jpeg', 'sort_order' => 2, 'show_on_home' => true],
            ['title' => 'The Sangeet Night Extravaganza', 'category' => 'parties', 'category_label' => 'Cocktail & Parties', 'image_path' => 'gallery/image_3.jpg.jpeg', 'sort_order' => 3, 'show_on_home' => true],
            ['title' => 'Diamond & Solitaire Intimates', 'category' => 'details', 'category_label' => 'Jewelry & Details', 'image_path' => 'gallery/image_4.jpg.jpeg', 'sort_order' => 4, 'show_on_home' => true],
            ['title' => 'Sunset Dune Whispers', 'category' => 'pre-wedding', 'category_label' => 'Pre-Wedding Romance', 'image_path' => 'gallery/image_5.jpg.jpeg', 'sort_order' => 5, 'show_on_home' => true],
            ['title' => 'The Floral Mandap Grandeur', 'category' => 'details', 'category_label' => 'Decor & Ambience', 'image_path' => 'gallery/image_6.jpg.jpeg', 'sort_order' => 6, 'show_on_home' => true],
            ['title' => 'Illuminated Palace Night', 'category' => 'parties', 'category_label' => 'Celebration Nights', 'image_path' => 'gallery/image_7.jpg.jpeg', 'sort_order' => 7, 'show_on_home' => true],
            ['title' => 'Emotional Varmala Exchange', 'category' => 'wedding', 'category_label' => 'Royal Wedding', 'image_path' => 'gallery/image_8.jpg.jpeg', 'sort_order' => 8, 'show_on_home' => false],
            ['title' => 'Himalayan Ridge Serenade', 'category' => 'pre-wedding', 'category_label' => 'Pre-Wedding Romance', 'image_path' => 'gallery/image_9.jpg.jpeg', 'sort_order' => 9, 'show_on_home' => false],
            ['title' => 'Milestone Gala Toast', 'category' => 'parties', 'category_label' => 'Cocktail & Parties', 'image_path' => 'gallery/image_10.jpg.jpeg', 'sort_order' => 10, 'show_on_home' => false],
            ['title' => 'Fairy Lights Canopy', 'category' => 'details', 'category_label' => 'Decor & Ambience', 'image_path' => 'gallery/image_11.jpg.jpeg', 'sort_order' => 11, 'show_on_home' => false],
            ['title' => 'The Royal Couple Glance', 'category' => 'wedding', 'category_label' => 'Royal Wedding', 'image_path' => 'gallery/image_12.jpg.jpeg', 'sort_order' => 12, 'show_on_home' => false],
            ['title' => 'Sacred Phera Reflections', 'category' => 'wedding', 'category_label' => 'Royal Wedding', 'image_path' => 'gallery/image_13.jpg.jpeg', 'sort_order' => 13, 'show_on_home' => false],
        ];

        foreach ($items as $item) {
            Gallery::updateOrCreate(
                ['image_path' => $item['image_path']],
                array_merge($item, [
                    'alt_text' => $item['title'],
                    'is_active' => true,
                ])
            );
        }
    }
}