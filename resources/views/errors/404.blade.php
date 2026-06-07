@extends('layouts.guest')
@section('title', '404 - Not Found')

@section('content')
  <div class="uw-auth-inner" style="text-align:center;">
    <div class="uw-error-code">404</div>
    <div class="uw-logo" style="font-size:1.4rem;margin-bottom:1rem;">UN<span>WIND</span></div>
    <div class="uw-card">
      <h2 style="margin:0 0 .5rem;color:var(--fg);">Page not found</h2>
      <p style="margin:0 0 1.5rem;">Let's get you back to a calmer place.</p>
      <a href="{{ url('/') }}" class="uw-btn uw-btn-primary">Take me home</a>
    </div>
  </div>
@endsection
