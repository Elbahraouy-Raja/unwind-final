@extends('layouts.guest')
@section('title', 'Verify Email')

@section('content')
<div class="uw-auth-inner">

  <div class="uw-auth-logo">
    <div class="uw-logo">UN<span>WIND</span></div>
  </div>

  <div class="uw-card uw-auth-card" style="text-align:center;">
    <div style="width:4rem;height:4rem;border-radius:9999px;background:linear-gradient(135deg,rgba(168,195,160,.2),rgba(191,215,234,.2));display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="var(--primary)" style="width:2rem;height:2rem;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
      </svg>
    </div>

    <h2>Check your inbox</h2>
    <p style="margin-bottom:1.5rem;">We sent a verification link to your university email. Click it to activate your safe space.</p>

    @if (session('status') == 'verification-link-sent')
      <div class="uw-notice uw-notice-primary" style="margin-bottom:1.25rem;text-align:left;">
        <p style="margin:0;color:var(--primary);">A fresh verification link has been sent!</p>
      </div>
    @endif

    <div style="display:flex;flex-direction:column;gap:.75rem;">
      <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="uw-btn uw-btn-primary uw-btn-full">
          Resend Verification Email
        </button>
      </form>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="uw-btn uw-btn-ghost uw-btn-full">
          Sign Out
        </button>
      </form>
    </div>
  </div>

</div>
@endsection
