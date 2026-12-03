<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            [
                'client_name' => 'Rahul Thakur',
                'service_type' => 'Wedding Photography',
                'rating' => 5,
                'comment' => 'We had a wonderful experience with INFINITY STUDIOS LUSH. The team captured our wedding so beautifully. Every picture feels special, and the moments were covered perfectly. Really happy with their work!',
                'sort_order' => 1,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'client_name' => 'Priya Sharma',
                'service_type' => 'Pre-Wedding Shoot',
                'rating' => 5,
                'comment' => 'Absolutely loved our pre-wedding pictures! The locations, poses and overall creativity were amazing. The team made us feel very comfortable throughout the shoot. Highly recommended.',
                'sort_order' => 2,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'client_name' => 'Ankit Kale',
                'service_type' => 'Wedding Cinematography',
                'rating' => 5,
                'comment' => 'The wedding film turned out better than we expected. The editing, music and storytelling were on point. They also delivered everything on time, which made the experience even better.',
                'sort_order' => 3,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'client_name' => 'Neha Arora',
                'service_type' => 'Engagement Ceremony',
                'rating' => 5,
                'comment' => 'Booked them for our engagement and had a great experience. The pictures came out beautiful, especially the candid moments. Very cooperative team and smooth coordination.',
                'sort_order' => 4,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'client_name' => 'Yogesh Pandey',
                'service_type' => 'Birthday Celebration',
                'rating' => 5,
                'comment' => 'Got photography and video coverage for my daughter\'s birthday. They captured so many lovely moments without disturbing the celebration. Overall, very satisfying work.',
                'sort_order' => 5,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'client_name' => 'Ritu Agarwal',
                'service_type' => 'Candid Portraits',
                'rating' => 5,
                'comment' => 'A beautiful experience from start to finish. The photographer was patient and helped us feel comfortable. The pictures came out elegant and natural. Loved the final results!',
                'sort_order' => 6,
                'is_approved' => true,
                'is_active' => true,
            ],
            [
                'client_name' => 'Mohit Jha',
                'service_type' => '4K Drone & Wedding Film',
                'rating' => 5,
                'comment' => 'The aerial shots added a completely different feel to our wedding video. The venue and celebrations looked spectacular from above. Great addition to the overall coverage!',
                'sort_order' => 7,
                'is_approved' => true,
                'is_active' => true,
            ],
        ];

        foreach ($reviews as $review) {
            Review::updateOrCreate(
                ['client_name' => $review['client_name']],
                $review
            );
        }
    }
}