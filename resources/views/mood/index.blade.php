@extends('layouts.unwind')
@section('title', 'Mood Check-in')

@section('content')

<div class="uw-page-header">
  <h1>How are you feeling today?</h1>
  <p>Checking in takes 30 seconds and helps you notice patterns over time.</p>
</div>

@if($todayLog ?? false)
  <div class="uw-notice uw-notice-primary" style="max-width:40rem;margin:0 auto 1.5rem;">
    <p style="margin:0;color:var(--fg);">Your latest check-in today is {{ $todayLog->score }}/5. You can submit another check-in if your day has changed.</p>
  </div>
@endif

<div class="uw-steps" id="steps-indicator">
  <div class="uw-step-dot active" id="dot-0"></div>
  <div class="uw-step-dot future" id="dot-1"></div>
</div>

<div id="step-mood" class="uw-card" style="max-width:40rem;margin:0 auto 2rem;">
  <h3 style="text-align:center;margin-bottom:.5rem;">Pick your vibe</h3>
  <p style="text-align:center;margin-bottom:1.75rem;font-size:.9rem;">Go with your gut. There is no wrong answer.</p>

  <div class="uw-mood-row" id="mood-row">
    @foreach([
      ['value'=>5,'emoji'=>'😄','label'=>'Great','tag'=>'energized'],
      ['value'=>4,'emoji'=>'🙂','label'=>'Good','tag'=>'steady'],
      ['value'=>3,'emoji'=>'😐','label'=>'Okay','tag'=>'neutral'],
      ['value'=>2,'emoji'=>'😔','label'=>'Low','tag'=>'sad'],
      ['value'=>1,'emoji'=>'😞','label'=>'Tough','tag'=>'exhausted'],
    ] as $mood)
      <button type="button" class="uw-mood-btn" data-value="{{ $mood['value'] }}" data-tag="{{ $mood['tag'] }}" onclick="selectMood({{ $mood['value'] }}, '{{ $mood['tag'] }}')">
        <span class="uw-mood-emoji">{{ $mood['emoji'] }}</span>
        <span>{{ $mood['label'] }}</span>
      </button>
    @endforeach
  </div>
</div>

<div id="step-note" class="uw-card" style="max-width:40rem;margin:0 auto 2rem;display:none;">
  <h3 style="margin-bottom:.5rem;">Want to add a tag?</h3>
  <p style="margin-bottom:1.25rem;font-size:.9rem;">One short word is enough. You can change it before saving.</p>

  <form method="POST" action="{{ route('mood.store') }}">
    @csrf
    <input type="hidden" name="score" id="score_input" value="{{ old('score') }}">

    <div class="uw-input-wrap" style="margin-bottom:1.25rem;">
      <label for="tag">Mood tag</label>
      <input id="tag" name="tag" class="uw-input" maxlength="30" placeholder="anxious, tired, hopeful..." value="{{ old('tag') }}">
      @error('score')<span class="uw-error-text">{{ $message }}</span>@enderror
      @error('tag')<span class="uw-error-text">{{ $message }}</span>@enderror
    </div>

    <div style="display:flex;gap:.75rem;">
      <button type="button" class="uw-btn uw-btn-ghost" onclick="goBack()">Back</button>
      <button type="submit" class="uw-btn uw-btn-primary" style="flex:1;">Save Check-in</button>
    </div>
  </form>
</div>

@if(($recentLogs ?? collect())->count())
<div style="max-width:40rem;margin:0 auto;">
  <h3 style="margin-bottom:1rem;">Your recent check-ins</h3>
  <div class="uw-card" style="padding:1.25rem 1.5rem;">
    <div style="display:flex;gap:.75rem;align-items:flex-end;height:5rem;">
      @foreach($recentLogs as $entry)
        @php $h = ($entry->score / 5) * 100; @endphp
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:.3rem;">
          <div style="width:100%;border-radius:.5rem .5rem 0 0;background:var(--primary);opacity:.7;height:{{ $h }}%;min-height:4px;"></div>
          <span style="font-size:.7rem;color:var(--muted);">{{ \Carbon\Carbon::parse($entry->log_date)->format('D') }}</span>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endif

@push('scripts')
<script>
  function selectMood(value, tag) {
    document.querySelectorAll('.uw-mood-btn').forEach(b => b.classList.remove('selected'));
    document.querySelector(`[data-value="${value}"]`).classList.add('selected');

    setTimeout(() => {
      document.getElementById('step-mood').style.display = 'none';
      document.getElementById('step-note').style.display = 'block';
      document.getElementById('score_input').value = value;
      document.getElementById('tag').value = tag;
      document.getElementById('dot-0').classList.replace('active','done');
      document.getElementById('dot-1').classList.replace('future','active');
    }, 250);
  }

  function goBack() {
    document.getElementById('step-note').style.display = 'none';
    document.getElementById('step-mood').style.display = 'block';
    document.getElementById('dot-1').classList.replace('active','future');
    document.getElementById('dot-0').classList.replace('done','active');
  }
</script>
@endpush

@endsection
