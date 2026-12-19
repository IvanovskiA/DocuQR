@php
    $locale = app()->getLocale();
@endphp
<div class="lang-switch">
  <button class="tb-btn lang-toggle" type="button" title="{{ __('titles.language') }}" aria-label="{{ __('titles.language') }}" aria-haspopup="menu" aria-expanded="false">
    @include('layouts.flags', ['flag' => $locale])
  </button>
  <div class="lang-menu" role="menu" hidden>
    <a class="lang-option {{ $locale === 'en' ? 'active' : '' }}" role="menuitem" href="{{ route('locale.update', 'en') }}">
      @include('layouts.flags', ['flag' => 'en'])
      <span>{{ __('titles.english') }}</span>
    </a>
    <a class="lang-option {{ $locale === 'mk' ? 'active' : '' }}" role="menuitem" href="{{ route('locale.update', 'mk') }}">
      @include('layouts.flags', ['flag' => 'mk'])
      <span>{{ __('titles.macedonian') }}</span>
    </a>
  </div>
</div>
