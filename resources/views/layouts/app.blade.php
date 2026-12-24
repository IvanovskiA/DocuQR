<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-sw="off">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gentelella')</title>
    <link rel="icon" href="{{ asset('assets/gentelella/images/favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="manifest" href="{{ asset('assets/gentelella/site.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/gentelella/images/apple-touch-icon.svg') }}">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                var d = window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = t || (d ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
                var dir = localStorage.getItem('dir');
                if (dir === 'rtl' || dir === 'ltr') {
                    document.documentElement.setAttribute('dir', dir);
                }
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('assets/gentelella/assets/main-v4-C6Zk4dhQ.css') }}">
    <style>
        .page-search { width: 240px; position: relative; }
        .page-search input {
            background: var(--body-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            width: 100%;
            height: 32px;
            font: inherit;
            color: var(--text);
            outline: none;
            padding: 0 10px 0 32px;
            font-size: 13px;
        }
        .page-search input::placeholder { color: var(--text-disabled); }
        .page-search input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-lt); }
        .page-search .s-icon {
            inset-inline-start: 9px;
            width: 14px;
            height: 14px;
            color: var(--text-muted);
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }
        .footer {
            justify-content: center;
            text-align: center;
            position: fixed;
            inset-inline-start: var(--sidebar-w);
            inset-inline-end: 0;
            bottom: 0;
            z-index: 80;
            background: var(--body-bg);
            border-top: 1px solid var(--border-color);
        }
        .page-wrapper { padding-bottom: 80px; }
        .fm-layout,
        .chat-layout,
        .inbox-layout {
            height: calc(100vh - 220px);
            min-height: 0;
            max-height: none;
        }
        .fm-item { cursor: pointer; }
        .fm-item-menu svg { display: block; width: 14px; height: 14px; }
        .fm-grid.view-list .fm-item {
            grid-template-columns: 36px minmax(0, 1fr) auto auto;
        }
        .fm-grid.view-list .fm-item-menu {
            position: static;
            opacity: 1;
            justify-self: end;
        }
        .fm-grid.view-grid .fm-item-menu {
            inset-inline-end: 8px;
            inset-inline-start: auto;
            top: 8px;
            bottom: auto;
        }
        .docuqr-qr-modal { text-align: center; }
        .docuqr-qr-modal svg { display: block; margin: 0 auto 12px; background: #fff; border-radius: 6px; }
        .docuqr-qr-modal input {
            width: 100%;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            background: var(--bg-surface);
            color: var(--text);
            font: inherit;
            font-size: 12px;
        }
        @media (max-width: 768px) {
            .footer { inset-inline-start: 0; }
            .page-wrapper { padding-bottom: 72px; }
            .fm-layout,
            .chat-layout,
            .inbox-layout { height: calc(100vh - 200px); }
        }
        .lang-switch { position: relative; }
        .lang-toggle { display: inline-flex; align-items: center; justify-content: center; }
        .lang-flag { display: block; border-radius: 2px; box-shadow: 0 0 0 1px var(--border-color); }
        .lang-menu {
            position: absolute;
            top: calc(100% + 6px);
            inset-inline-end: 0;
            min-width: 168px;
            padding: 6px;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            z-index: 90;
        }
        .lang-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 8px;
            border-radius: var(--radius-sm);
            color: var(--text);
            text-decoration: none;
            font-size: 13px;
        }
        .lang-option:hover,
        .lang-option.active { background: var(--bg-surface-secondary); }
        .auth-lang {
            position: absolute;
            top: 16px;
            inset-inline-end: 16px;
            z-index: 20;
        }
        .docuqr-bars {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 180px;
            padding: 8px 4px 0;
        }
        .docuqr-bars .col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            height: 100%;
        }
        .docuqr-bars .bar {
            width: 100%;
            min-height: 2px;
            background: var(--primary);
            border-radius: 4px 4px 0 0;
        }
        .docuqr-bars .bar.alt { background: var(--azure); }
        .docuqr-bars .lbl,
        .docuqr-bars .val {
            font-size: 11px;
            color: var(--text-muted);
        }
        .heat-pair { align-items: stretch; }
        .heat-pair > .card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .heat-pair > .card > .card-body { flex: 1; }
        .docuqr-heat {
            display: grid;
            grid-template-columns: repeat(16, 1fr);
            gap: 3px;
        }
        .docuqr-heat span {
            aspect-ratio: 1;
            border-radius: 2px;
            background: var(--border-color-light);
            cursor: default;
        }
        .docuqr-heat span.l1 { background: rgba(26,187,156,0.25); }
        .docuqr-heat span.l2 { background: rgba(26,187,156,0.5); }
        .docuqr-heat span.l3 { background: rgba(26,187,156,0.75); }
        .docuqr-heat span.l4 { background: var(--primary); }
        .docuqr-heat-tip {
            position: fixed;
            z-index: 40;
            transform: translate(-50%, 0);
            background: var(--bg-surface);
            color: var(--text);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 8px 10px;
            font-size: 12px;
            line-height: 1.45;
            pointer-events: none;
            box-shadow: var(--shadow);
            white-space: nowrap;
        }
        .docuqr-heat-tip[hidden] { display: none !important; }
        .docuqr-heat-nav {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12px;
        }
        .docuqr-heat-nav a {
            color: var(--primary);
            text-decoration: none;
        }
        .docuqr-heat-nav a:hover {
            color: var(--primary-dk);
        }
        .docuqr-heat-nav span {
            color: var(--text-muted);
        }
        .docuqr-heat-tip .tip-date {
            color: var(--text-muted);
            margin-bottom: 2px;
        }
        .qr-coverage-row { align-items: stretch; }
        .qr-docs-pair {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: var(--space-4);
        }
        .qr-docs-pair .card { height: 100%; }
        .donut-legend { flex: 0 1 auto; min-width: 168px; }
        @media (max-width: 1100px) {
            .qr-coverage-row { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 640px) {
            .qr-docs-pair { grid-template-columns: minmax(0, 1fr); }
        }
        .dash-scroll {
            max-height: 280px;
            overflow: auto;
        }
        .dash-scroll-sm { max-height: 236px; }
        .dash-scroll table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
        }
        .donut-block { flex-wrap: wrap; }
        .docuqr-donut { width: 100%; height: 100%; }
        .donut-pair { align-items: stretch; }
        .donut-pair > .card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .donut-pair > .card > .card-body { flex: 1; }
        .donut-legend-item { align-items: flex-start; }
        .donut-legend-name { min-width: 0; }
        .donut-legend-item .dot { margin-top: 4px; }
        .donut-legend-item .pct { white-space: nowrap; flex-shrink: 0; }
        .modal-backdrop[hidden] { display: none !important; }
        .modal-form-row input[type=email],
        .modal-form-row input[type=password] {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            width: 100%;
            height: 34px;
            font: inherit;
            color: var(--text);
            outline: none;
            padding: 0 10px;
            font-size: 13px;
        }
        .modal-form-row input[type=email]:focus,
        .modal-form-row input[type=password]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-lt);
        }
        .modal-form-error {
            color: var(--red);
            font-size: 12px;
            margin-top: 4px;
        }
        .users-flash {
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: var(--radius);
            background: var(--primary-lt);
            color: var(--text);
        }
        .users-edit-btn {
            appearance: none;
            width: 28px;
            height: 28px;
            color: #fff;
            background: var(--primary);
            border: 1px solid var(--primary-dk);
            border-radius: var(--radius-sm);
        }
        .users-edit-btn:hover {
            color: #fff;
            background: var(--primary-dk);
        }
        .users-edit-btn svg {
            width: 16px;
            height: 16px;
        }
        .users-row-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .users-delete-btn {
            appearance: none;
            width: 28px;
            height: 28px;
            color: #fff;
            background: var(--red);
            border: 1px solid var(--red);
            border-radius: var(--radius-sm);
        }
        .users-delete-btn:hover {
            color: #fff;
            background: #a82b2b;
            border-color: #a82b2b;
        }
        .users-delete-btn svg {
            width: 16px;
            height: 16px;
        }
        .modal-form-help {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 4px;
        }
        .profile-form-error {
            color: var(--red);
            font-size: 12px;
            margin-top: 4px;
        }
        .profile-form-error[hidden] {
            display: none !important;
        }
        .tb-user-name {
            max-width: 160px;
            margin-inline-start: 8px;
            overflow: hidden;
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
    <script type="application/json" id="gentelella-shell-config">
        {!! json_encode([
            'links' => ['logout' => route('logout')],
            'i18n' => [
                'profile' => __('titles.profile'),
                'signOut' => __('titles.sign_out'),
                'signOutTitle' => __('titles.sign_out_title'),
                'signOutBody' => __('titles.sign_out_body'),
                'signedOut' => __('titles.signed_out'),
                'cancel' => __('titles.cancel'),
                'openProfile' => __('titles.open_profile'),
                'toggleTheme' => __('titles.toggle_theme_action'),
                'dashboard' => __('titles.dashboard'),
                'operations' => __('titles.operations'),
                'analytics' => __('titles.analytics'),
                'sales' => __('titles.sales'),
                'systemHealth' => __('titles.system_health'),
                'charts' => __('titles.charts'),
                'chartCards' => __('titles.chart_cards'),
                'echartsGallery' => __('titles.echarts_gallery'),
                'svgCharts' => __('titles.svg_charts'),
                'files' => __('titles.files'),
                'userManagement' => __('titles.user_management'),
                'documentArchive' => __('titles.document_archive'),
                'projects' => __('titles.projects'),
                'design' => __('titles.design'),
                'engineering' => __('titles.engineering'),
                'marketing' => __('titles.marketing'),
                'trash' => __('titles.trash'),
                'moreOptions' => __('titles.more_options'),
                'open' => __('titles.open'),
                'download' => __('titles.download'),
                'share' => __('titles.share'),
                'generateQr' => __('titles.generate_qr'),
                'copyLink' => __('titles.copy_link'),
                'downloadQr' => __('titles.download_qr'),
                'linkCopied' => __('titles.link_copied'),
                'qrRequired' => __('titles.qr_required'),
                'rename' => __('titles.rename'),
                'delete' => __('titles.delete'),
                'owner' => __('titles.owner'),
                'admin' => __('titles.admin'),
                'editor' => __('titles.editor'),
                'viewer' => __('titles.viewer'),
                'active' => __('titles.active'),
                'pending' => __('titles.pending'),
                'suspended' => __('titles.suspended'),
                'selectRow' => __('titles.select_row'),
                'more' => __('titles.more'),
                'viewProfile' => __('titles.view_profile'),
                'resetPassword' => __('titles.reset_password'),
                'suspend' => __('titles.suspend'),
                'reactivate' => __('titles.reactivate'),
                'removeFromWorkspace' => __('titles.remove_from_workspace'),
            ],
        ], JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('styles')
</head>
<body @yield('body_attrs')>
    @yield('content')
    @stack('scripts')
    <script>
        document.querySelectorAll('.lang-switch').forEach(function (wrap) {
            var toggle = wrap.querySelector('.lang-toggle');
            var menu = wrap.querySelector('.lang-menu');
            if (!toggle || !menu) return;
            toggle.addEventListener('click', function (event) {
                event.stopPropagation();
                var open = menu.hidden;
                document.querySelectorAll('.lang-menu').forEach(function (other) { other.hidden = true; });
                document.querySelectorAll('.lang-toggle').forEach(function (btn) { btn.setAttribute('aria-expanded', 'false'); });
                menu.hidden = !open;
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
        document.addEventListener('click', function () {
            document.querySelectorAll('.lang-menu').forEach(function (menu) { menu.hidden = true; });
            document.querySelectorAll('.lang-toggle').forEach(function (btn) { btn.setAttribute('aria-expanded', 'false'); });
        });
    </script>
</body>
</html>
