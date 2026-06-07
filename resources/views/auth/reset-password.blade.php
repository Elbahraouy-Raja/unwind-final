@extends('layouts.guest')
@section('title', 'Set New Password')

@section('content')
<div class="uw-auth-inner">

  <div class="uw-auth-logo">
    <div class="uw-logo">UN<span>WIND</span></div>
    <p>Almost there — create a new password 🔐</p>
  </div>

  <div class="uw-card uw-auth-card">
    <h2>Choose a New Password</h2>

    <form method="POST" action="{{ route('password.store') }}" class="uw-auth-form">
      @csrf
      <input type="hidden" name="token" value="{{ $request->route('token') }}">

      <div class="uw-input-wrap">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" class="uw-input"
               value="{{ old('email', $request->email) }}" required readonly>
        @error('email')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="password">New Password</label>
        <input id="password" name="password" type="password" class="uw-input"
               placeholder="Create a secure password" required autofocus>
        @error('password')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="password_confirmation">Confirm New Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="uw-input"
               placeholder="Re-enter your new password" required>
      </div>

      <button type="submit" class="uw-btn uw-btn-primary uw-btn-full">
        Reset Password
      </button>
    </form>
  </div>

</div>
@endsection
