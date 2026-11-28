<?php

namespace App\Http\Controllers;

use App\Models\GallerySetting;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $search = $request->get('q', '');

        $query = Photo::approved();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('caption', 'like', "%{$search}%")
                  ->orWhere('uploader_name', 'like', "%{$search}%");
            });
        }

        switch ($filter) {
            case 'latest':
                $query->latest();
                break;
            case 'popular':
                $query->orderBy('downloads_count', 'desc')->latest();
                break;
            case 'featured':
                $query->where('is_featured', true)->latest();
                break;
            default: // all
                $query->latest();
                break;
        }

        $totalApproved = Photo::approved()->count();
        $photos = $query->paginate(24)->withQueryString();

        $settings = [
            'title' => GallerySetting::get('gallery_title', 'KEUWUWUW'),
            'tagline' => GallerySetting::get('gallery_tagline', 'little moments, big memories.'),
        ];

        return view('pages.gallery', compact('photos', 'filter', 'search', 'totalApproved', 'settings'));
    }

    public function show(Request $request, Photo $photo)
    {
        if ($photo->status !== 'approved' && !auth()->check()) {
            abort(404);
        }

        // Find previous and next photo IDs within approved photos
        $prevPhoto = Photo::approved()
            ->where('id', '<', $photo->id)
            ->orderBy('id', 'desc')
            ->first();

        $nextPhoto = Photo::approved()
            ->where('id', '>', $photo->id)
            ->orderBy('id', 'asc')
            ->first();

        $currentPosition = Photo::approved()->where('id', '<=', $photo->id)->count();
        $totalPhotos = Photo::approved()->count();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'id' => $photo->id,
                'url' => $photo->url,
                'uploader_name' => $photo->display_uploader,
                'caption' => $photo->caption,
                'formatted_date' => $photo->formatted_date,
                'formatted_size' => $photo->formatted_size,
                'width' => $photo->width,
                'height' => $photo->height,
                'aspect_ratio' => $photo->aspect_ratio,
                'downloads_count' => $photo->downloads_count,
                'prev_id' => $prevPhoto?->id,
                'next_id' => $nextPhoto?->id,
                'position' => $currentPosition,
                'total' => $totalPhotos,
                'download_url' => route('photos.download', $photo),
            ]);
        }

        return view('pages.photo-detail', compact('photo', 'prevPhoto', 'nextPhoto', 'currentPosition', 'totalPhotos'));
    }

    public function download(Photo $photo): BinaryFileResponse
    {
        $filePath = storage_path('app/public/' . $photo->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'Photo file not found on disk.');
        }

        // Increment downloads counter
        $photo->increment('downloads_count');

        $extension = pathinfo($filePath, PATHINFO_EXTENSION) ?: 'jpg';
        $downloadName = 'KEUWUWUW_moment_' . $photo->id . '.' . $extension;

        return response()->download($filePath, $downloadName, [
            'Content-Type' => $photo->mime_type ?: 'image/jpeg',
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }
}
