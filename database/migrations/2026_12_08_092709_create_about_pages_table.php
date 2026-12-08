<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();

            // 1. Banner Section
            $table->string('banner_badge')->default('The Art of Timeless Memories');
            $table->string('banner_title_prefix')->default('Our Story &');
            $table->string('banner_title_highlight')->default('Vision');
            $table->text('banner_subtitle')->nullable();

            // 2. Genesis / Who We Are Section
            $table->string('genesis_badge')->default('Who We Are');
            $table->string('genesis_heading_prefix')->default('The Art of Capturing');
            $table->string('genesis_heading_highlight')->default('What Matters Most');
            $table->text('genesis_paragraph_1')->nullable();
            $table->text('genesis_paragraph_2')->nullable();

            $table->string('stat_1_value')->default('300+');
            $table->string('stat_1_label')->default('Weddings Documented');
            $table->string('stat_2_value')->default('10+');
            $table->string('stat_2_label')->default('States Covered');
            $table->string('stat_3_value')->default('100%');
            $table->string('stat_3_label')->default('Dedicated to Every Detail');

            // 3. Why Families Trust Us Section
            $table->string('pillars_badge')->default('The Infinity Difference');
            $table->string('pillars_heading')->default('Why Families Trust Us');
            $table->json('pillars')->nullable();

            // 4. How We Bring Magic to Life Section
            $table->string('process_badge')->default('The Process');
            $table->string('process_heading')->default('How We Bring Magic to Life');
            $table->json('process_steps')->nullable();

            // 5. Privilege / Offer Section
            $table->string('privilege_badge')->nullable();
            $table->string('privilege_heading_prefix')->default('Book Your Celebration.');
            $table->string('privilege_heading_highlight')->default('Unlock More Rewards.');
            $table->string('privilege_subheadline')->nullable();
            $table->text('privilege_description')->nullable();
            $table->string('privilege_tagline')->default('Your Referral. Their Celebration. Your Reward!');

            $table->timestamps();
        });

        // Insert full default content directly inside migration
        DB::table('about_pages')->insert([
            'banner_badge' => 'The Art of Timeless Memories',
            'banner_title_prefix' => 'Our Story &',
            'banner_title_highlight' => 'Vision',
            'banner_subtitle' => 'Capturing heartfelt love stories, grand celebrations, and cherished moments through timeless photography and cinematic storytelling across India & beyond.',

            'genesis_badge' => 'Who We Are',
            'genesis_heading_prefix' => 'The Art of Capturing',
            'genesis_heading_highlight' => 'What Matters Most',
            'genesis_paragraph_1' => "At INFINITY STUDIOS LUSH, we transform life's most precious celebrations into timeless visual stories. Through artistic photography and cinematic filmmaking, we capture genuine emotions, grand celebrations and unforgettable moments with creativity and elegance.",
            'genesis_paragraph_2' => 'From intimate ceremonies to royal weddings, our passion is to preserve every detail and create memories that last for generations.',

            'stat_1_value' => '300+',
            'stat_1_label' => 'Weddings Documented',
            'stat_2_value' => '10+',
            'stat_2_label' => 'States Covered',
            'stat_3_value' => '100%',
            'stat_3_label' => 'Dedicated to Every Detail',

            'pillars_badge' => 'The Infinity Difference',
            'pillars_heading' => 'Why Families Trust Us',
            'pillars' => json_encode([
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
            ]),

            'process_badge' => 'The Process',
            'process_heading' => 'How We Bring Magic to Life',
            'process_steps' => json_encode([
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
            ]),

            'privilege_badge' => null,
            'privilege_heading_prefix' => 'Book Your Celebration.',
            'privilege_heading_highlight' => 'Unlock More Rewards.',
            'privilege_subheadline' => null,
            'privilege_description' => null,
            'privilege_tagline' => 'Your Referral. Their Celebration. Your Reward!',

            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};