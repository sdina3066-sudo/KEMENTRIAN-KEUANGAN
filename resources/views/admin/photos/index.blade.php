@extends('layouts.admin')

@section('title', 'Photo Management — KEUWUWUW Curator')

@section('content')
  <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
    <div>
      <h1 style="font-size: 2.2rem; color: var(--accent-deep-plum); margin-bottom: 0.25rem;">
        Photo Management
      </h1>
      <p style="font-family: var(--font-serif); font-size: 1rem; font-style: italic; color: var(--accent-dusty-plum);">
        Curate, feature, and organize every shared moment.
      </p>
    </div>

    <a href="{{ route('upload.create') }}" target="_blank" class="btn-keu btn-primary">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
      <span>Upload New Photo</span>
    </a>
  </div>

  <div class="admin-card">
    <!-- Filter and Search Bar -->
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
      <div class="filter-pills">
        <a href="{{ route('admin.photos.index', array_merge(request()->query(), ['status' => 'all'])) }}" 
           class="filter-pill {{ $status === 'all' ? 'active' : '' }}">
          All Photos
        </a>
        <a href="{{ route('admin.photos.index', array_merge(request()->query(), ['status' => 'approved'])) }}" 
           class="filter-pill {{ $status === 'approved' ? 'active' : '' }}">
          Approved
        </a>
        <a href="{{ route('admin.photos.index', array_merge(request()->query(), ['status' => 'pending'])) }}" 
           class="filter-pill {{ $status === 'pending' ? 'active' : '' }}">
          Pending
          @if($pendingCount > 0)
            <span style="background: #FEF3C7; color: #92400E; padding: 2px 6px; border-radius: 10px; font-size: 0.7rem; margin-left: 4px;">{{ $pendingCount }}</span>
          @endif
        </a>
        <a href="{{ route('admin.photos.index', array_merge(request()->query(), ['status' => 'rejected'])) }}" 
           class="filter-pill {{ $status === 'rejected' ? 'active' : '' }}">
          Rejected
        </a>
      </div>

      <form method="GET" action="{{ route('admin.photos.index') }}" class="search-form-wrap">
        <input type="hidden" name="status" value="{{ $status }}">
        <span class="search-icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </span>
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by uploader, caption..." class="search-input">
      </form>
    </div>

    <!-- Table -->
    @if($photos->isEmpty())
      <p style="text-align: center; color: var(--text-muted); padding: 3rem 0;">No photos match the selected filter.</p>
    @else
      <div style="overflow-x: auto;">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Preview</th>
              <th>Uploader</th>
              <th>Caption</th>
              <th>Featured</th>
              <th>Status</th>
              <th>Downloads</th>
              <th>Date</th>
              <th style="text-align: right;">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($photos as $photo)
              <tr>
                <td>
                  <a href="{{ route('photos.show', $photo) }}" target="_blank">
                    <img src="{{ $photo->url }}" alt="Thumb" class="table-thumb">
                  </a>
                </td>

                <td>
                  <strong>{{ $photo->display_uploader }}</strong>
                  <div style="font-size: 0.72rem; color: var(--text-muted);">
                    {{ $photo->formatted_size }}
                  </div>
                </td>

                <td style="max-width: 240px;">
                  <div style="color: var(--text-secondary); line-height: 1.4;">
                    {{ $photo->caption ?: '—' }}
                  </div>
                </td>

                <td>
                  <form action="{{ route('admin.photos.featured', $photo) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" 
                            style="background: none; border: none; cursor: pointer; font-size: 1.25rem; color: {{ $photo->is_featured ? 'var(--accent-gold)' : 'var(--border-soft)' }};" 
                            title="{{ $photo->is_featured ? 'Featured on homepage. Click to unfeature' : 'Click to feature on homepage' }}">
                      ★
                    </button>
                  </form>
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

                <td style="font-size: 0.85rem; color: var(--text-secondary);">
                  {{ $photo->downloads_count }}
                </td>

                <td style="font-size: 0.78rem; color: var(--text-muted); white-space: nowrap;">
                  {{ $photo->formatted_date }}
                </td>

                <td style="text-align: right; white-space: nowrap;">
                  <div style="display: inline-flex; gap: 0.35rem;">
                    @if($photo->status !== 'approved')
                      <form action="{{ route('admin.photos.approve', $photo) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-keu" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; background: #059669; color: #fff;">
                          Approve
                        </button>
                      </form>
                    @endif

                    @if($photo->status !== 'rejected')
                      <form action="{{ route('admin.photos.reject', $photo) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-keu btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #B91C1C;">
                          Reject
                        </button>
                      </form>
                    @endif

                    <a href="{{ route('photos.download', $photo) }}" class="btn-keu btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" title="Download original">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    </a>

                    <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this memory?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-keu btn-danger" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;">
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

      <div style="margin-top: 2rem; display: flex; justify-content: center;">
        {{ $photos->links() }}
      </div>
    @endif
  </div>
@endsection
