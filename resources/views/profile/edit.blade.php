@extends('layouts.unwind')
@section('title', 'Edit Profile')

@section('content')

<div class="uw-page-header">
  <h1>Your Profile</h1>
  <p>Update your display name and account settings.</p>
</div>

<div style="max-width:36rem;display:flex;flex-direction:column;gap:1.5rem;">

  {{-- Profile info --}}
  <div class="uw-card">
    <h3 style="margin:0 0 1.25rem;">Display Name</h3>
    <form method="POST" action="{{ route('profile.update') }}" class="uw-auth-form">
      @csrf @method('PATCH')

      <div class="uw-input-wrap">
        <label for="name">Your anonymous alias</label>
        <input id="name" name="name" type="text" class="uw-input"
               value="{{ old('name', auth()->user()->name) }}" required>
        @error('name')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="email">Email <span style="font-weight:400;color:var(--muted);">(for account recovery only)</span></label>
        <input id="email" name="email" type="email" class="uw-input"
               value="{{ old('email', auth()->user()->email) }}" required>
        @error('email')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      @if (session('status') === 'profile-updated')
        <div class="uw-notice uw-notice-primary">
          <p style="margin:0;color:var(--primary);">Profile saved!</p>
        </div>
      @endif

      <button type="submit" class="uw-btn uw-btn-primary">Save Changes</button>
    </form>
  </div>

  {{-- Change password --}}
  <div class="uw-card">
    <h3 style="margin:0 0 1.25rem;">Change Password</h3>
    <form method="POST" action="{{ route('password.update') }}" class="uw-auth-form">
      @csrf @method('PUT')

      <div class="uw-input-wrap">
        <label for="current_password">Current Password</label>
        <input id="current_password" name="current_password" type="password" class="uw-input" placeholder="Enter current password">
        @error('current_password')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="new_password">New Password</label>
        <input id="new_password" name="password" type="password" class="uw-input" placeholder="New password">
        @error('password')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-input-wrap">
        <label for="password_confirmation">Confirm New Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="uw-input" placeholder="Repeat new password">
      </div>

      @if (session('status') === 'password-updated')
        <div class="uw-notice uw-notice-primary">
          <p style="margin:0;color:var(--primary);">Password updated!</p>
        </div>
      @endif

      <button type="submit" class="uw-btn uw-btn-primary">Update Password</button>
    </form>
  </div>

  {{-- Delete account --}}
  <div class="uw-card" style="border-color:rgba(232,165,152,.3);">
    <h3 style="margin:0 0 .5rem;color:var(--fg);">Delete Account</h3>
    <p style="margin:0 0 1.25rem;font-size:.9rem;">Once deleted, all your data is permanently removed.</p>
    <form method="POST" action="{{ route('profile.destroy') }}"
          onsubmit="return confirm('Are you sure? This cannot be undone.')">
      @csrf @method('DELETE')
      <div class="uw-input-wrap" style="margin-bottom:1rem;">
        <label for="del_password">Confirm your password to continue</label>
        <input id="del_password" name="password" type="password" class="uw-input" placeholder="Your password">
        @error('password', 'userDeletion')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>
      <button type="submit" class="uw-btn" style="background:rgba(232,165,152,.15);color:var(--danger);border:1.5px solid rgba(232,165,152,.4);">
        Delete My Account
      </button>
    </form>
  </div>

</div>

@endsection
