<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In — NexusCRM</title>
  <meta name="description" content="Sign in to NexusCRM." />
  <link rel="stylesheet" href="{{ asset('css/variables.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/components.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
</head>
<body>

<div class="auth-page">
  <div class="auth-card">

    <!-- Brand -->
    <div class="auth-brand">
      <div class="brand-icon">
        <svg viewBox="0 0 24 24" style="width:20px;height:20px;stroke:#fff;stroke-width:2.5;fill:none;">
          <path d="M12 2L2 7l10 5 10-5-10-5z"/>
          <path d="M2 17l10 5 10-5"/>
          <path d="M2 12l10 5 10-5"/>
        </svg>
      </div>
      <span class="brand-name">NexusCRM</span>
    </div>

    <h1 class="auth-heading">Welcome back</h1>
    <p class="auth-sub">Sign in to your workspace</p>

    <!-- Session Status -->
    @if (session('status'))
      <div style="margin-bottom:16px;padding:12px 16px;background:var(--success-bg);border:1px solid var(--success-border);border-radius:var(--radius-md);color:var(--success);font-size:var(--text-sm);">
        {{ session('status') }}
      </div>
    @endif

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
      @csrf

      <!-- Email -->
      <div class="form-group">
        <label class="form-label" for="email">
          Email address <span>*</span>
        </label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control"
          value="{{ old('email') }}"
          placeholder="you@company.com"
          autocomplete="email"
          autofocus
          required
        />
        @error('email')
          <p style="color:var(--danger-light);font-size:var(--text-xs);margin-top:6px;">{{ $message }}</p>
        @enderror
      </div>

      <!-- Password -->
      <div class="form-group">
        <label class="form-label" for="password">
          Password <span>*</span>
        </label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          placeholder="••••••••"
          autocomplete="current-password"
          required
        />
        @error('password')
          <p style="color:var(--danger-light);font-size:var(--text-xs);margin-top:6px;">{{ $message }}</p>
        @enderror
      </div>

      <!-- Remember + Forgot -->
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:var(--space-6);">
        <label style="display:flex;align-items:center;gap:var(--space-2);cursor:pointer;">
          <input type="checkbox" name="remember" id="remember_me" style="accent-color:var(--primary);width:15px;height:15px;" />
          <span style="font-size:var(--text-sm);color:var(--text-secondary);">Remember me</span>
        </label>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}" style="font-size:var(--text-sm);color:var(--primary-light);font-weight:var(--weight-medium);">Forgot password?</a>
        @endif
      </div>

      <!-- Submit -->
      <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
        <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;stroke-width:2;fill:none;">
          <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/>
          <polyline points="10 17 15 12 10 7"/>
          <line x1="15" y1="12" x2="3" y2="12"/>
        </svg>
        Sign In
      </button>

    </form>

    <p class="auth-footer">
      Don't have an account? <a href="#">Contact your admin</a>
    </p>

  </div>
</div>

</body>
</html>
