@extends('layouts.guest')
@section('title', '500 - Something Went Wrong')

@section('content')
  <div class="uw-auth-inner" style="text-align:center;">
    <div class="uw-error-code">500</div>
    <div class="uw-logo" style="font-size:1.4rem;margin-bottom:1rem;">UN<span>WIND</span></div>
    <div class="uw-card">
      <h2 style="margin:0 0 .5rem;color:var(--fg);">Something went wrong on our end</h2>
      <p style="margin:0 0 1.5rem;">Please try again in a moment.</p>
      <a href="{{ url('/') }}" class="uw-btn uw-btn-primary">Take me home</a>
    </div>
  </div>
@endsection
