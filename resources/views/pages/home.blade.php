@extends('layouts.app')

@section('title', 'KEUWUWUW — little moments, big memories.')

@section('content')

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="keu-container">
      <div class="hero-grid">
        
        <!-- Left: Text & CTA -->
        <div class="hero-text-col">
          <div class="hero-badge-wrap">
            <span class="badge-keu">
              <span class="font-handwriting" style="font-size: 1.1rem; color: var(--accent-dusty-plum);">Aesthetic Memory Garden</span>
              <span>🌸</span>
            </span>
          </div>

          <h1 class="hero-title">
            Little moments,<br>
            <span class="editorial-italic" style="color: var(--accent-dusty-plum);">big memories.</span>
          </h1>

          <p class="hero-quote">
            “Collect the moments. Keep the memories.”
          </p>

          <p class="hero-subtext">
            {{ $settings['subtext'] ?? 'A little space where everyone can share, collect and keep their favorite moments together.' }}
          </p>

          <div class="hero-actions">
            <a href="{{ route('gallery.index') }}" class="btn-keu btn-primary">
              <span>Explore Gallery</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </a>

            <a href="{{ route('upload.create') }}" class="btn-keu btn-secondary">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span>Upload Your Photo</span>
            </a>
          </div>
        </div>

        <!-- Right: Scrapbook Polaroid Collage (matching the moodboard image) -->
        <div class="hero-collage-wrap">
          <div class="polaroid-stack">
            <!-- Decorative Stickers -->
            <div class="scrapbook-sticker sticker-ribbon">🎀</div>
            <div class="scrapbook-sticker sticker-sparkle" style="top: 20px; right: -10px;">✦</div>
            <div class="scrapbook-sticker sticker-heart" style="bottom: 40px; right: 10px;">♡</div>

            @if(isset($heroPhotos[0]))
              <!-- Polaroid 1 (Left tilt) -->
              <div class="polaroid-card card-stack-1" onclick="openPhotoModal({{ $heroPhotos[0]->id }})">
                <div class="washi-tape"></div>
                <img src="{{ $heroPhotos[0]->url }}" alt="{{ $heroPhotos[0]->caption ?? 'Memory' }}" loading="eager">
                <div class="polaroid-caption">{{ $heroPhotos[0]->display_uploader }} ♡</div>
              </div>
            @endif

            @if(isset($heroPhotos[1]))
              <!-- Polaroid 2 (Right tilt) -->
              <div class="polaroid-card card-stack-2" onclick="openPhotoModal({{ $heroPhotos[1]->id }})">
                <div class="washi-tape washi-tape-gold"></div>
                <img src="{{ $heroPhotos[1]->url }}" alt="{{ $heroPhotos[1]->caption ?? 'Memory' }}" loading="eager">
                <div class="polaroid-caption">Good Memories ♡</div>
              </div>
            @endif

            @if(isset($heroPhotos[2]))
              <!-- Polaroid 3 (Center foreground) -->
              <div class="polaroid-card card-stack-3" onclick="openPhotoModal({{ $heroPhotos[2]->id }})">
                <img src="{{ $heroPhotos[2]->url }}" alt="{{ $heroPhotos[2]->caption ?? 'Memory' }}" loading="eager">
                <div class="polaroid-caption">{{ $heroPhotos[2]->caption ? Str::limit($heroPhotos[2]->caption, 18) : 'Sweet Moment' }}</div>
              </div>
            @endif
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Memory Statistics Section -->
  <section class="stats-section">
    <div class="keu-container">
      <div class="stats-grid">
        <!-- Photos count -->
        <div class="stat-item">
          <div class="stat-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
              <circle cx="8.5" cy="8.5" r="1.5"></circle>
              <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
          </div>
          <div class="stat-number">{{ $totalPhotos }}</div>
          <div class="stat-label">Photos Shared</div>
        </div>

        <!-- Contributors count -->
        <div class="stat-item">
          <div class="stat-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
          </div>
          <div class="stat-number">{{ $totalContributors }}</div>
          <div class="stat-label">Contributors</div>
        </div>

        <!-- Latest Upload -->
        <div class="stat-item">
          <div class="stat-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
          </div>
          <div class="stat-number" style="font-size: 1.35rem; margin-top: 0.25rem;">
            {{ $latestPhoto ? $latestPhoto->created_at->diffForHumans(null, true) : 'Ready' }}
          </div>
          <div class="stat-label">Last Upload</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Editorial Quote Introduction -->
  <section class="quote-intro-section">
    <div class="keu-container">
      <div style="display: inline-block; margin-bottom: 0.5rem; color: var(--accent-mauve); font-size: 1.5rem;">♡</div>
      <h2 class="quote-intro-title">
        “Every picture holds a little piece of a story.”
      </h2>
      <p class="quote-intro-sub">
        a gentle reminder that ordinary days hold the sweetest warmth.
      </p>
    </div>
  </section>

  <!-- Featured Memories Section -->
  <section class="featured-section">
    <div class="keu-container">
      <div class="section-header-flex">
        <div>
          <span class="label-caps">Curated Highlights</span>
          <h3 class="section-title">Featured Memories</h3>
        </div>
        <a href="{{ route('gallery.index') }}" class="see-all-link">
          <span>See all</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
      </div>

      @if($featuredPhotos->isEmpty())
        <div style="text-align: center; padding: 3rem 1rem; background: var(--bg-paper); border-radius: var(--radius-lg); border: 1px dashed var(--border-soft);">
          <p style="font-family: var(--font-handwriting); font-size: 1.4rem; color: var(--accent-dusty-plum); margin-bottom: 0.5rem;">Nothing here yet, but every collection starts with one little moment.</p>
          <a href="{{ route('upload.create') }}" class="btn-keu btn-primary">Upload the first memory ♡</a>
        </div>
      @else
        <div class="featured-grid">
          @foreach($featuredPhotos as $photo)
            <div class="memory-card" onclick="openPhotoModal({{ $photo->id }})">
              <div class="memory-card-img-wrap" style="aspect-ratio: 4/5;">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Featured Memory' }}" loading="lazy">
                
                <!-- Hover Overlay -->
                <div class="card-overlay">
                  <div class="card-overlay-top">
                    <a href="{{ route('photos.download', $photo) }}" class="quick-download-btn" title="Download original photo">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    </a>
                  </div>
                  <div class="card-overlay-bottom">
                    <span class="overlay-uploader">by {{ $photo->display_uploader }}</span>
                    <span class="overlay-date">{{ $photo->formatted_date }}</span>
                  </div>
                </div>
              </div>

              <div class="memory-card-body">
                @if($photo->caption)
                  <p class="memory-card-caption">“{{ $photo->caption }}”</p>
                @endif
                <div class="memory-card-meta">
                  <span>{{ $photo->display_uploader }}</span>
                  <span>{{ $photo->formatted_date }}</span>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <!-- Call to Action Banner -->
  <section style="padding: 4rem 0 5.5rem;">
    <div class="keu-container">
      <div style="background: linear-gradient(135deg, #FFF6F0 0%, #F5E6EC 100%); border-radius: var(--radius-xl); padding: 3rem 1.5rem; text-align: center; border: 1px solid var(--border-soft); box-shadow: var(--shadow-sm); position: relative; overflow: hidden;">
        
        <div style="position: absolute; top: -15px; right: 25px; font-size: 3rem; opacity: 0.25; user-select: none;">🌸</div>
        <div style="position: absolute; bottom: -10px; left: 25px; font-size: 2.5rem; opacity: 0.25; user-select: none;">✨</div>

        <span class="label-caps" style="color: var(--accent-dusty-plum);">Join Our Digital Scrapbook</span>
        <h3 style="font-size: 2.2rem; color: var(--accent-deep-plum); margin: 0.5rem 0 0.85rem;">
          Have a moment to share?
        </h3>
        <p style="font-size: 0.98rem; color: var(--text-secondary); max-width: 460px; margin: 0 auto 1.75rem;">
          Every snapshot, sunset, or smiling face is a piece of art that belongs in our shared sanctuary.
        </p>

        <a href="{{ route('upload.create') }}" class="btn-keu btn-primary" style="padding: 0.85rem 2rem; font-size: 1rem;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="17 8 12 3 7 8"></polyline>
            <line x1="12" y1="3" x2="12" y2="15"></line>
          </svg>
          Add Your Memory ♡
        </a>
      </div>
    </div>
  </section>

@endsection
