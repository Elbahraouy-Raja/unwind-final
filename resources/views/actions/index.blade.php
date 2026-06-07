@extends('layouts.unwind')
@section('title', 'Wellness Actions')

@section('content')

<div class="uw-page-header">
  <h1>Wellness Actions</h1>
  <p>Small steps that make a real difference. Pick what feels right for today.</p>
</div>

<div class="uw-banner-sage uw-banner-radius" style="display:flex;gap:1rem;align-items:flex-start;margin-bottom:2rem;">
  <div style="width:3rem;height:3rem;border-radius:.85rem;background:white;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="var(--primary)" style="width:1.4rem;height:1.4rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
  </div>
  <div>
    <h4 style="margin:0 0 .25rem;color:var(--fg);">One action is enough</h4>
    <p style="margin:0;font-size:.9rem;">Recovery is not about doing everything. Even one small action today counts.</p>
  </div>
</div>

<div style="max-width:42rem;">
  @if($action ?? false)
    <section class="uw-card">
      <div style="display:flex;align-items:flex-start;gap:1rem;">
        <div class="uw-action-icon" style="flex-shrink:0;">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:1.2rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
        </div>
        <div style="flex:1;">
          <span class="uw-badge uw-badge-primary">{{ ucfirst($action->mood_category) }}</span>
          <h2 style="margin:.75rem 0 .5rem;">Today&apos;s action</h2>
          <p style="margin:0;font-size:1rem;color:var(--fg);">{{ $action->description }}</p>
          @if($action->source)
            <p style="margin:.75rem 0 0;font-size:.85rem;">Source: {{ $action->source }}</p>
          @endif
        </div>
      </div>

      <form method="POST" action="{{ route('actions.complete') }}" style="margin-top:1.5rem;">
        @csrf
        <input type="hidden" name="action_id" value="{{ $action->id }}">
        <button type="submit" class="uw-btn uw-btn-primary uw-btn-full" {{ ($done ?? false) ? 'disabled' : '' }}>
          {{ ($done ?? false) ? 'Done today' : 'Mark complete' }}
        </button>
      </form>
    </section>
  @else
    <div class="uw-card" style="text-align:center;">
      <h2 style="margin-top:0;">No actions available</h2>
      <p>Add wellness actions to the database to show a recommendation here.</p>
    </div>
  @endif
</div>

@endsection
