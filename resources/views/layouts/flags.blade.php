@php
    $flag = $flag ?? 'en';
@endphp
@if ($flag === 'mk')
  <svg class="lang-flag" width="18" height="12" viewBox="0 0 18 12" aria-hidden="true">
    <rect width="18" height="12" fill="#d20000"/>
    <polygon points="9,6 18,0 18,1.6" fill="#ffe600"/>
    <polygon points="9,6 18,12 18,10.4" fill="#ffe600"/>
    <polygon points="9,6 0,0 0,1.6" fill="#ffe600"/>
    <polygon points="9,6 0,12 0,10.4" fill="#ffe600"/>
    <polygon points="9,6 7.2,0 10.8,0" fill="#ffe600"/>
    <polygon points="9,6 7.2,12 10.8,12" fill="#ffe600"/>
    <polygon points="9,6 0,4.6 0,7.4" fill="#ffe600"/>
    <polygon points="9,6 18,4.6 18,7.4" fill="#ffe600"/>
    <circle cx="9" cy="6" r="2.15" fill="#ffe600"/>
    <circle cx="9" cy="6" r="1.45" fill="#d20000"/>
  </svg>
@else
  <svg class="lang-flag" width="18" height="12" viewBox="0 0 18 12" aria-hidden="true">
    <rect width="18" height="12" fill="#012169"/>
    <path d="M0 0l18 12M18 0L0 12" stroke="#fff" stroke-width="2.2"/>
    <path d="M0 0l18 12M18 0L0 12" stroke="#c8102e" stroke-width="1.1"/>
    <path d="M9 0v12M0 6h18" stroke="#fff" stroke-width="3.4"/>
    <path d="M9 0v12M0 6h18" stroke="#c8102e" stroke-width="2"/>
  </svg>
@endif
