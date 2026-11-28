<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_path',
        'original_filename',
        'uploader_name',
        'caption',
        'status',
        'file_size',
        'mime_type',
        'width',
        'height',
        'downloads_count',
        'is_featured',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'downloads_count' => 'integer',
        'is_featured' => 'boolean',
    ];

    protected $appends = [
        'url',
        'display_uploader',
        'formatted_date',
        'formatted_size',
        'aspect_ratio',
    ];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function getDisplayUploaderAttribute(): string
    {
        return !empty(trim($this->uploader_name ?? '')) ? $this->uploader_name : 'Anonymous Memory';
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('M d, Y') : '';
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    public function getAspectRatioAttribute(): float
    {
        if ($this->width && $this->height && $this->height > 0) {
            return round($this->width / $this->height, 2);
        }
        return 1.0;
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
