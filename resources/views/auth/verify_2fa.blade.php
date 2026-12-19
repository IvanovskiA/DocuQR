@extends('layouts.auth')

@section('title', 'Two-factor verification | Gentelella 2026 v4')

@section('body_attrs')

@endsection

@section('content')
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-brand">
      <div class="brand-icon">G</div>
      <div class="brand-name">Gentelella <small style="font-weight:400;color:var(--text-muted);font-size:13px;margin-left:2px">v4</small></div>
    </div>

    <div class="auth-title">Two-factor verification</div>
    <div class="auth-subtitle">Enter the 6-digit code from your authenticator app to continue.</div>

    <form id="otp-form" action="#" onsubmit="event.preventDefault()">
      <div class="otp-grid" role="group" aria-label="One-time password">
        <input class="otp-input" aria-label="Digit 1 of 6" type="text" inputmode="numeric" pattern="[0-9]" maxlength="1" autocomplete="one-time-code" autofocus required>
        <input class="otp-input" aria-label="Digit 2 of 6" type="text" inputmode="numeric" pattern="[0-9]" maxlength="1" autocomplete="off" required>
        <input class="otp-input" aria-label="Digit 3 of 6" type="text" inputmode="numeric" pattern="[0-9]" maxlength="1" autocomplete="off" required>
        <input class="otp-input" aria-label="Digit 4 of 6" type="text" inputmode="numeric" pattern="[0-9]" maxlength="1" autocomplete="off" required>
        <input class="otp-input" aria-label="Digit 5 of 6" type="text" inputmode="numeric" pattern="[0-9]" maxlength="1" autocomplete="off" required>
        <input class="otp-input" aria-label="Digit 6 of 6" type="text" inputmode="numeric" pattern="[0-9]" maxlength="1" autocomplete="off" required>
      </div>

      <div class="otp-meta">
        <span>Didn't get a code? <a href="#" id="resend-code">Resend</a></span>
        <span id="otp-timer">Expires in <strong>04:59</strong></span>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;height:38px">
        Verify
      </button>
    </form>

    <div class="auth-divider">or</div>

    <div style="text-align:center;font-size:12.5px">
      <a href="#">Use a backup code</a>
    </div>

    <div class="auth-footer">
      <a href="/login">← Back to sign in</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}">
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/verify_2fa-P5q9IGUc.js') }}"></script>
@endpush
