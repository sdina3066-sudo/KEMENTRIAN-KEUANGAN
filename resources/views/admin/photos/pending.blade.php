@extends('layouts.admin')

@section('title', 'Pending Approvals — KEUWUWUW Curator')

@section('content')
  <div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.2rem; color: var(--accent-deep-plum); margin-bottom: 0.25rem;">
      Pending Approvals
    </h1>
    <p style="font-family: var(--font-serif); font-size: 1rem; font-style: italic; color: var(--accent-dusty-plum);">
      Review submitted moments before publishing to the public garden.
    </p>
  </div>

  <div class="admin-card">
    @if($photos->isEmpty())
      <div style="text-align: center; padding: 4rem 1rem;">
        <div style="width: 64px; height: 64px; border-radius: 50%; background: #D1FAE5; color: #065F46; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.8rem;">
          ✓
        </div>
        <h3 style="font-family: var(--font-serif); font-size: 1.4rem; color: var(--accent-deep-plum); margin-bottom: 0.35rem;">
          All caught up!
        </h3>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          There are currently no photos waiting for approval.
        </p>
      </div>
    @else
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
        @foreach($photos as $photo)
          <div style="background: var(--bg-paper); border-radius: var(--radius-md); border: 1px solid var(--border-soft); overflow: hidden; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <div style="position: relative; aspect-ratio: 4/3; background: var(--bg-cream); overflow: hidden;">
                <img src="{{ $photo->url }}" alt="Pending Photo" style="width: 100%; height: 100%; object-fit: cover;">
                <span class="badge-keu badge-pending" style="position: absolute; top: 10px; right: 10px;">
                  Pending Review
                </span>
              </div>

              <div style="padding: 1.25rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                  <strong style="color: var(--accent-deep-plum); font-size: 0.95rem;">{{ $photo->display_uploader }}</strong>
                  <span style="font-size: 0.72rem; color: var(--text-muted);">{{ $photo->created_at->diffForHumans() }}</span>
                </div>

                <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.4; margin-bottom: 0.75rem;">
                  {{ $photo->caption ?: 'No caption provided.' }}
                </p>

                <div style="font-size: 0.75rem; color: var(--text-muted);">
                  Size: {{ $photo->formatted_size }}
                </div>
              </div>
            </div>

            <div style="padding: 1rem 1.25rem; background: #fff; border-top: 1px solid var(--border-soft); display: flex; gap: 0.5rem; justify-content: flex-end;">
              <form action="{{ route('admin.photos.approve', $photo) }}" method="POST">
                @csrf
                <button type="submit" class="btn-keu" style="padding: 0.45rem 1rem; font-size: 0.82rem; background: #059669; color: #fff;">
                  ✓ Approve
                </button>
              </form>

              <form action="{{ route('admin.photos.reject', $photo) }}" method="POST">
                @csrf
                <button type="submit" class="btn-keu btn-secondary" style="padding: 0.45rem 0.85rem; font-size: 0.82rem; color: #B91C1C;">
                  Reject
                </button>
              </form>

              <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" onsubmit="return confirm('Permanently delete this pending memory?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-keu btn-danger" style="padding: 0.45rem 0.75rem; font-size: 0.82rem;">
                  ✕
                </button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      <div style="margin-top: 2rem; display: flex; justify-content: center;">
        {{ $photos->links() }}
      </div>
    @endif
  </div>
@endsection
