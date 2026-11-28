<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'KEUWUWUW — little moments, big memories.')</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

  <!-- Core Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/keuwuwuw.css') }}">
  @stack('styles')
</head>
<body>

  <!-- Announcement Bar (optional) -->
  @if(\App\Models\GallerySetting::get('announcement_active', '0') === '1' && !empty(\App\Models\GallerySetting::get('announcement_text')))
    <div style="background: linear-gradient(90deg, #F1DDE1, #E9D9E7); padding: 0.45rem 1rem; text-align: center; font-size: 0.8rem; font-weight: 500; color: #725568; letter-spacing: 0.02em; border-bottom: 1px solid rgba(198, 160, 178, 0.3);">
      <span>✨ {{ \App\Models\GallerySetting::get('announcement_text') }}</span>
    </div>
  @endif

  <!-- Top Header -->
  <header class="keu-header">
    <div class="keu-container">
      <div class="keu-nav-inner">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="keu-logo">
          {{ \App\Models\GallerySetting::get('gallery_title', 'KEUWUWUW') }}
          <span class="heart">♡</span>
        </a>

        <!-- Desktop Navigation -->
        <nav class="keu-desktop-nav">
          <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
          <a href="{{ route('gallery.index') }}" class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">Explore Gallery</a>
          <a href="{{ route('qr.show') }}" class="nav-link {{ request()->routeIs('qr.*') ? 'active' : '' }}">QR Code</a>
          
          @auth
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-dusty">Admin Panel</a>
          @else
            <a href="{{ route('login') }}" class="nav-link text-muted" title="Curator Login" style="font-size: 0.82rem;">Sign In</a>
          @endauth

          <a href="{{ route('upload.create') }}" class="nav-cta-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"></path>
              <polyline points="17 8 12 3 7 8"></polyline>
              <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            Upload Photo
          </a>
        </nav>

        <!-- Mobile Header Actions -->
        <div class="mobile-header-actions">
          <a href="{{ route('upload.create') }}" class="btn-keu btn-primary" style="padding: 0.45rem 0.95rem; font-size: 0.82rem;">
            Upload
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Flash Messages -->
  <div class="keu-container" style="margin-top: 1rem;">
    @if(session('status'))
      <div class="alert-keu alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span>{{ session('status') }}</span>
      </div>
    @endif
    @if(session('success'))
      <div class="alert-keu alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span>{{ session('success') }}</span>
      </div>
    @endif
    @if($errors->any())
      <div class="alert-keu alert-danger">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif
  </div>

  <!-- Main Body Content -->
  <main class="main-content">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="keu-footer">
    <div class="keu-container">
      <div class="footer-logo">{{ \App\Models\GallerySetting::get('gallery_title', 'KEUWUWUW') }} ♡</div>
      <div class="footer-tagline">“{{ \App\Models\GallerySetting::get('gallery_tagline', 'little moments, big memories.') }}”</div>
      <p style="font-size: 0.85rem; color: var(--text-secondary); max-width: 480px; margin: 0 auto 1.5rem;">
        A warm aesthetic sanctuary for shared photographs, heartfelt notes, and cherished everyday stories.
      </p>
      <div class="footer-copy">
        &copy; {{ date('Y') }} KEUWUWUW. Handcrafted with love & memories.
      </div>
    </div>
  </footer>

  <!-- Mobile Bottom Navigation Bar (as seen in moodboard) -->
  <nav class="keu-bottom-nav">
    <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
        <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span>Home</span>
    </a>

    <a href="{{ route('gallery.index') }}" class="bottom-nav-item {{ request()->routeIs('gallery.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
        <circle cx="8.5" cy="8.5" r="1.5"></circle>
        <polyline points="21 15 16 10 5 21"></polyline>
      </svg>
      <span>Gallery</span>
    </a>

    <!-- Center Camera Upload Button -->
    <a href="{{ route('upload.create') }}" class="bottom-nav-item upload-highlight {{ request()->routeIs('upload.*') ? 'active' : '' }}">
      <div class="icon-wrapper">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
          <circle cx="12" cy="13" r="4"></circle>
        </svg>
      </div>
      <span>Upload</span>
    </a>

    <a href="{{ route('qr.show') }}" class="bottom-nav-item {{ request()->routeIs('qr.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="3" width="7" height="7"></rect>
        <rect x="14" y="3" width="7" height="7"></rect>
        <rect x="14" y="14" width="7" height="7"></rect>
        <rect x="3" y="14" width="7" height="7"></rect>
      </svg>
      <span>QR Code</span>
    </a>

    @auth
      <a href="{{ route('admin.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="3"></circle>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
        <span>Admin</span>
      </a>
    @else
      <a href="{{ route('login') }}" class="bottom-nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
        <span>Sign In</span>
      </a>
    @endauth
  </nav>

  <!-- Photo Viewer Modal Component -->
  <div id="photoViewerModal" class="photo-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="photo-modal-box">
      <!-- Photo Column -->
      <div class="photo-modal-img-col">
        <img id="modalImage" src="" alt="Memory Photo">
      </div>

      <!-- Info Column -->
      <div class="photo-modal-info-col">
        <div>
          <!-- Header with Close & Position -->
          <div class="photo-modal-header">
            <span id="modalCounter" class="label-caps" style="color: var(--accent-dusty-plum);">1 / 1</span>
            <button id="modalCloseBtn" class="modal-close-btn" aria-label="Close photo view">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
          </div>

          <!-- Uploader Info -->
          <div class="modal-uploader-wrap">
            <div id="modalAvatar" class="uploader-avatar">A</div>
            <div class="uploader-text">
              <h4 id="modalUploader">Anonymous Memory</h4>
              <p id="modalDate">April 22, 2025</p>
            </div>
          </div>

          <!-- Caption -->
          <div id="modalCaption" class="modal-caption-text">
            “A moment captured in time.”
          </div>
        </div>

        <div>
          <!-- Action Buttons (Download & Share) -->
          <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
            <a id="modalDownloadBtn" href="#" class="btn-keu btn-primary" style="flex: 1;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
              </svg>
              Download Photo
            </a>

            <button type="button" id="modalShareBtn" class="btn-keu btn-secondary" title="Copy shareable link" style="padding: 0.72rem 1rem;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path>
                <polyline points="16 6 12 2 8 6"></polyline>
                <line x1="12" y1="2" x2="12" y2="15"></line>
              </svg>
            </button>
          </div>

          <!-- Prev / Next Navigation -->
          <div class="modal-nav-bar">
            <button id="modalPrevBtn" class="nav-arrow-btn" aria-label="Previous photo">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <span style="font-family: var(--font-handwriting); font-size: 1.15rem; color: var(--accent-dusty-plum);">Cherished Moment ♡</span>
            <button id="modalNextBtn" class="nav-arrow-btn" aria-label="Next photo">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="{{ asset('js/keuwuwuw.js') }}"></script>
  @stack('scripts')
</body>
</html>
