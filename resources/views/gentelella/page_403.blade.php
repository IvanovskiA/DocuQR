@extends('layouts.standalone')

@section('title', 'Forbidden | Gentelella 2026 v4')

@section('body_attrs')

@endsection

@section('content')
<div class="error-page">
  <div class="error-content">
    <div class="error-code">403</div>
    <div class="error-title">Access denied</div>
    <div class="error-message">
      You don't have permission to view this page. If you think this is a
      mistake, please reach out to your account administrator.
    </div>
    <div class="error-actions">
      <a href="/dashboard" class="btn btn-primary">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 2L2 7v7h12V7L8 2z"/><path d="M6 14V9h4v5"/></svg>
        Back to dashboard
      </a>
      <a href="/login" class="btn btn-outline">Sign in as another user</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}"></script>
@endpush
