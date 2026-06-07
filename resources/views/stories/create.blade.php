@extends('layouts.unwind')
@section('title', 'Share Your Story')

@section('content')

<div class="uw-page-header">
  <a href="{{ route('stories.index') }}" class="uw-link" style="font-size:.88rem;display:inline-flex;align-items:center;gap:.4rem;margin-bottom:.5rem;">Back to Stories</a>
  <h1>Share Your Story</h1>
  <p>Your experience could be exactly what another student needs to hear today.</p>
</div>

<div style="max-width:48rem;">
  <div class="uw-banner-sage uw-banner-radius" style="margin-bottom:2rem;display:flex;gap:1rem;align-items:flex-start;">
    <div style="font-size:1.75rem;line-height:1;">🌿</div>
    <div>
      <h4 style="margin:0 0 .3rem;color:var(--fg);">Thank you for sharing</h4>
      <p style="margin:0;font-size:.88rem;">Stories are reviewed before publishing. Your real name is never shown.</p>
    </div>
  </div>

  <div class="uw-card">
    <form method="POST" action="{{ route('stories.store') }}" class="uw-auth-form">
      @csrf

      <div class="uw-input-wrap">
        <label for="content">Your story</label>
        <textarea id="content" name="content" class="uw-textarea" style="min-height:14rem;" placeholder="Share what helped, what was hard, or what you wish another student knew." required>{{ old('content') }}</textarea>
        @error('content')<span class="uw-error-text">{{ $message }}</span>@enderror
      </div>

      <div class="uw-notice uw-notice-accent">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:1rem;height:1rem;color:#6e57a8;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
        <p style="margin:0;color:var(--fg);">Stories go through a quick review before going live.</p>
      </div>

      <div style="display:flex;gap:.75rem;margin-top:.5rem;">
        <a href="{{ route('stories.index') }}" class="uw-btn uw-btn-ghost">Cancel</a>
        <button type="submit" class="uw-btn uw-btn-primary" style="flex:1;">Submit Story</button>
      </div>
    </form>
  </div>
</div>

@endsection
