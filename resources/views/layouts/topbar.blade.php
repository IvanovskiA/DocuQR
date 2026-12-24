@php
    $crumbs = $crumbs ?? [];
    $menuName = trim((string) auth()->user()?->name);
    $menuInitial = mb_strtoupper(mb_substr($menuName !== '' ? $menuName : '?', 0, 1));
@endphp
<header class="topbar">
  <div class="topbar-left">
    <button class="sidebar-toggle" type="button" aria-label="{{ __('titles.open_menu') }}" aria-controls="sidebar" aria-expanded="false">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <nav class="breadcrumb" aria-label="{{ __('titles.breadcrumb') }}">
      <a href="/dashboard">{{ __('titles.home') }}</a>
      @foreach ($crumbs as $crumb)
        <span class="sep" aria-hidden="true">›</span>
        @if (! empty($crumb['href']) && ! $loop->last)
          <a href="{{ $crumb['href'] }}">{{ $crumb['label'] }}</a>
        @else
          <span class="current" aria-current="page">{{ $crumb['label'] }}</span>
        @endif
      @endforeach
    </nav>
  </div>
  <div class="topbar-right">
    @include('layouts.language-switcher')
    <button class="tb-btn theme-toggle" type="button" title="{{ __('titles.toggle_theme') }}" aria-label="{{ __('titles.toggle_theme') }}" aria-pressed="false">
      <svg class="theme-icon-light" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
      <svg class="theme-icon-dark" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    <span class="tb-user-name">{{ $menuName }}</span>
    <button class="tb-avatar" type="button" aria-label="{{ __('titles.account_menu') }}" aria-haspopup="menu" aria-expanded="false">{{ $menuInitial }}</button>
  </div>
</header>
