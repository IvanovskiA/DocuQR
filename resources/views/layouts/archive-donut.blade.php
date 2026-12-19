<div class="donut-block">
  <div class="donut-svg" style="width:132px;height:132px">
    <div class="docuqr-donut" data-donut='@json($segments)' style="width:100%;height:100%"></div>
    <div class="donut-center-label">
      <div class="num">{{ $center }}</div>
      <div class="sub">{{ $subtitle }}</div>
    </div>
  </div>
  <div class="donut-legend">
    @foreach ($segments as $segment)
      <div class="donut-legend-item">
        <span class="dot" style="background:{{ $segment['color'] }}"></span>
        <span class="donut-legend-name">{{ $segment['name'] }}</span>
        <span class="pct">{{ $segment['display'] ?? $segment['value'] }} ({{ $segment['percent'] }}%)</span>
      </div>
    @endforeach
  </div>
</div>
