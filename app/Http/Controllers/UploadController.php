<?php

namespace App\Http\Controllers;

use App\Models\GallerySetting;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    public function create()
    {
        $maxMb = (int) GallerySetting::get('max_upload_size_mb', '15');
        $requireModeration = GallerySetting::get('require_moderation', '0') === '1';

        return view('pages.upload', compact('maxMb', 'requireModeration'));
    }

    public function store(Request $request)
    {
        $maxMb = (int) GallerySetting::get('max_upload_size_mb', '15');
        $maxKb = $maxMb * 1024;

        $request->validate([
            'photo' => [
                'required',
                'file',
                'image',
                'mimes:jpeg,png,jpg,webp,gif',
                "max:{$maxKb}",
            ],
            'uploader_name' => 'nullable|string|max:60',
            'caption' => 'nullable|string|max:500',
        ], [
            'photo.required' => 'Please select a photo to share your moment.',
            'photo.image' => 'The file uploaded must be a valid image.',
            'photo.mimes' => 'We accept JPG, JPEG, PNG, WEBP, and GIF photos.',
            'photo.max' => "Photo size should not exceed {$maxMb} MB.",
        ]);

        $file = $request->file('photo');
        $originalFilename = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $safeExtension = strtolower(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'webp', 'gif']) ? $extension : 'jpg');
        
        $randomName = 'keu_' . Str::random(24) . '.' . $safeExtension;
        
        // Store on public disk inside photos directory
        $filePath = $file->storeAs('photos', $randomName, 'public');

        // Extract image dimensions and metadata safely
        $fullPath = storage_path('app/public/' . $filePath);
        $fileSize = file_exists($fullPath) ? filesize($fullPath) : $file->getSize();
        $dimensions = file_exists($fullPath) ? @getimagesize($fullPath) : false;
        
        $width = $dimensions ? $dimensions[0] : null;
        $height = $dimensions ? $dimensions[1] : null;
        $mimeType = $dimensions ? $dimensions['mime'] : $file->getClientMimeType();

        $requireModeration = GallerySetting::get('require_moderation', '0') === '1';
        $status = $requireModeration ? 'pending' : 'approved';

        $photo = Photo::create([
            'file_path' => $filePath,
            'original_filename' => $originalFilename,
            'uploader_name' => trim($request->input('uploader_name', '')) ?: null,
            'caption' => trim($request->input('caption', '')) ?: null,
            'status' => $status,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'width' => $width,
            'height' => $height,
            'downloads_count' => 0,
            'is_featured' => false,
        ]);

        $successMessage = $requireModeration
            ? 'Your moment has been uploaded and is waiting for gentle review by the curator ♡'
            : 'Your moment is now part of our little collection ♡';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'photo' => $photo,
                'moderation' => $requireModeration,
                'gallery_url' => route('gallery.index'),
            ]);
        }

        return redirect()->route('upload.create')->with([
            'upload_success' => true,
            'message' => $successMessage,
            'uploaded_photo' => $photo,
        ]);
    }
}
