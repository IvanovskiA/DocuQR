@php
    $series = $series ?? [];
    $alt = $alt ?? false;
@endphp
<div class="docuqr-bars">
  @foreach ($series as $point)
    <div class="col" title="{{ $point['date'] }}: {{ $point['count'] }}">
      <div class="val">{{ $point['count'] }}</div>
      <div class="bar {{ $alt ? 'alt' : '' }}" style="height: {{ max(2, $point['height']) }}%"></div>
      <div class="lbl">{{ $point['label'] }}</div>
    </div>
  @endforeach
</div>
