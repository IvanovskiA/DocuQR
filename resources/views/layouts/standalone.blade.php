<!DOCTYPE html>
<html lang="en" data-sw="off">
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
        .landing-footer {
            justify-content: center;
            text-align: center;
        }
        .landing-body .landing-footer {
            position: fixed;
            inset-inline: 0;
            bottom: 0;
            z-index: 80;
            background: var(--bg-surface);
            border-top: 1px solid var(--border-color);
            padding: 16px 24px;
        }
        .landing-body { padding-bottom: 64px; }
    </style>
    @stack('styles')
</head>
<body @yield('body_attrs')>
    @yield('content')
    @stack('scripts')
</body>
</html>
