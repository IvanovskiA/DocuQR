@extends('layouts.auth')

@section('title', __('titles.forgot_password_title').' | DocuQR')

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

    <div class="auth-title">{{ __('titles.forgot_password_title') }}</div>
    <div class="auth-subtitle">{{ __('titles.forgot_password_subtitle') }}</div>

    @if ($errors->any())
      <div class="auth-error" role="alert">{{ $errors->first() }}</div>
    @endif

    @if (session('status'))
      <div class="auth-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ url('/forgot_password') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="email">{{ __('titles.email') }}</label>
        <div class="input-group">
          <svg class="input-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="10" rx="1.5"/><path d="M2 5l6 4 6-4"/></svg>
          <input type="email" id="email" name="email" class="form-control" placeholder="you@@company.com" value="{{ old('email') }}" required autofocus>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;height:38px">
        {{ __('titles.send_reset_link') }}
      </button>
    </form>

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
