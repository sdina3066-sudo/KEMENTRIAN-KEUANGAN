@extends('layouts.app')

@section('title', 'Collected Moments — KEUWUWUW Gallery')

@section('content')
  <section class="gallery-section">
    <div class="keu-container">
      
      <!-- Gallery Header -->
      <div style="text-align: center; margin-bottom: 2.75rem;">
        <span class="label-caps">Curated Photo Journal</span>
        <h1 style="font-size: 2.8rem; margin: 0.35rem 0 0.5rem; color: var(--accent-deep-plum);">
          Collected Moments <span style="font-family: var(--font-handwriting); color: var(--accent-mauve);">♡</span>
        </h1>
        <p style="font-family: var(--font-serif); font-size: 1.15rem; font-style: italic; color: var(--accent-dusty-plum); margin-bottom: 0.75rem;">
          Every photo tells a little story.
        </p>
        <span class="badge-keu">
          <span>{{ $totalApproved }} beautiful {{ Str::plural('memory', $totalApproved) }}</span>
        </span>
      </div>

      <!-- Filter & Search Toolbar -->
      <div class="gallery-filter-bar">
        <!-- Filter pills -->
        <div class="filter-pills">
          <a href="{{ route('gallery.index', array_merge(request()->query(), ['filter' => 'all'])) }}" 
             class="filter-pill {{ $filter === 'all' ? 'active' : '' }}">
            All Photos
          </a>

          <a href="{{ route('gallery.index', array_merge(request()->query(), ['filter' => 'latest'])) }}" 
             class="filter-pill {{ $filter === 'latest' ? 'active' : '' }}">
            Latest
          </a>

          <a href="{{ route('gallery.index', array_merge(request()->query(), ['filter' => 'popular'])) }}" 
             class="filter-pill {{ $filter === 'popular' ? 'active' : '' }}">
            Most Downloaded
          </a>

          <a href="{{ route('gallery.index', array_merge(request()->query(), ['filter' => 'featured'])) }}" 
             class="filter-pill {{ $filter === 'featured' ? 'active' : '' }}">
            Curator's Pick ✨
          </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('gallery.index') }}" class="search-form-wrap">
          <input type="hidden" name="filter" value="{{ $filter }}">
          <span class="search-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search memories..." class="search-input">
        </form>
      </div>

      <!-- Gallery Masonry Content -->
      @if($photos->isEmpty())
        <!-- Empty State (matching moodboard design) -->
        <div style="max-width: 500px; margin: 3rem auto; text-align: center; background: #ffffff; padding: 3rem 2rem; border-radius: var(--radius-xl); border: 1px dashed var(--border-delicate); box-shadow: var(--shadow-sm);">
          <div style="width: 84px; height: 84px; margin: 0 auto 1.25rem;">
            <svg width="84" height="84" viewBox="0 0 100 100" fill="none">
              <rect x="15" y="30" width="70" height="52" rx="14" fill="#F1DDE1" stroke="#9C788D" stroke-width="3"/>
              <rect x="35" y="20" width="30" height="10" rx="4" fill="#D5B6C5" stroke="#9C788D" stroke-width="3"/>
              <circle cx="28" cy="40" r="4" fill="#C5A56A"/>
              <circle cx="50" cy="56" r="20" fill="#FFFFFF" stroke="#9C788D" stroke-width="3"/>
              <circle cx="50" cy="56" r="14" fill="#FAF1F3"/>
              <path d="M50 63L45 58C43.2 56.2 43.2 53.3 45 51.5C46.8 49.7 49.7 49.7 51.5 51.5L50 53L48.5 51.5C50.3 49.7 53.2 49.7 55 51.5C56.8 53.3 56.8 56.2 55 58L50 63Z" fill="#C6A0B2"/>
            </svg>
          </div>
          <h3 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--accent-deep-plum); margin-bottom: 0.5rem;">
            @if(!empty($search))
              No memories found for “{{ $search }}”
            @else
              Nothing here yet
            @endif
          </h3>
          <p style="font-family: var(--font-handwriting); font-size: 1.35rem; color: var(--accent-dusty-plum); margin-bottom: 1.75rem;">
            @if(!empty($search))
              Try searching with another word, or explore all moments.
            @else
              but every collection starts with one little moment.
            @endif
          </p>

          <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
            @if(!empty($search) || $filter !== 'all')
              <a href="{{ route('gallery.index') }}" class="btn-keu btn-secondary">
                View All Memories
              </a>
            @endif
            <a href="{{ route('upload.create') }}" class="btn-keu btn-primary">
              Upload a memory ♡
            </a>
          </div>
        </div>
      @else
        <div class="masonry-columns">
          @foreach($photos as $photo)
            <div class="masonry-item">
              <div class="memory-card" onclick="openPhotoModal({{ $photo->id }})">
                
                <div class="memory-card-img-wrap">
                  <img src="{{ $photo->url }}" 
                       alt="{{ $photo->caption ?? 'Memory Photo' }}" 
                       loading="lazy">

                  <!-- Hover Overlay -->
                  <div class="card-overlay">
                    <div class="card-overlay-top">
                      <a href="{{ route('photos.download', $photo) }}" 
                         class="quick-download-btn" 
                         title="Download original photo">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                          <polyline points="7 10 12 15 17 10"></polyline>
                          <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                      </a>
                    </div>
                    
                    <div class="card-overlay-bottom">
                      <span class="overlay-uploader">by {{ $photo->display_uploader }}</span>
                      <span class="overlay-date">{{ $photo->formatted_date }}</span>
                    </div>
                  </div>
                </div>

                <!-- Card Body -->
                <div class="memory-card-body">
                  @if($photo->caption)
                    <p class="memory-card-caption">“{{ $photo->caption }}”</p>
                  @endif
                  
                  <div class="memory-card-meta">
                    <span style="font-weight: 500; color: var(--accent-deep-plum);">{{ $photo->display_uploader }}</span>
                    <span>{{ $photo->formatted_date }}</span>
                  </div>
                </div>

              </div>
            </div>
          @endforeach
        </div>

        <!-- Pagination -->
        @if($photos->hasPages())
          <div style="margin-top: 3.5rem; display: flex; justify-content: center;">
            {{ $photos->links() }}
          </div>
        @endif
      @endif

    </div>
  </section>
@endsection
