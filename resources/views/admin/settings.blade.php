@extends('layouts.admin')

@section('title', 'Gallery Settings — KEUWUWUW Curator')

@section('content')
  <div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.2rem; color: var(--accent-deep-plum); margin-bottom: 0.25rem;">
      Gallery Settings
    </h1>
    <p style="font-family: var(--font-serif); font-size: 1rem; font-style: italic; color: var(--accent-dusty-plum);">
      Customize identity, moderation rules, and storage preferences.
    </p>
  </div>

  <form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf

    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">

      <!-- Identity & Branding Card -->
      <div class="admin-card">
        <h3 style="font-size: 1.35rem; margin-bottom: 0.35rem;">Brand & Visual Copy</h3>
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
          These texts shape the editorial feel of your gallery and landing page.
        </p>

        <div class="form-group">
          <label for="gallery_title" class="form-label">Gallery Title</label>
          <input type="text" 
                 id="gallery_title" 
                 name="gallery_title" 
                 value="{{ old('gallery_title', $settings['gallery_title']) }}" 
                 class="form-input" 
                 required>
        </div>

        <div class="form-group">
          <label for="gallery_tagline" class="form-label">Tagline</label>
          <input type="text" 
                 id="gallery_tagline" 
                 name="gallery_tagline" 
                 value="{{ old('gallery_tagline', $settings['gallery_tagline']) }}" 
                 class="form-input" 
                 required>
        </div>

        <div class="form-group">
          <label for="gallery_subtext" class="form-label">Hero Description / Subtext</label>
          <textarea id="gallery_subtext" 
                    name="gallery_subtext" 
                    class="form-textarea" 
                    rows="3">{{ old('gallery_subtext', $settings['gallery_subtext']) }}</textarea>
        </div>
      </div>

      <!-- Moderation & Upload Limits Card -->
      <div class="admin-card">
        <h3 style="font-size: 1.35rem; margin-bottom: 0.35rem;">Moderation & Upload Control</h3>
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
          Control how public uploads are handled and verified.
        </p>

        <div class="form-group">
          <label style="display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer;">
            <input type="checkbox" 
                   name="require_moderation" 
                   value="1" 
                   {{ $settings['require_moderation'] === '1' ? 'checked' : '' }} 
                   style="margin-top: 4px; accent-color: var(--accent-dusty-plum); width: 18px; height: 18px;">
            <div>
              <strong style="color: var(--accent-deep-plum); display: block; font-size: 0.95rem;">
                Require Curator Moderation Before Publishing
              </strong>
              <span style="font-size: 0.82rem; color: var(--text-muted); display: block; margin-top: 2px;">
                When checked, uploaded photos remain in <em>Pending Approval</em> queue until you approve them. When unchecked, visitors' photos appear immediately in the public gallery.
              </span>
            </div>
          </label>
        </div>

        <div class="form-group" style="margin-top: 1.5rem; max-width: 320px;">
          <label for="max_upload_size_mb" class="form-label">Maximum Photo Size (MB)</label>
          <input type="number" 
                 id="max_upload_size_mb" 
                 name="max_upload_size_mb" 
                 value="{{ old('max_upload_size_mb', $settings['max_upload_size_mb']) }}" 
                 min="1" 
                 max="50" 
                 class="form-input" 
                 required>
          <span style="font-size: 0.76rem; color: var(--text-muted); margin-top: 0.3rem; display: block;">
            Recommended: 10 MB to 20 MB for high-resolution mobile photos.
          </span>
        </div>
      </div>

      <!-- Announcement Banner Card -->
      <div class="admin-card">
        <h3 style="font-size: 1.35rem; margin-bottom: 0.35rem;">Top Announcement Banner</h3>
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
          Display a subtle greeting or instruction banner across all public pages.
        </p>

        <div class="form-group">
          <label style="display: flex; align-items: center; gap: 0.65rem; cursor: pointer; margin-bottom: 0.75rem;">
            <input type="checkbox" 
                   name="announcement_active" 
                   value="1" 
                   {{ $settings['announcement_active'] === '1' ? 'checked' : '' }} 
                   style="accent-color: var(--accent-dusty-plum); width: 18px; height: 18px;">
            <span style="font-weight: 600; color: var(--accent-deep-plum);">Show Announcement Banner</span>
          </label>
        </div>

        <div class="form-group">
          <label for="announcement_text" class="form-label">Banner Text</label>
          <input type="text" 
                 id="announcement_text" 
                 name="announcement_text" 
                 value="{{ old('announcement_text', $settings['announcement_text']) }}" 
                 class="form-input">
        </div>
      </div>

      <!-- Curator Security / Password Change -->
      <div class="admin-card">
        <h3 style="font-size: 1.35rem; margin-bottom: 0.35rem;">Curator Account Security</h3>
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
          Leave blank if you do not wish to change your password.
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
          <div class="form-group">
            <label for="password" class="form-label">New Password</label>
            <input type="password" id="password" name="password" class="form-input" autocomplete="new-password">
          </div>

          <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password">
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <div>
        <button type="submit" class="btn-keu btn-primary" style="padding: 0.9rem 2.5rem; font-size: 1.05rem;">
          Save All Settings ♡
        </button>
      </div>

    </div>
  </form>
@endsection
