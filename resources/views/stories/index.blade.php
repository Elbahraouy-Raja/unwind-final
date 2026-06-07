@extends('layouts.unwind')
@section('title', 'Recovery Stories')

@section('content')

<div class="uw-page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
  <div>
    <h1>Recovery Stories</h1>
    <p>Approved stories from students across UNWIND. Browse the catalog, then spend {{ $storyReadCost }} credit to read a story in full.</p>
  </div>
  <a href="{{ route('stories.create') }}" class="uw-btn uw-btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1rem;height:1rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    Share your story
  </a>
</div>

@if($freeReading ?? false)
  <div class="uw-notice uw-notice-accent" style="margin-bottom:1.5rem;max-width:52rem;">
    <p style="margin:0;color:var(--fg);">Stories are free for you right now because UNWIND detected that extra support may help.</p>
  </div>
@else
  <div class="uw-notice uw-notice-warm" style="margin-bottom:1.5rem;max-width:52rem;">
    <p style="margin:0;color:var(--fg);">Reading a full story costs {{ $storyReadCost }} credit. You currently have {{ auth()->user()->credits }} credits.</p>
  </div>
@endif

@if(($submittedStories ?? collect())->count())
  <section class="uw-card" style="max-width:52rem;margin-bottom:1.5rem;">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:1rem;">
      <div>
        <h2 style="margin:0;">Your submitted stories</h2>
        <p style="margin:.25rem 0 0;font-size:.9rem;">Pending stories stay visible here while they wait for approval.</p>
      </div>
      <span class="uw-badge uw-badge-info">{{ $submittedStories->count() }} submitted</span>
    </div>

    <div style="display:flex;flex-direction:column;gap:.75rem;">
      @foreach($submittedStories as $story)
        <article class="uw-story-card" style="padding:1rem;" id="submitted-story-{{ $story->id }}">
          <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.5rem;">
            <span class="uw-badge {{ $story->is_approved ? 'uw-badge-primary' : 'uw-badge-warm' }}">{{ $story->is_approved ? 'Approved' : 'Pending approval' }}</span>
            <span class="uw-badge uw-badge-info">Submitted {{ $story->created_at->diffForHumans() }}</span>
          </div>
          <p style="margin:0;color:var(--fg);font-size:.92rem;line-height:1.7;">{{ $story->content }}</p>
        </article>
      @endforeach
    </div>
  </section>
@endif

<div style="display:flex;flex-direction:column;gap:1rem;max-width:52rem;">
  @forelse($stories ?? [] as $story)
    @php
      $hasRead = in_array((int) $story->id, $readStoryIds ?? [], true);
      $isAuthor = (int) $story->user_id === (int) auth()->id();
      $canRead = ($freeReading ?? false) || $hasRead || $isAuthor;
    @endphp

    <article id="story-{{ $story->id }}" class="uw-story-card" style="display:flex;gap:1.5rem;align-items:flex-start;">
      <div class="uw-action-icon" style="flex-shrink:0;width:3.5rem;height:3.5rem;border-radius:1rem;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:1.4rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
      </div>
      <div style="flex:1;min-width:0;">
        <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.5rem;">
          <span class="uw-badge uw-badge-primary">Approved</span>
          <span class="uw-badge uw-badge-info">{{ $story->user->anonymous_token ?? $story->user->name ?? 'Anonymous student' }}</span>
          @if($canRead)
            <span class="uw-badge uw-badge-accent">Readable</span>
          @else
            <span class="uw-badge uw-badge-warm">{{ $storyReadCost }} credit to read</span>
          @endif
        </div>

        @if($canRead)
          <p style="margin:0 0 .75rem;font-size:.95rem;line-height:1.75;color:var(--fg);">{{ $story->content }}</p>
        @else
          <p style="margin:0 0 .75rem;font-size:.95rem;line-height:1.75;color:var(--fg);">{{ \Illuminate\Support\Str::limit($story->content, 180) }}</p>
          <form method="POST" action="{{ route('stories.read', $story) }}" style="margin:.85rem 0 0;">
            @csrf
            <button type="submit" class="uw-btn uw-btn-primary" @disabled(! ($canAffordStory ?? false))>
              Read full story for {{ $storyReadCost }} credit
            </button>
            @unless($canAffordStory ?? false)
              <p style="margin:.5rem 0 0;color:var(--muted);font-size:.82rem;">Complete a micro-action to earn enough credits.</p>
            @endunless
          </form>
        @endif

        <span style="font-size:.8rem;color:var(--muted);">Shared {{ $story->created_at->diffForHumans() }}</span>
      </div>
    </article>
  @empty
    <div style="text-align:center;padding:3rem 1rem;color:var(--muted);">
      <p>No approved stories are available yet.</p>
      <a href="{{ route('stories.create') }}" class="uw-btn uw-btn-primary" style="display:inline-flex;margin-top:1rem;">Share Your Story</a>
    </div>
  @endforelse
</div>

@endsection
