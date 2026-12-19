@extends('layouts.app')

@section('title', __('titles.kanban').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="kanban" data-breadcrumb="Home > Kanban"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'kanban'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.kanban')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper kanban-page">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.apps') }}</div>
        <h1 class="page-title">{{ __('titles.kanban_board') }}</h1>
      </div>
      <div class="page-actions">
        <div class="page-search" style="width:220px">
          <svg class="s-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
          <input type="text" id="kanban-filter" placeholder="Filter cards…" aria-label="Filter cards">
        </div>
        <button class="btn btn-outline">Filters</button>
        <button class="btn btn-primary" id="kanban-add-btn">+ New card</button>
      </div>
    </div>
  </div>

  <div id="kanban-board" class="kanban-board"></div>

</div>

    @include('layouts.footer')
  
</main>
@endsection

@push('scripts')
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}">
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/kanban-B3wFniUH.js') }}"></script>
@endpush
