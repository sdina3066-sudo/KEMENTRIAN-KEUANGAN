@extends('layouts.app')

@section('title', ($photo->caption ? Str::limit($photo->caption, 40) : 'Memory #' . $photo->id) . ' — KEUWUWUW')

@section('content')
  <div class="keu-container" style="padding-top: 2.5rem; padding-bottom: 4rem;">
    
    <div style="margin-bottom: 1.5rem;">
      <a href="{{ route('gallery.index') }}" class="see-all-link" style="display: inline-flex; align-items: center; gap: 0.4rem;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
        <span>Back to Collected Moments</span>
      </a>
    </div>

    <div class="photo-modal-box" style="margin: 0 auto; box-shadow: var(--shadow-polaroid); border-radius: var(--radius-xl);">
      <!-- Photo Image -->
      <div class="photo-modal-img-col" style="min-height: 400px; background: #FAF1F3;">
        <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Memory Photo' }}" style="max-height: 70vh;">
      </div>

      <!-- Details -->
      <div class="photo-modal-info-col" style="padding: 2.5rem;">
        <div>
          <div class="photo-modal-header">
            <span class="label-caps" style="color: var(--accent-dusty-plum);">
              Memory {{ $currentPosition }} of {{ $totalPhotos }}
            </span>
            <span class="badge-keu">{{ $photo->formatted_size }}</span>
          </div>

          <div class="modal-uploader-wrap">
            <div class="uploader-avatar">
              {{ strtoupper(substr($photo->display_uploader, 0, 1)) }}
            </div>
            <div class="uploader-text">
              <h4>{{ $photo->display_uploader }}</h4>
              <p>{{ $photo->formatted_date }}</p>
            </div>
          </div>

          <div class="modal-caption-text">
            “{{ $photo->caption ?: 'A quiet, cherished moment in time.' }}”
          </div>
        </div>

        <div>
          <a href="{{ route('photos.download', $photo) }}" class="btn-keu btn-primary" style="width: 100%; margin-bottom: 1.25rem;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
              <polyline points="7 10 12 15 17 10"></polyline>
              <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Download Original Photo ({{ $photo->downloads_count }} downloads)
          </a>

          <div class="modal-nav-bar">
            @if($prevPhoto)
              <a href="{{ route('photos.show', $prevPhoto) }}" class="nav-arrow-btn" title="Previous memory">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
              </a>
            @else
              <button class="nav-arrow-btn" disabled>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
              </button>
            @endif

            <span style="font-family: var(--font-handwriting); font-size: 1.2rem; color: var(--accent-dusty-plum);">Cherished Moment ♡</span>

            @if($nextPhoto)
              <a href="{{ route('photos.show', $nextPhoto) }}" class="nav-arrow-btn" title="Next memory">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            @else
              <button class="nav-arrow-btn" disabled>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </button>
            @endif
          </div>
        </div>

      </div>
    </div>

  </div>
@endsection
