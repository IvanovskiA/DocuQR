@extends('layouts.app')

@section('title', __('titles.products').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="pages" data-breadcrumb="Home > Products"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'pages'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.products')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.catalog') }}</div>
        <h1 class="page-title">{{ __('titles.products') }}</h1>
      </div>
      <div class="page-actions">
        <button class="btn btn-outline">Categories</button>
        <button class="btn btn-primary">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 8h8M8 4v8"/></svg>
          Add product
        </button>
      </div>
    </div>
  </div>

  <!-- Filter bar -->
  <div class="card" style="margin-bottom:16px">
    <div class="card-body" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;padding:12px 16px">
      <span style="font-size:12px;color:var(--text-muted);font-weight:var(--font-weight-medium)">Filter:</span>
      <span class="chip chip-primary active">Apparel<button type="button" class="chip-close" aria-label="Remove Apparel">×</button></span>
      <span class="chip">Accessories</span>
      <span class="chip">Electronics</span>
      <span class="chip">Home</span>
      <span class="chip">In stock</span>
      <span class="chip chip-yellow active">On sale<button type="button" class="chip-close" aria-label="Remove On sale">×</button></span>
      <span style="margin-left:auto;font-size:12px;color:var(--text-muted)">128 results</span>
      <select class="form-control" style="width:140px;height:32px" aria-label="Sort orders">
        <option>Sort: Newest</option>
        <option>Sort: Price ↑</option>
        <option>Sort: Price ↓</option>
        <option>Sort: Best-selling</option>
      </select>
    </div>
  </div>

  <div class="row col-3" id="products-grid"></div>

</div>

    @include('layouts.footer')
  
</main>
@endsection

@push('scripts')
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/rolldown-runtime-B9LfUkkB.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/toast-Ci0YlSib.js') }}">
    <link rel="modulepreload" crossorigin href="{{ asset('assets/gentelella/js/main-v4-CIHEXnZA.js') }}">
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/e_commerce-DNQzFVeI.js') }}"></script>
@endpush
