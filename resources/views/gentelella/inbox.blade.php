@extends('layouts.app')

@section('title', __('titles.inbox').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="inbox" data-breadcrumb="Home > Inbox"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'inbox'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.inbox')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.communication') }}</div>
        <h1 class="page-title">{{ __('titles.inbox') }}</h1>
      </div>
      <div class="page-actions">
        <button class="btn btn-outline" type="button">Mark all read</button>
        <button class="btn btn-primary" type="button">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 14L14 2M14 2H6M14 2v8"/></svg>
          Compose
        </button>
      </div>
    </div>
  </div>

  <div class="card">
    <div id="inbox-root"></div>
  </div>

</div>

    @include('layouts.footer')
  
</main>
@endsection

@push('scripts')
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}"></script>
@endpush
