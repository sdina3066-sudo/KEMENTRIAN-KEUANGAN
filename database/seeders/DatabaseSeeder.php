<?php

namespace Database\Seeders;

use App\Models\GallerySetting;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin user
        User::firstOrCreate(
            ['email' => 'admin@keuwuwuw.com'],
            [
                'name' => 'Admin Keuwuwuw',
                'password' => Hash::make('keuwuwuw123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Default Gallery Settings
        $defaultSettings = [
            'require_moderation' => '0', // 0 = direct publish, 1 = pending approval
            'max_upload_size_mb' => '15',
            'gallery_title' => 'KEUWUWUW',
            'gallery_tagline' => 'little moments, big memories.',
            'gallery_subtext' => 'A little space where everyone can share, collect and keep their favorite moments together.',
            'announcement_active' => '1',
            'announcement_text' => 'Welcome to KEUWUWUW! Feel free to share your special moments with us ♡',
        ];

        foreach ($defaultSettings as $key => $val) {
            GallerySetting::firstOrCreate(['key' => $key], ['value' => $val]);
        }

        // 3. Seed initial aesthetic photos if photos table is empty
        if (Photo::count() === 0) {
            $sampleData = [
                [
                    'file' => 'pink_tulips.jpg',
                    'original' => 'spring_pink_tulips.jpg',
                    'uploader' => 'Jane Doe',
                    'caption' => 'Spring vibes ♡ Fresh morning blooms in soft sunlight.',
                    'featured' => true,
                    'status' => 'approved',
                ],
                [
                    'file' => 'roses_bouquet.jpg',
                    'original' => 'soft_roses_bouquet.jpg',
                    'uploader' => 'Alya Rose',
                    'caption' => 'Good memories ♡ A sweet surprise on a quiet afternoon.',
                    'featured' => true,
                    'status' => 'approved',
                ],
                [
                    'file' => 'sunset_ocean.jpg',
                    'original' => 'pastel_sunset_beach.jpg',
                    'uploader' => 'Clara & Friends',
                    'caption' => 'Golden sunset over gentle tides. The sky was painted in mauve and lavender.',
                    'featured' => true,
                    'status' => 'approved',
                ],
                [
                    'file' => 'dreamy_sky.jpg',
                    'original' => 'dreamy_cotton_clouds.jpg',
                    'uploader' => 'Nadya',
                    'caption' => 'Soft clouds passing by like quiet daydreams.',
                    'featured' => false,
                    'status' => 'approved',
                ],
                [
                    'file' => 'aesthetic_street.jpg',
                    'original' => 'parisian_facade_flowers.jpg',
                    'uploader' => 'Amira S.',
                    'caption' => 'Little European architectural dreams with flower balconies ✨',
                    'featured' => false,
                    'status' => 'approved',
                ],
                [
                    'file' => 'friends_golden.jpg',
                    'original' => 'golden_hour_chuckle.jpg',
                    'uploader' => 'Sofi & Co',
                    'caption' => 'Laughter that felt like pure sunshine. Grateful for these moments.',
                    'featured' => false,
                    'status' => 'approved',
                ],
                [
                    'file' => 'coffee_journal.jpg',
                    'original' => 'morning_journal_blooms.jpg',
                    'uploader' => 'Belle',
                    'caption' => 'Slow morning coffee, journal pages, and fresh floral breeze ☕🌸',
                    'featured' => false,
                    'status' => 'approved',
                ],
                [
                    'file' => 'beach_twilight.jpg',
                    'original' => 'twilight_stroll.jpg',
                    'uploader' => 'Hana',
                    'caption' => 'Barefoot walks along the shore as the twilight fades into deep plum.',
                    'featured' => false,
                    'status' => 'approved',
                ],
            ];

            foreach ($sampleData as $item) {
                $fullPath = storage_path('app/public/photos/' . $item['file']);
                $size = file_exists($fullPath) ? filesize($fullPath) : 0;
                $dimensions = file_exists($fullPath) ? @getimagesize($fullPath) : false;

                Photo::create([
                    'file_path' => 'photos/' . $item['file'],
                    'original_filename' => $item['original'],
                    'uploader_name' => $item['uploader'],
                    'caption' => $item['caption'],
                    'status' => $item['status'],
                    'file_size' => $size,
                    'mime_type' => 'image/jpeg',
                    'width' => $dimensions ? $dimensions[0] : 800,
                    'height' => $dimensions ? $dimensions[1] : 1000,
                    'downloads_count' => rand(3, 24),
                    'is_featured' => $item['featured'],
                    'created_at' => now()->subMinutes(rand(10, 3600)),
                ]);
            }
        }
    }
}
