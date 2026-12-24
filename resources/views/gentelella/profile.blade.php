@extends('layouts.app')

@php
  $profileUser = auth()->user();
  $profileName = trim((string) $profileUser?->name);
  $profileInitial = mb_strtoupper(mb_substr($profileName !== '' ? $profileName : '?', 0, 1));
  $profileRole = $profileUser?->role === 'admin' ? 'admin' : 'user';
@endphp

@section('title', __('titles.profile').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="profile" data-breadcrumb="Home > Profile"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'profile'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.profile')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.account') }}</div>
        <h1 class="page-title">{{ __('titles.your_profile') }}</h1>
      </div>
    </div>
  </div>

  @if (session('status'))
    <div class="users-flash" role="status">{{ session('status') }}</div>
  @endif

  <div class="row col-4-8">
    <!-- Profile summary -->
    <div class="card" style="display:flex;align-items:center;justify-content:center;height:100%">
      <div class="card-body" style="text-align:center;padding:24px 16px;width:100%">
        <div style="width:96px;height:96px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-dk));margin:0 auto 12px;display:flex;align-items:center;justify-content:center;color:white;font-size:32px;font-weight:600">{{ $profileInitial }}</div>
        <div style="font-size:16px;font-weight:600;color:var(--text)">{{ $profileName }}</div>
        <div style="font-size:12.5px;color:var(--text-muted);margin-top:2px">{{ $profileRole === 'admin' ? __('titles.administrator') : __('titles.user') }}</div>
        <div style="margin-top:14px;display:flex;gap:6px;justify-content:center">
          <button class="btn btn-outline btn-sm">{{ __('titles.change_avatar') }}</button>
        </div>
      </div>
    </div>

    <!-- Profile form -->
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">{{ __('titles.personal_information') }}</div>
          <div class="card-subtitle">{{ __('titles.personal_information_desc') }}</div>
        </div>
      </div>
      <div class="card-body">
        <form id="profile-form" method="POST" action="{{ route('gentelella.profile.update') }}" novalidate data-reset-on-submit="false">
          @csrf
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="fullName">{{ __('titles.full_name') }} <span class="required">*</span></label>
              <input type="text" id="fullName" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $profileName) }}" required>
              <div class="profile-form-error" id="full-name-error" @if (! $errors->has('name')) hidden @endif>{{ $errors->first('name') ?: __('titles.full_name_required') }}</div>
            </div>
            <div class="form-group">
              <label class="form-label" for="email2">{{ __('titles.email') }} <span class="required">*</span></label>
              <input type="email" id="email2" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profileUser?->email) }}">
              @error('email')
                <div class="profile-form-error">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="password">{{ __('titles.change_password') }}</label>
              <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
            </div>
            <div class="form-group">
              <label class="form-label" for="password_confirmation">{{ __('titles.confirm_password') }}</label>
              <input type="password" id="password_confirmation" name="password_confirmation" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
              <div class="profile-form-error" id="password-match-error" @if (! $errors->has('password')) hidden @endif>{{ $errors->first('password') ?: __('titles.passwords_mismatch') }}</div>
            </div>
          </div>

          <div class="form-actions right">
            <button class="btn btn-primary" type="submit">{{ __('titles.save_changes') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

    @include('layouts.footer')
  
</main>
@endsection

@push('scripts')
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}"></script>
    <script>
      (function () {
        var form = document.getElementById('profile-form');
        var fullName = document.getElementById('fullName');
        var nameError = document.getElementById('full-name-error');
        var password = document.getElementById('password');
        var confirmation = document.getElementById('password_confirmation');
        var error = document.getElementById('password-match-error');
        var mismatchMessage = @json(__('titles.passwords_mismatch'));
        var minMessage = @json(__('titles.password_min'));

        function passwordsMatch() {
          return password.value === confirmation.value;
        }

        function showNameState() {
          var missing = fullName.value.trim() === '';
          fullName.classList.toggle('is-invalid', missing);
          nameError.hidden = !missing;
          return !missing;
        }

        function showMatchState() {
          var filled = password.value !== '' || confirmation.value !== '';
          var mismatch = filled && !passwordsMatch();
          var tooShort = filled && passwordsMatch() && password.value.length < 8;
          var invalid = mismatch || tooShort;
          confirmation.classList.toggle('is-invalid', invalid);
          password.classList.toggle('is-invalid', invalid);
          if (mismatch) {
            error.textContent = mismatchMessage;
          } else if (tooShort) {
            error.textContent = minMessage;
          }
          error.hidden = !invalid;
          return !invalid;
        }

        fullName.addEventListener('input', showNameState);
        password.addEventListener('input', showMatchState);
        confirmation.addEventListener('input', showMatchState);
        form.addEventListener('submit', function (event) {
          var nameOk = showNameState();
          var passwordsOk = showMatchState();
          if (!nameOk || !passwordsOk) {
            event.preventDefault();
            if (!nameOk) {
              fullName.focus();
            } else {
              confirmation.focus();
            }
          }
        });
      })();
    </script>
@endpush
