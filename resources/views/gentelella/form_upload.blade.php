@extends('layouts.app')

@section('title', __('titles.upload_page').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="form-upload" data-breadcrumb="Home > Forms > Upload"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'form-upload'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.forms'), 'href' => '/form'], ['label' => __('titles.upload')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.forms') }}</div>
        <h1 class="page-title">{{ __('titles.upload_page') }}</h1>
      </div>
    </div>
  </div>

  <div class="row col-1">
    <div class="card">
      <div class="card-header"><div><div class="card-title">Upload files</div><div class="card-subtitle">Drag & drop or click to browse · Max 50 MB per file</div></div></div>
      <div class="card-body">
        <label class="dropzone" id="dz" for="file">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21V9M6 13l6-6 6 6"/><path d="M3 3h18"/></svg>
          <div class="hint">Drop files here or click to browse</div>
          <div class="sub">PNG, JPG, PDF up to 50 MB · or paste from clipboard</div>
          <input type="file" id="file" multiple style="display:none">
        </label>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Recent uploads</div><div class="card-subtitle">3 files · 4.7 MB</div></div>
        <button class="btn btn-outline btn-sm">Clear all</button>
      </div>
      <div class="card-body" style="padding:8px 16px">
        <div class="upload-row">
          <div class="icon">PDF</div>
          <div><div class="cell-strong">Q4-Report-2025.pdf</div><div style="font-size:11px;color:var(--text-muted)">2.3 MB · uploaded just now</div></div>
          <div style="width:120px"><div class="progress-thin"><div class="bar" style="width:100%;background:var(--green)"></div></div></div>
          <div><span class="status status-green">Done</span></div>
        </div>
        <div class="upload-row">
          <div class="icon">PNG</div>
          <div><div class="cell-strong">hero-mockup-v3.png</div><div style="font-size:11px;color:var(--text-muted)">1.8 MB · uploading…</div></div>
          <div style="width:120px"><div class="progress-thin"><div class="bar" style="width:64%;background:var(--primary)"></div></div></div>
          <div style="font-size:11.5px;color:var(--text-muted)">64%</div>
        </div>
        <div class="upload-row">
          <div class="icon">CSV</div>
          <div><div class="cell-strong">customer-export.csv</div><div style="font-size:11px;color:var(--text-muted)">0.6 MB · queued</div></div>
          <div style="width:120px"><div class="progress-thin"><div class="bar" style="width:0%"></div></div></div>
          <div><button class="btn btn-outline btn-sm">Cancel</button></div>
        </div>
      </div>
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
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/form_upload-BB1SvnGU.js') }}"></script>
@endpush
