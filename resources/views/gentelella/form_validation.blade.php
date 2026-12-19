@extends('layouts.app')

@section('title', __('titles.validation_states').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="form-validation" data-breadcrumb="Home > Forms > Validation"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'form-validation'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.forms'), 'href' => '/form'], ['label' => __('titles.validation')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.forms') }}</div>
        <h1 class="page-title">{{ __('titles.validation_states') }}</h1>
      </div>
    </div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Native validation</div></div>
      <div class="card-body">
        <form id="validate-form" novalidate action="#" onsubmit="event.preventDefault()">
          <div class="form-group">
            <label class="form-label" for="vEmail">Email <span class="required">*</span></label>
            <input id="vEmail" type="email" class="form-control" required placeholder="you@@company.com">
          </div>
          <div class="form-group">
            <label class="form-label" for="vUrl">Website</label>
            <input id="vUrl" type="url" class="form-control" placeholder="https://…">
          </div>
          <div class="form-group">
            <label class="form-label" for="vPwd">Password <span class="required">*</span></label>
            <input id="vPwd" type="password" class="form-control" required minlength="8" placeholder="Min 8 characters">
            <div class="form-help">Must be at least 8 characters.</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="vAge">Age</label>
            <input id="vAge" type="number" class="form-control" min="18" max="120" placeholder="18+">
          </div>
          <div class="form-actions right">
            <button type="reset" class="btn btn-outline">Reset</button>
            <button type="submit" class="btn btn-primary">Validate</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><div class="card-title">All states</div></div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Default</label>
          <input class="form-control" placeholder="Untouched" aria-label="Default state">
        </div>
        <div class="form-group">
          <label class="form-label">Valid</label>
          <input class="form-control" aria-label="Valid state" value="aigars@@colorlib.com" style="border-color:var(--green);box-shadow:0 0 0 3px var(--green-lt)">
          <div class="form-help" style="color:var(--green)">Looks good.</div>
        </div>
        <div class="form-group">
          <label class="form-label">Invalid</label>
          <input class="form-control is-invalid" value="not-an-email" aria-label="Invalid state">
          <div class="form-error">Please enter a valid email.</div>
        </div>
        <div class="form-group">
          <label class="form-label">Disabled</label>
          <input class="form-control" disabled value="Read-only field" aria-label="Disabled field">
        </div>
        <div class="form-group">
          <label class="form-label">With helper</label>
          <input class="form-control" placeholder="Enter slug" aria-label="With helper">
          <div class="form-help">Lowercase letters, numbers, and hyphens only.</div>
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
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/form_validation-BXohu46w.js') }}"></script>
@endpush
