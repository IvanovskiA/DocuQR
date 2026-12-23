@extends('layouts.auth')

@section('title', __('titles.reset_password_title').' | DocuQR')

@section('body_attrs')

@endsection

@section('content')
<div class="auth-page">
  <div class="auth-lang">
    @include('layouts.language-switcher')
  </div>
  <div class="auth-card">
    <div class="auth-brand">
      <div class="brand-icon">D</div>
      <div class="brand-name">DocuQR</div>
    </div>

    <div class="auth-title">{{ __('titles.reset_password_title') }}</div>
    <div class="auth-subtitle">{{ __('titles.reset_password_subtitle') }}</div>

    @if (! $tokenIsValid)
      <div class="auth-error" role="alert">{{ __('titles.reset_token_invalid') }}</div>
    @else
      @if ($errors->any())
        <div class="auth-error" role="alert">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ url('/reset_password') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="form-group">
          <label class="form-label" for="password">{{ __('titles.new_password') }}</label>
          <div class="input-group">
            <svg class="input-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="7" width="10" height="7" rx="1.5"/><path d="M5 7V5a3 3 0 016 0v2"/></svg>
            <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" minlength="8" required autofocus>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="password_confirmation">{{ __('titles.confirm_password') }}</label>
          <div class="input-group">
            <svg class="input-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="7" width="10" height="7" rx="1.5"/><path d="M5 7V5a3 3 0 016 0v2"/></svg>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="••••••••" minlength="8" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;height:38px">
          {{ __('titles.reset_password') }}
        </button>
      </form>
    @endif

    <div style="text-align:center;margin-top:16px">
      <a href="/login" class="btn btn-outline" style="display:inline-flex;justify-content:center">
        {{ __('titles.back_to_sign_in') }}
      </a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}"></script>
@endpush
