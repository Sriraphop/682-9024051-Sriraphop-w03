<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Tags
        $tags = ['Nature', 'Culture', 'Food', 'Adventure', 'Relax'];
        foreach ($tags as $tag) {
            DB::table('tags')->insert([
                'tag_name' => $tag,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Seed Communities
        DB::table('communities')->insert([
            [
                'name' => 'Baan Mae Kampong',
                'lat' => 18.8654,
                'long' => 99.3512,
                'district' => 'Mae On',
                'province' => 'Chiang Mai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amphawa Floating Market',
                'lat' => 13.4258,
                'long' => 99.9554,
                'district' => 'Amphawa',
                'province' => 'Samut Songkhram',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 3. Seed Activities
        DB::table('activities')->insert([
            ['name' => 'Hiking', 'date' => '2023-11-15', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Boat Tour', 'date' => '2023-11-20', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cooking Class', 'date' => '2023-12-05', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 4. Seed Galleries
        $galleryId = DB::table('galleries')->insertGetId([
            'name' => 'Trip to North',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Seed Gallery Images
        DB::table('gallery_images')->insert([
            [
                'gallery_id' => $galleryId,
                'image_path' => '/images/mountain.jpg',
                'description' => 'Beautiful mountain view',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gallery_id' => $galleryId,
                'image_path' => '/images/river.jpg',
                'description' => 'River side relax',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 6. Seed Communities Tags (Pivot)
        // Linking Community 1 (Mae Kampong) with Tags 1 (Nature) and 2 (Culture)
        DB::table('communities_tags')->insert([
            ['communities_id' => 1, 'tag_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['communities_id' => 1, 'tag_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['communities_id' => 2, 'tag_id' => 3, 'created_at' => now(), 'updated_at' => now()], // Amphawa - Food
        ]);
    }
}
