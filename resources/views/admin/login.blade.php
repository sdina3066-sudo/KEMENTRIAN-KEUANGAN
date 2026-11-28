@extends('layouts.app')

@section('title', 'Curator Sign In — KEUWUWUW')

@section('content')
  <div class="keu-container" style="padding-top: 3.5rem; padding-bottom: 5rem;">
    
    <div style="max-width: 420px; margin: 0 auto; background: #ffffff; border-radius: var(--radius-xl); padding: 2.5rem 2rem; border: 1px solid var(--border-delicate); box-shadow: var(--shadow-polaroid); position: relative;">
      
      <div class="scrapbook-sticker sticker-ribbon" style="top: -15px; left: -10px;">🎀</div>

      <div style="text-align: center; margin-bottom: 2rem;">
        <span class="label-caps">Curator Access</span>
        <h1 style="font-size: 2rem; color: var(--accent-deep-plum); margin: 0.35rem 0 0.4rem;">
          Welcome Back
        </h1>
        <p style="font-family: var(--font-handwriting); font-size: 1.25rem; color: var(--accent-dusty-plum);">
          keeper of little moments ♡
        </p>
      </div>

      <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" 
                 id="email" 
                 name="email" 
                 value="{{ old('email', 'admin@keuwuwuw.com') }}" 
                 class="form-input" 
                 required 
                 autofocus>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <input type="password" 
                 id="password" 
                 name="password" 
                 value="keuwuwuw123" 
                 class="form-input" 
                 required>
          <span style="font-size: 0.74rem; color: var(--text-muted); margin-top: 0.25rem; display: block;">
            Default demo: <code>admin@keuwuwuw.com</code> / <code>keuwuwuw123</code>
          </span>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; font-size: 0.82rem;">
          <label style="display: flex; align-items: center; gap: 0.45rem; cursor: pointer; color: var(--text-secondary);">
            <input type="checkbox" name="remember" value="1" checked style="accent-color: var(--accent-dusty-plum);">
            <span>Remember me</span>
          </label>
        </div>

        <button type="submit" class="btn-keu btn-primary" style="width: 100%; padding: 0.8rem; font-size: 1rem;">
          <span>Sign In as Curator</span>
          <span>→</span>
        </button>
      </form>

    </div>

  </div>
@endsection
