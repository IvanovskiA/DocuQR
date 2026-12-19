@php
    $active = $active ?? '';
@endphp
<aside class="sidebar" aria-label="{{ __('titles.primary_navigation') }}">
  <div class="sidebar-brand">
    <div class="brand-icon">D</div>
    <div class="brand-name">DocuQR</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-group">
      <a class="nav-link {{ $active === 'dashboard' ? 'active' : '' }}" href="/dashboard" @if($active === 'dashboard') aria-current="page" @endif>
        <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="4" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="10" width="7" height="11" rx="1.5"/></svg>
        <span class="nav-text">{{ __('titles.dashboard') }}</span>
      </a>

      <a class="nav-link {{ $active === 'files' ? 'active' : '' }}" href="/file_manager" @if($active === 'files') aria-current="page" @endif>
        <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 7a2 2 0 012-2h4l2 2h7a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
        <span class="nav-text">{{ __('titles.files') }}</span>
      </a>

      @if(auth()->user()?->role === 'admin')
      <a class="nav-link {{ $active === 'user_management' ? 'active' : '' }}" href="/user_management" @if($active === 'user_management') aria-current="page" @endif>
        <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span class="nav-text">{{ __('titles.user_management') }}</span>
      </a>
      @endif
    </div>
  </nav>
</aside>
