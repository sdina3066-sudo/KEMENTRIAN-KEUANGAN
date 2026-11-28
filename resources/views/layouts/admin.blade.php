<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Curator — KEUWUWUW')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/keuwuwuw.css') }}">
  <style>
    .admin-nav-bar {
      display: flex;
      gap: 0.5rem;
      border-bottom: 1px solid var(--border-soft);
      margin-bottom: 2rem;
      overflow-x: auto;
      padding-bottom: 0.25rem;
    }
    .admin-tab {
      padding: 0.75rem 1.25rem;
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--text-secondary);
      border-radius: var(--radius-md) var(--radius-md) 0 0;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      transition: all var(--transition-fast);
      white-space: nowrap;
    }
    .admin-tab:hover {
      color: var(--accent-deep-plum);
      background: var(--bg-wash);
    }
    .admin-tab.active {
      color: var(--accent-deep-plum);
      font-weight: 600;
      border-bottom: 2px solid var(--accent-dusty-plum);
      background: rgba(255, 255, 255, 0.7);
    }
  </style>
  @stack('styles')
</head>
<body style="background-color: var(--bg-ivory);">

  <!-- Admin Header -->
  <header style="background: rgba(255, 252, 250, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid var(--border-soft); position: sticky; top: 0; z-index: 100;">
    <div class="keu-container">
      <div style="display: flex; align-items: center; justify-content: space-between; height: 4.25rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
          <a href="{{ route('home') }}" class="keu-logo" style="font-size: 1.35rem;">
            {{ \App\Models\GallerySetting::get('gallery_title', 'KEUWUWUW') }}
            <span class="heart">♡</span>
          </a>
          <span class="badge-keu" style="font-size: 0.7rem; background: var(--accent-dusty-plum); color: #fff;">Curator Panel</span>
        </div>

        <div style="display: flex; align-items: center; gap: 1.25rem;">
          <a href="{{ route('gallery.index') }}" target="_blank" class="nav-link" style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.3rem;">
            <span>View Public Gallery</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
          </a>

          <div style="display: flex; align-items: center; gap: 0.6rem;">
            <span style="font-size: 0.85rem; font-weight: 500; color: var(--accent-deep-plum);">
              {{ auth()->user()->name ?? 'Curator' }}
            </span>

            <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
              @csrf
              <button type="submit" class="btn-keu btn-secondary" style="padding: 0.4rem 0.85rem; font-size: 0.78rem;">
                Sign Out
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="keu-container" style="padding-top: 2rem; padding-bottom: 4rem;">
    <!-- Flash alerts -->
    @if(session('success'))
      <div class="alert-keu alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span>{{ session('success') }}</span>
      </div>
    @endif
    @if(session('status'))
      <div class="alert-keu alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
        <span>{{ session('status') }}</span>
      </div>
    @endif
    @if($errors->any())
      <div class="alert-keu alert-danger">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <!-- Admin Navigation Tabs -->
    @php
      $pendingBadge = \App\Models\Photo::pending()->count();
    @endphp
    <nav class="admin-nav-bar">
      <a href="{{ route('admin.dashboard') }}" class="admin-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
        <span>Dashboard</span>
      </a>

      <a href="{{ route('admin.photos.index') }}" class="admin-tab {{ request()->routeIs('admin.photos.index') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
        <span>Photo Management</span>
      </a>

      <a href="{{ route('admin.photos.pending') }}" class="admin-tab {{ request()->routeIs('admin.photos.pending') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
        <span>Pending Approval</span>
        @if($pendingBadge > 0)
          <span class="badge-keu" style="background: #FEF3C7; color: #B45309; padding: 0.15rem 0.5rem; font-size: 0.72rem;">{{ $pendingBadge }}</span>
        @endif
      </a>

      <a href="{{ route('admin.qrcode') }}" class="admin-tab {{ request()->routeIs('admin.qrcode*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
        <span>QR Code</span>
      </a>

      <a href="{{ route('admin.settings') }}" class="admin-tab {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
        <span>Gallery Settings</span>
      </a>
    </nav>

    <!-- Page Content -->
    @yield('content')
  </div>

  <footer style="text-align: center; padding: 2rem; border-top: 1px solid var(--border-soft); font-size: 0.8rem; color: var(--text-muted);">
    KEUWUWUW Curator Administration &copy; {{ date('Y') }}
  </footer>

  @stack('scripts')
</body>
</html>
