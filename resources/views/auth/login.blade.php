@extends('layouts.guest')
@section('title', 'Sign In')

@section('content')
<div class="uw-auth-inner">

  {{-- Logo --}}
  <div class="uw-auth-logo">
    <div class="uw-logo">UN<span>WIND</span></div>
    <p>Welcome back to your safe space 🌿</p>
  </div>

  {{-- Card --}}
  <div class="uw-card uw-auth-card">
    <h2>Enter Safe Space</h2>

    <form method="POST" action="{{ route('login') }}" class="uw-auth-form">
      @csrf

      <div class="uw-input-wrap">
        <label for="anonymous_token">Anonymous token</label>
        <input id="anonymous_token" name="anonymous_token" type="text" class="uw-input"
               placeholder="anon#123abc" value="{{ old('anonymous_token') }}" required autofocus>
        @error('anonymous_token')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="uw-input"
               placeholder="Enter your password" required>
        @error('password')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;">
        <label class="uw-checkbox-row">
          <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
          <span>Remember me</span>
        </label>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="uw-link" style="font-size:.85rem;">Forgot password?</a>
        @endif
      </div>

      {{-- Reassurance notice --}}
      <div class="uw-notice uw-notice-accent" style="margin-top:.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:1.1rem;height:1.1rem;color:#6e57a8;">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
        </svg>
        <p style="margin:0;color:var(--fg);">You're entering a judgment-free zone. Take your time, breathe, and remember that your wellbeing matters.</p>
      </div>

      <button type="submit" class="uw-btn uw-btn-primary uw-btn-full" style="margin-top:.25rem;">
        Log In
      </button>
    </form>

    <hr class="uw-divider">
    <p style="text-align:center;font-size:.85rem;margin:0;">
      New to UNWIND?
      <a href="{{ route('register') }}" class="uw-link">Create an account</a>
    </p>
  </div>

</div>
@endsection
