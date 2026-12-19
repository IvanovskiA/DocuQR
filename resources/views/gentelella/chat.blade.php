@extends('layouts.app')

@section('title', __('titles.chat').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="chat" data-breadcrumb="Home > Chat"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'chat'])
  

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.chat')]]])
  
<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.apps') }}</div>
        <h1 class="page-title">{{ __('titles.chat') }}</h1>
      </div>
      <div class="page-actions">
        <button class="btn btn-outline">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
          Search messages
        </button>
        <button class="btn btn-primary">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 2v12M2 8h12"/></svg>
          New chat
        </button>
      </div>
    </div>
  </div>

  <div class="card chat-card">
    <div class="chat-layout">
      <!-- ── CONVERSATION RAIL ── -->
      <aside class="chat-rail">
        <div class="chat-rail-search">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
          <input type="text" placeholder="Search conversations…" aria-label="Search conversations">
        </div>
        <div class="chat-rail-tabs">
          <button class="chart-tab active">All</button>
          <button class="chart-tab">Unread</button>
          <button class="chart-tab">Groups</button>
        </div>
        <div class="chat-conversations" id="chat-conversations">
          <!-- rendered by inline script -->
        </div>
      </aside>

      <!-- ── ACTIVE THREAD ── -->
      <section class="chat-thread">
        <header class="chat-thread-head">
          <div class="chat-thread-peer">
            <div class="av" id="thread-avatar" style="background:linear-gradient(135deg,var(--primary),var(--primary-dk))">SK</div>
            <div>
              <div class="name" id="thread-name">Sarah Kowalski</div>
              <div class="presence"><span class="dot"></span> Online · last active 2m ago</div>
            </div>
          </div>
          <div class="chat-thread-actions">
            <button class="tb-btn" aria-label="Voice call"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z"/></svg></button>
            <button class="tb-btn" aria-label="Video call"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg></button>
            <button class="card-opt-btn" aria-label="More options"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="8" cy="3" r="1.2"/><circle cx="8" cy="8" r="1.2"/><circle cx="8" cy="13" r="1.2"/></svg></button>
          </div>
        </header>

        <div class="chat-messages" id="chat-messages">
          <!-- rendered by inline script -->
        </div>

        <form class="chat-composer" id="chat-composer" data-reset-on-submit="false" action="#" onsubmit="event.preventDefault()">
          <button type="button" class="composer-btn" aria-label="Attach"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66L9.41 17.41a2 2 0 01-2.83-2.83l8.49-8.48"/></svg></button>
          <input type="text" id="chat-input" placeholder="Write a message…" aria-label="Message" autocomplete="off" required>
          <button type="button" class="composer-btn" aria-label="Emoji"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg></button>
          <button type="submit" class="btn btn-primary composer-send" aria-label="Send">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2L7 9M14 2l-5 13-2-6-6-2 13-5z"/></svg>
            Send
          </button>
        </form>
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
    <script type="module" crossorigin src="{{ asset('assets/gentelella/js/chat-DyId5NV7.js') }}"></script>
@endpush
