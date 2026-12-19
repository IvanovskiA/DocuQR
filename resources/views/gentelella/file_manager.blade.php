@extends('layouts.app')

@section('title', __('titles.files').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="files" data-breadcrumb="Home > Files"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'files'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.files')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.apps') }}</div>
        <h1 class="page-title">{{ __('titles.files') }}</h1>
      </div>
      <div class="page-actions">
        <button class="btn btn-outline" id="new-folder-btn">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 4a1 1 0 011-1h3l2 2h5a1 1 0 011 1v6a1 1 0 01-1 1H3a1 1 0 01-1-1V4z"/><path d="M8 7v4M6 9h4"/></svg>
          {{ __('titles.new_folder') }}
        </button>
        <button class="btn btn-primary" id="upload-btn">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 11v3H2v-3"/><path d="M11 6L8 3 5 6"/><line x1="8" y1="3" x2="8" y2="11"/></svg>
          {{ __('titles.upload') }}
        </button>
      </div>
    </div>
  </div>

  <div class="card file-manager">
    <div class="fm-layout">
      <!-- Tree sidebar -->
      <aside class="fm-tree-wrap">
        <div id="fm-tree" class="fm-tree"></div>
      </aside>

      <!-- Main area -->
      <section class="fm-main">
        <div class="fm-toolbar">
          <nav class="fm-breadcrumb breadcrumb" id="fm-breadcrumb" aria-label="{{ __('titles.path') }}"></nav>
          <div class="fm-toolbar-actions">
            <div class="page-search" style="width:200px">
              <svg class="s-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
              <input type="text" placeholder="{{ __('titles.search_files') }}" aria-label="{{ __('titles.search_files_label') }}">
            </div>
            <div class="fm-view-toggle">
              <button type="button" class="view-btn active" id="view-grid" aria-label="{{ __('titles.grid_view') }}">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="5" height="5" rx="1"/><rect x="9" y="2" width="5" height="5" rx="1"/><rect x="2" y="9" width="5" height="5" rx="1"/><rect x="9" y="9" width="5" height="5" rx="1"/></svg>
              </button>
              <button type="button" class="view-btn" id="view-list" aria-label="{{ __('titles.list_view') }}">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="2" y1="4" x2="14" y2="4"/><line x1="2" y1="8" x2="14" y2="8"/><line x1="2" y1="12" x2="14" y2="12"/></svg>
              </button>
            </div>
          </div>
        </div>

        <div id="fm-grid" class="fm-grid view-grid"></div>

        <div id="fm-empty" class="fm-empty" hidden>
          <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 7a2 2 0 012-2h4l2 2h7a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
          <div class="empty-title">{{ __('titles.folder_empty') }}</div>
          <div class="empty-desc">{{ __('titles.folder_empty_desc') }}</div>
        </div>
      </section>
    </div>
  </div>

</div>

    @include('layouts.footer')
  
</main>
@endsection

@push('scripts')
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}">
    <script src="{{ asset('js/docuqr-qr.js') }}?v=no-mock"></script>
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/file_manager-BEsy2r88.js') }}?v=no-mock"></script>
@endpush
