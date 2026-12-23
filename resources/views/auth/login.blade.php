@extends('layouts.auth')

@section('title', __('titles.sign_in').' | DocuQR')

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

    <div class="auth-title">{{ __('titles.welcome_back') }}</div>
    <div class="auth-subtitle">{{ __('titles.sign_in_subtitle') }}</div>

    @if ($errors->any())
      <div class="auth-error" role="alert">{{ $errors->first() }}</div>
    @endif

    @if (session('status'))
      <div class="auth-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="email">{{ __('titles.email') }}</label>
        <div class="input-group">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="10" rx="1.5"/><path d="M2 5l6 4 6-4"/></svg>
          <input type="email" id="email" name="email" class="form-control" placeholder="you@@company.com" value="{{ old('email') }}" required autofocus>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">{{ __('titles.password') }}</label>
        <div class="input-group">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="7" width="10" height="7" rx="1.5"/><path d="M5 7V5a3 3 0 016 0v2"/></svg>
          <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
      </div>

      <div class="auth-actions">
        <label class="form-check">
          <input type="checkbox" name="remember" value="1" @checked(old('remember', true))> {{ __('titles.remember_me') }}
        </label>
        <a href="/forgot_password">{{ __('titles.forgot_password') }}</a>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;height:38px">
        {{ __('titles.sign_in') }}
      </button>
    </form>
  </div>
</div>
@endsection

@push('scripts')
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}"></script>
@endpush
