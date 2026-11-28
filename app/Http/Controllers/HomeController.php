<?php

namespace App\Http\Controllers;

use App\Models\GallerySetting;
use App\Models\Photo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalPhotos = Photo::approved()->count();
        
        $totalContributors = Photo::approved()
            ->whereNotNull('uploader_name')
            ->where('uploader_name', '!=', '')
            ->distinct('uploader_name')
            ->count('uploader_name');
            
        // If there are anonymous uploaders, count at least 1 or add 1
        $anonymousCount = Photo::approved()
            ->where(function($q) {
                $q->whereNull('uploader_name')->orWhere('uploader_name', '');
            })->exists();
        if ($anonymousCount && $totalContributors === 0) {
            $totalContributors = 1;
        }

        $latestPhoto = Photo::approved()->latest()->first();

        // Featured memories
        $featuredPhotos = Photo::approved()
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        if ($featuredPhotos->isEmpty()) {
            $featuredPhotos = Photo::approved()->latest()->take(6)->get();
        }

        // Hero collage photos (up to 4 for the scrapbook frame composition)
        $heroPhotos = Photo::approved()->latest()->take(4)->get();

        $settings = [
            'title' => GallerySetting::get('gallery_title', 'KEUWUWUW'),
            'tagline' => GallerySetting::get('gallery_tagline', 'little moments, big memories.'),
            'subtext' => GallerySetting::get('gallery_subtext', 'A little space where everyone can share, collect and keep their favorite moments together.'),
            'announcement_active' => GallerySetting::get('announcement_active', '0') === '1',
            'announcement_text' => GallerySetting::get('announcement_text', ''),
        ];

        return view('pages.home', compact(
            'totalPhotos',
            'totalContributors',
            'latestPhoto',
            'featuredPhotos',
            'heroPhotos',
            'settings'
        ));
    }
}
