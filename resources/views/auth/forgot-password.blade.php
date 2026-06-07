@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')
<div class="uw-auth-inner">

  <div class="uw-auth-logo">
    <div class="uw-logo">UN<span>WIND</span></div>
    <p>Let's help you back in gently 🌱</p>
  </div>

  <div class="uw-card uw-auth-card">
    <h2>Reset Your Password</h2>

    <div class="uw-notice uw-notice-primary" style="margin-bottom:1.5rem;">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="var(--primary)" style="width:1.1rem;height:1.1rem;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
      </svg>
      <p style="margin:0;color:var(--fg);">Enter your university email and we'll send a secure reset link. No stress — it happens to everyone.</p>
    </div>

    @if (session('status'))
      <div class="uw-notice uw-notice-primary" style="margin-bottom:1.25rem;">
        <p style="margin:0;color:var(--primary);">{{ session('status') }}</p>
      </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="uw-auth-form">
      @csrf

      <div class="uw-input-wrap">
        <label for="email">University Email</label>
        <input id="email" name="email" type="email" class="uw-input"
               placeholder="you@university.edu" value="{{ old('email') }}" required autofocus>
        @error('email')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <button type="submit" class="uw-btn uw-btn-primary uw-btn-full">
        Send Reset Link
      </button>
    </form>

    <hr class="uw-divider">
    <p style="text-align:center;font-size:.85rem;margin:0;">
      Remember it?
      <a href="{{ route('login') }}" class="uw-link">Back to sign in</a>
    </p>
  </div>

</div>
@endsection
