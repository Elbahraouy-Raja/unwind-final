@extends('layouts.guest')
@section('title', 'Register')

@section('content')
<div class="uw-auth-inner">

  <div class="uw-auth-logo">
    <div class="uw-logo">UN<span>WIND</span></div>
    <p>A safe, anonymous space to support your mental wellbeing during university</p>
  </div>

  <div class="uw-card uw-auth-card">
    <h2>Begin Your Journey</h2>

    <form method="POST" action="{{ route('register') }}" class="uw-auth-form">
      @csrf

      <div class="uw-input-wrap">
        <label for="name">Name <span style="color:var(--muted);font-weight:400;">(or anonymous alias)</span></label>
        <input id="name" name="name" type="text" class="uw-input"
               placeholder="How should we call you?" value="{{ old('name') }}" required autofocus>
        @error('name')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="invite_code">Invite code</label>
        <input id="invite_code" name="invite_code" type="text" class="uw-input"
               placeholder="Enter your university invite code" value="{{ old('invite_code') }}" required>
        @error('invite_code')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="uw-input"
               placeholder="Create a secure password" required>
        @error('password')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="uw-input"
               placeholder="Re-enter your password" required>
      </div>

      {{-- Privacy notice --}}
      <div class="uw-notice uw-notice-accent" style="margin-top:.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:1.1rem;height:1.1rem;color:#6e57a8;">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
        </svg>
        <p style="margin:0;color:var(--fg);">Your invite code validates your student status. Your real identity is never stored or shared. You'll interact anonymously with complete privacy.</p>
      </div>

      <button type="submit" class="uw-btn uw-btn-primary uw-btn-full" style="margin-top:.25rem;">
        Begin Your Journey
      </button>
    </form>

    <hr class="uw-divider">
    <p style="text-align:center;font-size:.85rem;margin:0;">
      Already registered?
      <a href="{{ route('login') }}" class="uw-link">Log in</a>
    </p>
  </div>

  <p class="uw-auth-footer">
    By registering, you agree to maintain a respectful and supportive environment for all students.
  </p>

</div>
@endsection
