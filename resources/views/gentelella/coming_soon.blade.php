@extends('layouts.standalone')

@section('title', 'Coming soon | Gentelella 2026 v4')

@section('body_attrs')

@endsection

@section('content')
<div class="error-page">
  <div class="error-content" style="max-width:560px">
    <div class="status-page-icon">
      <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"/>
        <path d="M12 6v6l4 2"/>
      </svg>
    </div>
    <div class="error-title">Coming soon</div>
    <div class="error-message">
      Something exciting is on the way. We're putting the finishing touches on a brand-new
      Gentelella v4 — sign up below and we'll let you know the moment it's ready.
    </div>

    <div class="countdown" id="countdown">
      <div class="countdown-cell"><div class="num" id="cd-days">00</div><div class="lbl">Days</div></div>
      <div class="countdown-cell"><div class="num" id="cd-hours">00</div><div class="lbl">Hours</div></div>
      <div class="countdown-cell"><div class="num" id="cd-mins">00</div><div class="lbl">Minutes</div></div>
      <div class="countdown-cell"><div class="num" id="cd-secs">00</div><div class="lbl">Seconds</div></div>
    </div>

    <form class="coming-soon-form" id="notify-form" data-reset-on-submit="false" action="#" onsubmit="event.preventDefault()">
      <div class="input-group" style="flex:1">
        <svg class="input-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="10" rx="1.5"/><path d="M2 5l6 4 6-4"/></svg>
        <input type="email" id="notify-email" class="form-control" placeholder="Get notified — your@@email.com" aria-label="Email for notifications" required>
      </div>
      <button type="submit" class="btn btn-primary">Notify me</button>
    </form>

    <div class="coming-soon-success" id="notify-success" hidden>
      ✓ Thanks — we'll send you an email when we launch.
    </div>
  </div>
</div>
@endsection

@push('scripts')
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}">
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/coming_soon-YRquENTl.js') }}"></script>
@endpush
