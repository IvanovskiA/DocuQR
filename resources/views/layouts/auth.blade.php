<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-sw="off">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        .auth-error {
            margin: 0 0 16px;
            padding: 10px 12px;
            border: 1px solid var(--red);
            border-radius: var(--radius);
            background: var(--red-lt);
            color: var(--red);
            font-size: 13px;
        }
        .lang-switch { position: relative; }
        .lang-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            background: var(--bg-surface);
            cursor: pointer;
        }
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
        .auth-page { position: relative; }
        .auth-lang {
            position: absolute;
            top: 16px;
            inset-inline-end: 16px;
            z-index: 20;
        }
    </style>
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
