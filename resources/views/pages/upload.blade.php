@extends('layouts.app')

@section('title', 'Add a little moment — KEUWUWUW Upload')

@section('content')
  <div class="keu-container" style="padding-top: 2rem; padding-bottom: 5rem;">
    
    <!-- Upload Card Container -->
    <div class="upload-card-wrap">
      
      <!-- Check for Upload Success Flash State -->
      @if(session('upload_success'))
        <div style="text-align: center; padding: 1.5rem 0;">
          <div style="width: 72px; height: 72px; border-radius: 50%; background: #DCFCE7; color: #166534; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 2rem;">
            ✓
          </div>

          <span class="label-caps" style="color: var(--accent-dusty-plum);">Memory Preserved</span>
          <h2 style="font-size: 2rem; color: var(--accent-deep-plum); margin: 0.5rem 0 0.75rem;">
            Thank you! ♡
          </h2>
          <p style="font-size: 1rem; color: var(--text-secondary); max-width: 440px; margin: 0 auto 1.75rem;">
            {{ session('message', 'Your moment is now part of our little collection.') }}
          </p>

          @if(session('uploaded_photo'))
            <div style="max-width: 260px; margin: 0 auto 2rem; background: #fff; padding: 10px 10px 24px; border-radius: var(--radius-xs); box-shadow: var(--shadow-polaroid); border: 1px solid var(--border-soft);">
              <img src="{{ session('uploaded_photo')->url }}" alt="Uploaded memory" style="width: 100%; border-radius: 2px;">
              <p style="font-family: var(--font-handwriting); font-size: 1.15rem; color: var(--accent-deep-plum); margin-top: 8px;">
                {{ session('uploaded_photo')->caption ?: 'Cherished Memory ♡' }}
              </p>
            </div>
          @endif

          <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('gallery.index') }}" class="btn-keu btn-primary">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
              View in Gallery
            </a>
            <a href="{{ route('upload.create') }}" class="btn-keu btn-secondary">
              Upload Another
            </a>
          </div>
        </div>

      @else
        <!-- Upload Form Header -->
        <div style="text-align: center; margin-bottom: 2rem;">
          <span class="label-caps">Share a memory</span>
          <h1 style="font-size: 2.2rem; color: var(--accent-deep-plum); margin: 0.35rem 0 0.5rem;">
            Add a little moment.
          </h1>
          <p style="font-family: var(--font-serif); font-size: 1.05rem; font-style: italic; color: var(--accent-dusty-plum);">
            Your photo becomes part of our collection.
          </p>
        </div>

        <form id="photoUploadForm" action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <!-- Hidden File Input -->
          <input type="file" 
                 id="photoInput" 
                 name="photo" 
                 accept="image/jpeg,image/png,image/webp,image/gif" 
                 capture="environment" 
                 style="display: none;" 
                 required>

          <!-- Aesthetic Drag & Drop Area with Cute Moodboard Camera Illustration -->
          <div id="uploadDropzone" class="upload-dropzone">
            <!-- Illustrated Pastel Camera with Heart lens -->
            <div class="dropzone-camera-icon">
              <svg width="84" height="84" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Camera Body -->
                <rect x="15" y="30" width="70" height="52" rx="14" fill="#F1DDE1" stroke="#9C788D" stroke-width="3"/>
                <!-- Top Flash / Button -->
                <rect x="35" y="20" width="30" height="10" rx="4" fill="#D5B6C5" stroke="#9C788D" stroke-width="3"/>
                <circle cx="28" cy="40" r="4" fill="#C5A56A"/>
                <!-- Big Lens -->
                <circle cx="50" cy="56" r="20" fill="#FFFFFF" stroke="#9C788D" stroke-width="3"/>
                <circle cx="50" cy="56" r="14" fill="#FAF1F3"/>
                <!-- Heart in Lens -->
                <path d="M50 63L45 58C43.2 56.2 43.2 53.3 45 51.5C46.8 49.7 49.7 49.7 51.5 51.5L50 53L48.5 51.5C50.3 49.7 53.2 49.7 55 51.5C56.8 53.3 56.8 56.2 55 58L50 63Z" fill="#C6A0B2"/>
                <!-- Little floating sparkles -->
                <path d="M85 24L87 29L92 31L87 33L85 38L83 33L78 31L83 29L85 24Z" fill="#C5A56A"/>
                <path d="M12 24C12 24 16 20 18 24C20 28 12 32 12 32C12 32 4 28 6 24C8 20 12 24 12 24Z" fill="#E9D9E7"/>
              </svg>
            </div>
            
            <div class="dropzone-title">Drop your photo here</div>
            <div class="dropzone-sub">or click to choose from your gallery / camera</div>
            <div style="font-size: 0.76rem; color: var(--text-muted); margin-top: 0.75rem;">
              Supports JPG, PNG, WEBP, GIF up to {{ $maxMb }} MB
            </div>
          </div>

          <!-- Selected Image Preview Box -->
          <div id="uploadPreviewBox" class="upload-preview-box">
            <div class="preview-img-wrap">
              <img id="previewImg" src="" alt="Selected Preview">
            </div>
            <div class="preview-meta">
              <div>
                <strong id="previewFilename" style="color: var(--accent-deep-plum); display: block;">photo.jpg</strong>
                <span id="previewFilesize" class="text-muted">1.2 MB</span>
              </div>
              <button type="button" id="removePreviewBtn" class="btn-keu btn-secondary" style="padding: 0.35rem 0.85rem; font-size: 0.8rem;">
                Change Photo
              </button>
            </div>
          </div>

          <!-- Form Fields -->
          <div class="form-group" style="margin-top: 1.75rem;">
            <label for="uploader_name" class="form-label">
              Your Name <span class="text-muted" style="font-weight: 400;">(optional)</span>
            </label>
            <input type="text" 
                   id="uploader_name" 
                   name="uploader_name" 
                   value="{{ old('uploader_name') }}" 
                   placeholder="e.g. Jane Doe" 
                   class="form-input" 
                   maxlength="60">
          </div>

          <div class="form-group">
            <label for="caption" class="form-label">
              Caption <span class="text-muted" style="font-weight: 400;">(optional)</span>
            </label>
            <textarea id="caption" 
                      name="caption" 
                      placeholder="Share a little story or what made this moment special..." 
                      class="form-textarea" 
                      maxlength="500">{{ old('caption') }}</textarea>
          </div>

          <!-- Moderation note if enabled -->
          @if($requireModeration)
            <div style="background: var(--accent-blush-subtle); padding: 0.85rem 1rem; border-radius: var(--radius-md); font-size: 0.82rem; color: var(--accent-deep-plum); border: 1px solid var(--border-delicate); margin-bottom: 1.5rem;">
              <span>🌸 Note: Curator moderation is currently enabled. Your memory will be displayed after a gentle review.</span>
            </div>
          @else
            <div style="font-size: 0.8rem; color: var(--text-muted); text-align: center; margin-bottom: 1.5rem;">
              <span>Photos uploaded will be visible in the public gallery and may be downloaded by visitors ♡</span>
            </div>
          @endif

          <!-- Progress feedback -->
          <div id="uploadProgressBox" class="upload-progress-box">
            <div style="display: flex; justify-content: space-between; font-size: 0.82rem; color: var(--accent-deep-plum);">
              <span id="uploadProgressText">Saving your memory... 0%</span>
              <span>🌸</span>
            </div>
            <div class="upload-progress-bar">
              <div id="uploadProgressFill" class="upload-progress-fill"></div>
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" id="uploadSubmitBtn" class="btn-keu btn-primary" style="width: 100%; padding: 0.85rem; font-size: 1.05rem; margin-top: 1rem;">
            <span>Upload Photo</span>
            <span style="font-family: var(--font-handwriting); font-size: 1.3rem;">♡</span>
          </button>
        </form>
      @endif

    </div>

  </div>
@endsection
