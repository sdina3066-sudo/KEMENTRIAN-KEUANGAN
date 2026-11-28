<?php

namespace App\Http\Controllers;

use App\Models\GallerySetting;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPhotos = Photo::count();
        $approvedCount = Photo::approved()->count();
        $pendingCount = Photo::pending()->count();
        $rejectedCount = Photo::where('status', 'rejected')->count();

        $totalContributors = Photo::whereNotNull('uploader_name')
            ->where('uploader_name', '!=', '')
            ->distinct('uploader_name')
            ->count('uploader_name');
            
        if ($totalContributors === 0 && $totalPhotos > 0) {
            $totalContributors = 1;
        }

        $totalDownloads = (int) Photo::sum('downloads_count');

        // Calculate storage used in bytes
        $storageBytes = (int) Photo::sum('file_size');
        if ($storageBytes >= 1073741824) {
            $storageUsed = number_format($storageBytes / 1073741824, 2) . ' GB';
        } elseif ($storageBytes >= 1048576) {
            $storageUsed = number_format($storageBytes / 1048576, 1) . ' MB';
        } else {
            $storageUsed = number_format($storageBytes / 1024, 0) . ' KB';
        }

        $latestPhoto = Photo::latest()->first();
        $latestUploadTime = $latestPhoto ? $latestPhoto->created_at->diffForHumans() : 'Never';

        $latestPhotos = Photo::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalPhotos',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'totalContributors',
            'totalDownloads',
            'storageUsed',
            'latestUploadTime',
            'latestPhotos'
        ));
    }

    public function photos(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('q', '');

        $query = Photo::query();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('caption', 'like', "%{$search}%")
                  ->orWhere('uploader_name', 'like', "%{$search}%")
                  ->orWhere('original_filename', 'like', "%{$search}%");
            });
        }

        $photos = $query->latest()->paginate(20)->withQueryString();
        $pendingCount = Photo::pending()->count();

        return view('admin.photos.index', compact('photos', 'status', 'search', 'pendingCount'));
    }

    public function pending()
    {
        $photos = Photo::pending()->latest()->paginate(15);
        return view('admin.photos.pending', compact('photos'));
    }

    public function approve(Photo $photo)
    {
        $photo->update(['status' => 'approved']);
        return back()->with('success', "Memory #{$photo->id} has been approved and published to gallery! ♡");
    }

    public function reject(Photo $photo)
    {
        $photo->update(['status' => 'rejected']);
        return back()->with('success', "Memory #{$photo->id} has been rejected.");
    }

    public function toggleFeatured(Photo $photo)
    {
        $photo->update(['is_featured' => !$photo->is_featured]);
        $status = $photo->is_featured ? 'marked as featured' : 'unmarked from featured';
        return back()->with('success', "Memory #{$photo->id} {$status}! ♡");
    }

    public function destroy(Photo $photo)
    {
        $id = $photo->id;

        // Delete from public disk
        if (!empty($photo->file_path) && Storage::disk('public')->exists($photo->file_path)) {
            Storage::disk('public')->delete($photo->file_path);
        }

        $photo->delete();

        return back()->with('success', "Memory #{$id} has been gently deleted.");
    }

    public function qrcode()
    {
        $targetUrl = GallerySetting::get('gallery_qr_url') ?: route('gallery.index');
        return view('admin.qrcode', compact('targetUrl'));
    }

    public function updateQrcode(Request $request)
    {
        $request->validate([
            'gallery_qr_url' => 'nullable|url',
        ]);

        GallerySetting::set('gallery_qr_url', $request->input('gallery_qr_url'));

        return back()->with('success', 'Gallery QR Code URL updated successfully! ♡');
    }

    public function settings()
    {
        $settings = [
            'require_moderation' => GallerySetting::get('require_moderation', '0'),
            'max_upload_size_mb' => GallerySetting::get('max_upload_size_mb', '15'),
            'gallery_title' => GallerySetting::get('gallery_title', 'KEUWUWUW'),
            'gallery_tagline' => GallerySetting::get('gallery_tagline', 'little moments, big memories.'),
            'gallery_subtext' => GallerySetting::get('gallery_subtext', 'A little space where everyone can share, collect and keep their favorite moments together.'),
            'announcement_active' => GallerySetting::get('announcement_active', '1'),
            'announcement_text' => GallerySetting::get('announcement_text', 'Welcome to KEUWUWUW! Feel free to share your special moments with us ♡'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'gallery_title' => 'required|string|max:100',
            'gallery_tagline' => 'required|string|max:150',
            'max_upload_size_mb' => 'required|integer|min:1|max:50',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        GallerySetting::set('require_moderation', $request->has('require_moderation') ? '1' : '0');
        GallerySetting::set('max_upload_size_mb', (string) $request->input('max_upload_size_mb'));
        GallerySetting::set('gallery_title', $request->input('gallery_title'));
        GallerySetting::set('gallery_tagline', $request->input('gallery_tagline'));
        GallerySetting::set('gallery_subtext', $request->input('gallery_subtext'));
        GallerySetting::set('announcement_active', $request->has('announcement_active') ? '1' : '0');
        GallerySetting::set('announcement_text', $request->input('announcement_text'));

        // Update admin password if provided
        if (!empty($request->input('password'))) {
            /** @var User $user */
            $user = auth()->user();
            $user->update([
                'password' => Hash::make($request->input('password')),
            ]);
        }

        return back()->with('success', 'Gallery settings saved successfully! ♡');
    }
}
