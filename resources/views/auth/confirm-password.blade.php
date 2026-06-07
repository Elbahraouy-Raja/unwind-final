@extends('layouts.guest')
@section('title', 'Confirm Password')

@section('content')
<div class="uw-auth-inner">

  <div class="uw-auth-logo">
    <div class="uw-logo">UN<span>WIND</span></div>
    <p>Just making sure it's really you 🔒</p>
  </div>

  <div class="uw-card uw-auth-card">
    <h2>Confirm Your Password</h2>

    <div class="uw-notice uw-notice-accent" style="margin-bottom:1.5rem;">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:1.1rem;height:1.1rem;color:#6e57a8;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
      </svg>
      <p style="margin:0;color:var(--fg);">This is a secure area. Please confirm your password before continuing.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="uw-auth-form">
      @csrf

      <div class="uw-input-wrap">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="uw-input"
               placeholder="Your current password" required autofocus>
        @error('password')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <button type="submit" class="uw-btn uw-btn-primary uw-btn-full">
        Confirm & Continue
      </button>
    </form>
  </div>

</div>
@endsection
