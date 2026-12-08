<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') &mdash; @endif{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="ns-body">
    <main class="ns-login-wrap">
        <div class="ns-login-card">
            <div class="mb-4 text-center">
                <div class="ns-brand fs-3">NotaSteam</div>
                <p class="ns-muted mb-0">Pencatatan transaksi pencucian motor</p>
            </div>

            @include('partials.flash')
            @yield('content')

            <p class="ns-muted small mt-4 mb-0 text-center">&copy; {{ date('Y') }} NotaSteam</p>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
