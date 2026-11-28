@extends('layouts.admin')

@section('title', 'QR Code Management — KEUWUWUW Curator')

@section('content')
  <div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.2rem; color: var(--accent-deep-plum); margin-bottom: 0.25rem;">
      QR Code Management
    </h1>
    <p style="font-family: var(--font-serif); font-size: 1rem; font-style: italic; color: var(--accent-dusty-plum);">
      Generate, customize, and print QR codes for effortless guest sharing.
    </p>
  </div>

  <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
    @media (min-width: 840px) {
      <div style="display: grid; grid-template-columns: 320px 1fr; gap: 2rem;">
    }

    <!-- Left: QR Preview & Download -->
    <div class="admin-card" style="text-align: center;">
      <span class="label-caps">Current QR Code</span>
      
      <div class="qr-code-img-frame" style="margin: 1.25rem auto;">
        <img src="{{ route('qr.image', ['url' => $targetUrl]) }}" alt="Gallery QR Code" style="width: 200px; height: 200px;">
      </div>

      <div style="font-size: 0.8rem; color: var(--text-muted); word-break: break-all; margin-bottom: 1.5rem;">
        URL: <code>{{ $targetUrl }}</code>
      </div>

      <div style="display: flex; flex-direction: column; gap: 0.65rem;">
        <a href="{{ route('qr.image', ['download' => 1, 'url' => $targetUrl]) }}" class="btn-keu btn-primary" style="width: 100%;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          Download PNG (High-Res)
        </a>

        <a href="{{ route('qr.image', ['download' => 1, 'format' => 'svg', 'url' => $targetUrl]) }}" class="btn-keu btn-secondary" style="width: 100%;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          Download SVG (Vector)
        </a>

        <a href="{{ route('qr.show') }}" target="_blank" class="btn-keu btn-gold" style="width: 100%;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
          Open Printable Page ↗
        </a>
      </div>
    </div>

    <!-- Right: Settings Form -->
    <div class="admin-card">
      <h3 style="font-size: 1.35rem; margin-bottom: 0.5rem;">Configure Target URL</h3>
      <p style="font-size: 0.88rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
        By default, the QR Code automatically resolves to your application's public gallery route. If you are hosting on a custom domain or testing via tunnel (e.g. ngrok or Cloudflare Tunnel), you can set a custom target URL below.
      </p>

      <form action="{{ route('admin.qrcode.update') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="gallery_qr_url" class="form-label">Custom Gallery Destination URL</label>
          <input type="url" 
                 id="gallery_qr_url" 
                 name="gallery_qr_url" 
                 value="{{ old('gallery_qr_url', \App\Models\GallerySetting::get('gallery_qr_url')) }}" 
                 placeholder="{{ route('gallery.index') }}" 
                 class="form-input">
          <span style="font-size: 0.76rem; color: var(--text-muted); margin-top: 0.35rem; display: block;">
            Leave blank to use the default URL: <code>{{ route('gallery.index') }}</code>
          </span>
        </div>

        <button type="submit" class="btn-keu btn-primary">
          Save QR Code Destination ♡
        </button>
      </form>
    </div>

  </div>
@endsection
