@extends('layouts.admin')

@section('title', 'Curator Dashboard — KEUWUWUW')

@section('content')
  
  <div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.2rem; color: var(--accent-deep-plum); margin-bottom: 0.25rem;">
      Curator Dashboard
    </h1>
    <p style="font-family: var(--font-serif); font-size: 1.05rem; font-style: italic; color: var(--accent-dusty-plum);">
      Every memory tenderly recorded and preserved.
    </p>
  </div>

  <!-- Stats Grid (matching moodboard: Photos, Users, Storage, Latest Upload) -->
  <div class="admin-stats-grid">
    <!-- Total Photos -->
    <div class="admin-stat-card">
      <div class="admin-stat-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
          <circle cx="8.5" cy="8.5" r="1.5"></circle>
          <polyline points="21 15 16 10 5 21"></polyline>
        </svg>
      </div>
      <div>
        <div class="admin-stat-num">{{ $totalPhotos }}</div>
        <div class="admin-stat-title">Total Photos</div>
        <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 2px;">
          {{ $approvedCount }} published
        </div>
      </div>
    </div>

    <!-- Total Contributors -->
    <div class="admin-stat-card">
      <div class="admin-stat-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="9" cy="7" r="4"></circle>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
      </div>
      <div>
        <div class="admin-stat-num">{{ $totalContributors }}</div>
        <div class="admin-stat-title">Total Contributors</div>
        <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 2px;">
          unique uploaders
        </div>
      </div>
    </div>

    <!-- Storage Used -->
    <div class="admin-stat-card">
      <div class="admin-stat-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="22" y1="12" x2="2" y2="12"></line>
          <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
          <line x1="6" y1="16" x2="6.01" y2="16"></line>
          <line x1="10" y1="16" x2="10.01" y2="16"></line>
        </svg>
      </div>
      <div>
        <div class="admin-stat-num">{{ $storageUsed }}</div>
        <div class="admin-stat-title">Storage Used</div>
        <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 2px;">
          public photo disk
        </div>
      </div>
    </div>

    <!-- Latest Upload -->
    <div class="admin-stat-card">
      <div class="admin-stat-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
      </div>
      <div>
        <div class="admin-stat-num" style="font-size: 1.35rem; margin-top: 4px;">{{ $latestUploadTime }}</div>
        <div class="admin-stat-title">Latest Upload</div>
        <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 2px;">
          {{ $totalDownloads }} downloads total
        </div>
      </div>
    </div>
  </div>

  <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
    <!-- Quick Management Menu (as shown in mobile mockup on moodboard) -->
    <div class="admin-card">
      <h3 style="font-size: 1.35rem; margin-bottom: 1.25rem;">Quick Management</h3>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
        <!-- Photo Management -->
        <a href="{{ route('admin.photos.index') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 1.15rem; background: var(--bg-paper); border-radius: var(--radius-md); border: 1px solid var(--border-soft); transition: all var(--transition-fast);">
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--bg-wash); display: flex; align-items: center; justify-content: center; color: var(--accent-dusty-plum);">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            </div>
            <div>
              <strong style="color: var(--accent-deep-plum); display: block; font-size: 0.95rem;">Photo Management</strong>
              <span style="font-size: 0.76rem; color: var(--text-muted);">View, star, and manage all memories</span>
            </div>
          </div>
          <span style="color: var(--accent-mauve);">→</span>
        </a>

        <!-- Pending Approval -->
        <a href="{{ route('admin.photos.pending') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 1.15rem; background: var(--bg-paper); border-radius: var(--radius-md); border: 1px solid var(--border-soft); transition: all var(--transition-fast);">
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: #FEF3C7; display: flex; align-items: center; justify-content: center; color: #92400E;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
            </div>
            <div>
              <strong style="color: var(--accent-deep-plum); display: block; font-size: 0.95rem;">Pending Approval</strong>
              <span style="font-size: 0.76rem; color: var(--text-muted);">Review submitted photos</span>
            </div>
          </div>
          @if($pendingCount > 0)
            <span class="badge-keu" style="background: #FEF3C7; color: #92400E;">{{ $pendingCount }}</span>
          @else
            <span style="color: var(--accent-mauve);">→</span>
          @endif
        </a>

        <!-- QR Code Management -->
        <a href="{{ route('admin.qrcode') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 1.15rem; background: var(--bg-paper); border-radius: var(--radius-md); border: 1px solid var(--border-soft); transition: all var(--transition-fast);">
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--bg-wash); display: flex; align-items: center; justify-content: center; color: var(--accent-dusty-plum);">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            </div>
            <div>
              <strong style="color: var(--accent-deep-plum); display: block; font-size: 0.95rem;">QR Code Management</strong>
              <span style="font-size: 0.76rem; color: var(--text-muted);">Print & download scanner codes</span>
            </div>
          </div>
          <span style="color: var(--accent-mauve);">→</span>
        </a>

        <!-- Gallery Settings -->
        <a href="{{ route('admin.settings') }}" style="display: flex; align-items: center; justify-content: space-between; padding: 1.15rem; background: var(--bg-paper); border-radius: var(--radius-md); border: 1px solid var(--border-soft); transition: all var(--transition-fast);">
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--bg-wash); display: flex; align-items: center; justify-content: center; color: var(--accent-dusty-plum);">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
            </div>
            <div>
              <strong style="color: var(--accent-deep-plum); display: block; font-size: 0.95rem;">Gallery Settings</strong>
              <span style="font-size: 0.76rem; color: var(--text-muted);">Titles, limits, and moderation mode</span>
            </div>
          </div>
          <span style="color: var(--accent-mauve);">→</span>
        </a>
      </div>
    </div>

    <!-- Latest Uploads Preview Table -->
    <div class="admin-card">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem;">
        <h3 style="font-size: 1.35rem;">Latest Uploads</h3>
        <a href="{{ route('admin.photos.index') }}" class="see-all-link">View All Photos →</a>
      </div>

      @if($latestPhotos->isEmpty())
        <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">No photos uploaded yet.</p>
      @else
        <div style="overflow-x: auto;">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Photo</th>
                <th>Uploader</th>
                <th>Caption</th>
                <th>Status</th>
                <th>Uploaded</th>
                <th style="text-align: right;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($latestPhotos as $photo)
                <tr>
                  <td>
                    <img src="{{ $photo->url }}" alt="Thumb" class="table-thumb">
                  </td>
                  <td>
                    <strong>{{ $photo->display_uploader }}</strong>
                    <div style="font-size: 0.72rem; color: var(--text-muted);">{{ $photo->formatted_size }}</div>
                  </td>
                  <td style="max-width: 250px;">
                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--text-secondary);">
                      {{ $photo->caption ?: '—' }}
                    </div>
                  </td>
                  <td>
                    @if($photo->status === 'approved')
                      <span class="badge-keu badge-approved">Approved</span>
                    @elseif($photo->status === 'pending')
                      <span class="badge-keu badge-pending">Pending</span>
                    @else
                      <span class="badge-keu badge-rejected">Rejected</span>
                    @endif
                  </td>
                  <td style="color: var(--text-muted); font-size: 0.8rem;">
                    {{ $photo->created_at->diffForHumans() }}
                  </td>
                  <td style="text-align: right;">
                    <div style="display: inline-flex; gap: 0.4rem;">
                      <a href="{{ route('photos.show', $photo) }}" target="_blank" class="btn-keu btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.75rem;" title="View">
                        View
                      </a>
                      
                      @if($photo->status !== 'approved')
                        <form action="{{ route('admin.photos.approve', $photo) }}" method="POST" style="display: inline;">
                          @csrf
                          <button type="submit" class="btn-keu btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; background: #059669;">
                            Approve
                          </button>
                        </form>
                      @endif

                      <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to gently delete this memory?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-keu btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.75rem;">
                          Delete
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

@endsection
