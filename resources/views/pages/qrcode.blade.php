@extends('layouts.app')

@section('title', 'Your Gallery QR Code — KEUWUWUW')

@section('content')
  <div class="keu-container" style="padding-top: 2rem; padding-bottom: 5rem;">
    
    <div class="qr-card-wrap">
      <!-- Decorative stickers -->
      <div class="scrapbook-sticker sticker-ribbon" style="top: -15px; left: -10px;">🎀</div>
      <div class="scrapbook-sticker sticker-sparkle" style="top: 15px; right: 15px;">✦</div>

      <span class="label-caps">Instant Mobile Access</span>
      <h1 style="font-size: 2.1rem; color: var(--accent-deep-plum); margin: 0.35rem 0 0.5rem;">
        Your Gallery QR Code
      </h1>
      
      <p style="font-family: var(--font-serif); font-size: 1rem; font-style: italic; color: var(--accent-dusty-plum); margin-bottom: 1.25rem;">
        Arahkan kamera HP ke kode QR di bawah untuk membuka galeri.
      </p>

      <!-- The Real QR Code Frame -->
      <div class="qr-code-img-frame">
        <img src="{{ route('qr.image', ['url' => $targetUrl]) }}" alt="Gallery QR Code" loading="eager">
      </div>

      <p style="font-weight: 600; color: var(--accent-deep-plum); font-size: 1.05rem; margin-bottom: 0.25rem;">
        Scan this QR code to open {{ $title }} gallery
      </p>
      
      <div style="background: var(--accent-blush-subtle); border: 1px solid var(--border-soft); border-radius: var(--radius-md); padding: 0.75rem 1rem; margin: 1rem auto 1.5rem; max-width: 400px; text-align: left; font-size: 0.82rem; color: var(--accent-deep-plum);">
        <div style="font-weight: 600; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.35rem;">
          <span>📱</span> Catatan Penting Akses HP:
        </div>
        <p style="margin: 0; color: var(--text-secondary); line-height: 1.5;">
          Pastikan <strong>HP dan Laptop terhubung ke Wi-Fi / Hotspot yang sama</strong>. QR Code di atas sudah otomatis menggunakan IP aktif laptop Anda (<strong>{{ $lanIp }}</strong>).
        </p>
      </div>

      <!-- Action Buttons -->
      <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;" class="no-print">
        <a href="{{ route('qr.image', ['download' => 1, 'url' => $targetUrl]) }}" class="btn-keu btn-primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
          Download QR (PNG)
        </a>

        <button type="button" onclick="navigator.clipboard.writeText('{{ $targetUrl }}'); showKeuToast('Tautan galeri berhasil disalin! ♡');" class="btn-keu btn-secondary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
          </svg>
          Salin Tautan
        </button>

        <button type="button" onclick="window.print()" class="btn-keu btn-secondary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect x="6" y="14" width="12" height="8"></rect>
          </svg>
          Print
        </button>
      </div>

      <div style="margin-top: 1.5rem; font-size: 0.78rem; color: var(--text-muted); word-break: break-all;">
        Target URL: <code style="background: var(--bg-cream); padding: 0.25rem 0.5rem; border-radius: 4px; color: var(--accent-deep-plum);">{{ $targetUrl }}</code>
      </div>
    </div>

  </div>
@endsection
