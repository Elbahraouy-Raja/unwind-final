@extends('layouts.guest')
@section('title', '403 - Access Denied')

@section('content')
  <div class="uw-auth-inner" style="text-align:center;">
    <div class="uw-error-code">403</div>
    <div class="uw-logo" style="font-size:1.4rem;margin-bottom:1rem;">UN<span>WIND</span></div>
    <div class="uw-card">
      <h2 style="margin:0 0 .5rem;color:var(--fg);">This space isn't open to you</h2>
      <p style="margin:0 0 1.5rem;">There is still support waiting elsewhere in UNWIND.</p>
      <a href="{{ url('/') }}" class="uw-btn uw-btn-primary">Take me home</a>
    </div>
  </div>
@endsection
