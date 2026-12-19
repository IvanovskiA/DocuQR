@extends('layouts.app')

@php
  $activityMonth = $stats['activity_month'];
  $activityMonthLabel = $activityMonth->copy()->locale(app()->getLocale())->translatedFormat('F Y');
  $activityColumns = (int) ceil(count($stats['activity_by_day']) / 2);
  $previousMonth = $activityMonth->copy()->subMonth()->format('Y-m');
  $nextMonth = $activityMonth->copy()->addMonth()->format('Y-m');
  $canGoNextMonth = $activityMonth->lt(now()->startOfMonth());
@endphp

@section('title', __('titles.dashboard').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="dashboard" data-breadcrumb="Home > Dashboard"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'dashboard'])

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.dashboard')]]])

<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.overview') }}</div>
        <h1 class="page-title">{{ __('titles.archive_overview') }}</h1>
      </div>
    </div>
  </div>

  <div class="row col-3">
    <div class="card">
      <div class="stat">
        <div class="stat-icon teal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">{{ __('titles.total_documents') }}</div>
          <div class="stat-value-row"><span class="stat-value">{{ $stats['total'] }}</span></div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="stat">
        <div class="stat-icon blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h7v7h-7z"/></svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">{{ __('titles.with_qr') }}</div>
          <div class="stat-value-row"><span class="stat-value">{{ $stats['with_qr'] }}</span></div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="stat">
        <div class="stat-icon yellow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">{{ __('titles.without_qr') }}</div>
          <div class="stat-value-row"><span class="stat-value">{{ $stats['without_qr'] }}</span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row col-3">
    <div class="card">
      <div class="stat">
        <div class="stat-icon green">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12l5 5L21 4"/></svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">{{ __('titles.verifications') }}</div>
          <div class="stat-value-row"><span class="stat-value">{{ $stats['verifications'] }}</span></div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="stat">
        <div class="stat-icon purple">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l8 4v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V7z"/></svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">{{ __('titles.integrity_ok') }}</div>
          <div class="stat-value-row"><span class="stat-value">{{ $stats['integrity_ok'] }}</span></div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="stat">
        <div class="stat-icon red">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l8 4v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V7z"/><path d="M12 8v4M12 16h.01"/></svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">{{ __('titles.integrity_fail') }}</div>
          <div class="stat-value-row"><span class="stat-value">{{ $stats['integrity_fail'] }}</span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="page-header">
    <div class="page-pretitle">{{ __('titles.analytics') }}</div>
  </div>

  <div class="row col-4">
    <div class="card"><div class="stat">
      <div class="stat-icon teal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 16V4"/><path d="M7 9l5-5 5 5"/><path d="M4 20h16"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.uploads_today') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['uploads_today'] }}</span></div>
      </div>
    </div></div>
    <div class="card"><div class="stat">
      <div class="stat-icon blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18"/><path d="M8 3v4M16 3v4"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.uploads_week') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['uploads_week'] }}</span></div>
      </div>
    </div></div>
    <div class="card"><div class="stat">
      <div class="stat-icon purple">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18"/><path d="M8 3v4M16 3v4"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.uploads_month') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['uploads_month'] }}</span></div>
      </div>
    </div></div>
    <div class="card"><div class="stat">
      <div class="stat-icon yellow">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6"/><path d="M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.storage_used') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['storage_label'] }}</span></div>
      </div>
    </div></div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">{{ __('titles.uploads_by_day') }}</div>
          <div class="card-subtitle">{{ __('titles.last_7_days') }}</div>
        </div>
      </div>
      <div class="card-body">
        @include('layouts.archive-bars', ['series' => $stats['uploads_by_day']])
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">{{ __('titles.verification_trend') }}</div>
          <div class="card-subtitle">{{ __('titles.last_7_days') }}</div>
        </div>
      </div>
      <div class="card-body">
        @include('layouts.archive-bars', ['series' => $stats['verifications_by_day'], 'alt' => true])
      </div>
    </div>
  </div>

  <div class="row col-2 donut-pair">
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.by_file_type') }}</div></div>
      <div class="card-body">
        @include('layouts.archive-donut', [
          'center' => $stats['total'],
          'subtitle' => __('titles.documents_count'),
          'segments' => collect($stats['by_type'])->values()->map(function ($type, $index) {
            $colors = ['var(--primary)', 'var(--azure)', 'var(--yellow)', 'var(--purple)'];
            return [
              'name' => __('titles.'.$type['key']),
              'value' => $type['count'],
              'percent' => $type['percent'],
              'color' => $colors[$index],
            ];
          })->all(),
        ])
      </div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.by_uploader') }}</div></div>
      <div class="card-body dash-scroll dash-scroll-sm by-uploader-body" style="display:flex;flex-direction:column;gap:14px">
        @forelse ($stats['by_user'] as $uploader)
          <div>
            <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:4px">
              <span class="cell-strong">{{ $uploader['name'] }}</span>
              <span style="color:var(--text-muted)">{{ $uploader['count'] }}</span>
            </div>
            <div class="progress-thin"><div class="bar" style="width:{{ $uploader['percent'] }}%;background:var(--primary)"></div></div>
          </div>
        @empty
          <div>{{ __('titles.no_uploaders') }}</div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="row col-1">
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">{{ __('titles.recent_uploads') }}</div>
          <div class="card-subtitle">{{ __('titles.latest_documents') }}</div>
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive dash-scroll">
          <table class="table">
            <thead>
              <tr>
                <th>{{ __('titles.document') }}</th>
                <th>{{ __('titles.uploaded_by') }}</th>
                <th>{{ __('titles.uploaded_at') }}</th>
                <th>{{ __('titles.qr') }}</th>
                <th>{{ __('titles.storage_used') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($stats['recent_documents'] as $document)
                <tr>
                  <td class="cell-strong">{{ $document->original_name }}</td>
                  <td>{{ $document->user?->name ?? __('titles.unknown_user') }}</td>
                  <td>{{ optional($document->created_at)->format('d.m.Y H:i') }}</td>
                  <td>
                    <span class="status {{ $document->hasQr() ? 'status-green' : 'status-yellow' }}">
                      {{ $document->hasQr() ? __('titles.qr_ready') : __('titles.qr_missing') }}
                    </span>
                  </td>
                  <td>{{ app(\App\Services\ArchiveStats::class)->formatBytes((int) $document->size_bytes) }}</td>
                </tr>
              @empty
                <tr><td colspan="5">{{ __('titles.archive_empty') }}</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="page-header">
    <div class="page-pretitle">{{ __('titles.sales') }}</div>
  </div>

  <div class="row col-3">
    <div class="card"><div class="stat">
      <div class="stat-icon blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 7V5a1 1 0 011-1h2M16 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M8 20H6a1 1 0 01-1-1v-2"/><path d="M8 12h8"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.verify_opens') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['verifications'] }}</span></div>
      </div>
    </div></div>
    <div class="card"><div class="stat">
      <div class="stat-icon green">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12l5 5L21 4"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.found') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['found'] }}</span></div>
      </div>
    </div></div>
    <div class="card"><div class="stat">
      <div class="stat-icon red">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.not_found') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['not_found'] }}</span></div>
      </div>
    </div></div>
  </div>

  <div class="row col-2 qr-coverage-row">
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.qr_coverage') }}</div></div>
      <div class="card-body">
        @include('layouts.archive-donut', [
          'center' => $stats['verifications'],
          'subtitle' => __('titles.scans_count'),
          'segments' => [
            ['name' => __('titles.found'), 'value' => $stats['found'], 'percent' => $stats['found_percent'], 'color' => 'var(--azure)'],
            ['name' => __('titles.not_found'), 'value' => $stats['not_found'], 'percent' => $stats['not_found_percent'], 'color' => 'var(--red)'],
          ],
        ])
      </div>
    </div>
    <div class="qr-docs-pair">
      <div class="card">
        <div class="card-header"><div class="card-title">{{ __('titles.qr_share') }}</div></div>
        <div class="card-body">
          <div style="font-size:32px;font-weight:600;letter-spacing:-1px">{{ $stats['qr_percent'] }}%</div>
          <div style="font-size:12px;color:var(--text-muted);margin:6px 0 12px">{{ $stats['with_qr'] }} / {{ $stats['total'] }} {{ __('titles.documents_count') }}</div>
          <div class="progress-thin" style="height:8px"><div class="bar" style="width:{{ $stats['qr_percent'] }}%;background:var(--primary)"></div></div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">{{ __('titles.qr_share_without') }}</div></div>
        <div class="card-body">
          <div style="font-size:32px;font-weight:600;letter-spacing:-1px">{{ $stats['without_qr_percent'] }}%</div>
          <div style="font-size:12px;color:var(--text-muted);margin:6px 0 12px">{{ $stats['without_qr'] }} / {{ $stats['total'] }} {{ __('titles.documents_count') }}</div>
          <div class="progress-thin" style="height:8px"><div class="bar" style="width:{{ $stats['without_qr_percent'] }}%;background:var(--yellow)"></div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.top_verified') }}</div></div>
      <div class="card-body p-0">
        <div class="table-responsive dash-scroll">
          <table class="table">
            <thead>
              <tr>
                <th>{{ __('titles.document') }}</th>
                <th>{{ __('titles.opens') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($stats['top_verified'] as $document)
                <tr>
                  <td class="cell-strong">{{ $document->original_name }}</td>
                  <td>{{ $document->verification_events_count }}</td>
                </tr>
              @empty
                <tr><td colspan="2">{{ __('titles.archive_empty') }}</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.recent_verifications') }}</div></div>
      <div class="card-body p-0">
        <div class="table-responsive dash-scroll">
          <table class="table">
            <thead>
              <tr>
                <th>{{ __('titles.document') }}</th>
                <th>{{ __('titles.outcome') }}</th>
                <th>{{ __('titles.checked_at') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($stats['recent_events'] as $event)
                <tr>
                  <td class="cell-strong">{{ $event->document?->original_name ?? '—' }}</td>
                  <td>
                    <span class="status {{ $event->outcome === 'found' ? 'status-green' : 'status-red' }}">
                      {{ $event->outcome === 'found' ? __('titles.found') : __('titles.not_found') }}
                    </span>
                  </td>
                  <td>{{ optional($event->created_at)->format('d.m.Y H:i') }}</td>
                </tr>
              @empty
                <tr><td colspan="3">{{ __('titles.archive_empty') }}</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="page-header">
    <div class="page-pretitle">{{ __('titles.system_health') }}</div>
  </div>

  <div class="row col-3">
    <div class="card"><div class="stat">
      <div class="stat-icon purple">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l8 4v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V7z"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.integrity_ok') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['integrity_ok'] }}</span></div>
      </div>
    </div></div>
    <div class="card"><div class="stat">
      <div class="stat-icon red">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l8 4v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V7z"/><path d="M12 8v4M12 16h.01"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.integrity_fail') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['integrity_fail'] }}</span></div>
      </div>
    </div></div>
    <div class="card"><div class="stat">
      <div class="stat-icon yellow">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
      </div>
      <div class="stat-content">
        <div class="stat-label">{{ __('titles.integrity_unchecked') }}</div>
        <div class="stat-value-row"><span class="stat-value">{{ $stats['integrity_unchecked'] }}</span></div>
      </div>
    </div></div>
  </div>

  <div class="row col-2">
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.integrity_rate') }}</div></div>
      <div class="card-body">
        @include('layouts.archive-donut', [
          'center' => $stats['total'],
          'subtitle' => __('titles.documents_count'),
          'segments' => [
            ['name' => __('titles.integrity_ok'), 'value' => $stats['integrity_ok'], 'percent' => $stats['integrity_ok_percent'], 'color' => 'var(--green)'],
            ['name' => __('titles.integrity_fail'), 'value' => $stats['integrity_fail'], 'percent' => $stats['integrity_fail_percent'], 'color' => 'var(--red)'],
            ['name' => __('titles.integrity_unchecked'), 'value' => $stats['integrity_unchecked'], 'percent' => $stats['integrity_unchecked_percent'], 'color' => 'var(--yellow)'],
          ],
        ])
      </div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.recent_integrity_checks') }}</div></div>
      <div class="card-body p-0">
        <div class="table-responsive dash-scroll">
          <table class="table">
            <thead>
              <tr>
                <th>{{ __('titles.document') }}</th>
                <th>{{ __('titles.integrity_match') }}</th>
                <th>{{ __('titles.checked_at') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($stats['recent_checks'] as $document)
                <tr>
                  <td class="cell-strong">{{ $document->original_name }}</td>
                  <td>
                    <span class="status {{ $document->integrity_ok ? 'status-green' : 'status-red' }}">
                      {{ $document->integrity_ok ? __('titles.yes') : __('titles.no') }}
                    </span>
                  </td>
                  <td>{{ optional($document->integrity_checked_at)->format('d.m.Y H:i') }}</td>
                </tr>
              @empty
                <tr><td colspan="3">{{ __('titles.archive_empty') }}</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="page-header">
    <div class="page-pretitle">{{ __('titles.charts') }}</div>
  </div>

  <div class="row col-2 heat-pair">
    <div class="card">
      <div class="card-header"><div class="card-title">{{ __('titles.storage_by_type') }}</div></div>
      <div class="card-body">
        @include('layouts.archive-donut', [
          'center' => $stats['storage_label'],
          'subtitle' => __('titles.storage_used'),
          'segments' => collect($stats['by_type'])->values()->map(function ($type, $index) {
            $colors = ['var(--primary)', 'var(--azure)', 'var(--yellow)', 'var(--purple)'];
            return [
              'name' => __('titles.'.$type['key']),
              'value' => $type['bytes'],
              'display' => $type['bytes_label'],
              'percent' => $type['size_percent'],
              'color' => $colors[$index],
            ];
          })->all(),
        ])
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">{{ __('titles.activity_heatmap') }} - {{ $activityMonthLabel }}</div>
          <div class="card-subtitle">{{ __('titles.activity_heatmap_desc') }}</div>
        </div>
      </div>
      <div class="card-body">
        <div class="docuqr-heat" style="grid-template-columns: repeat({{ $activityColumns }}, 1fr)" data-uploaded-label="{{ __('titles.activity_uploaded') }}" data-scanned-label="{{ __('titles.activity_scanned') }}">
          @foreach ($stats['activity_by_day'] as $day)
            <span
              class="{{ $day['level'] ? 'l'.$day['level'] : '' }}"
              data-date="{{ $day['date'] }}"
              data-uploads="{{ $day['uploads'] }}"
              data-scans="{{ $day['scans'] }}"
            ></span>
          @endforeach
        </div>
        <div class="docuqr-heat-tip" hidden></div>
        <div class="docuqr-heat-nav">
          <a href="{{ route('gentelella.index', ['month' => $previousMonth]) }}">{{ __('titles.previous_month') }}</a>
          @if ($canGoNextMonth)
            <a href="{{ route('gentelella.index', ['month' => $nextMonth]) }}">{{ __('titles.next_month') }}</a>
          @else
            <span>{{ __('titles.next_month') }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>

</div>

    @include('layouts.footer')

</main>
@endsection

@push('scripts')
    @include('layouts.archive-scripts')
    <script type="module" src="{{ asset('js/dashboard-donuts.js') }}"></script>
    <script>
      (() => {
        const heat = document.querySelector('.docuqr-heat');
        const tip = document.querySelector('.docuqr-heat-tip');
        if (!heat || !tip) {
          return;
        }

        const uploadedLabel = heat.dataset.uploadedLabel;
        const scannedLabel = heat.dataset.scannedLabel;

        const showTip = (cell) => {
          tip.innerHTML = '<div class="tip-date">' + cell.dataset.date + '</div>'
            + '<div>' + uploadedLabel + ' ' + cell.dataset.uploads + '</div>'
            + '<div>' + scannedLabel + ' ' + cell.dataset.scans + '</div>';
          tip.hidden = false;
          const rect = cell.getBoundingClientRect();
          tip.style.left = (rect.left + rect.width / 2) + 'px';
          tip.style.top = (rect.bottom + 8) + 'px';
          tip.style.transform = 'translate(-50%, 0)';
        };

        heat.addEventListener('mouseover', (event) => {
          const cell = event.target.closest('span');
          if (cell && heat.contains(cell) && cell.dataset.date) {
            showTip(cell);
          }
        });

        heat.addEventListener('mouseleave', () => {
          tip.hidden = true;
        });
      })();
    </script>
@endpush
