<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UTS PPWL</title>

    <!-- Sneat CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    {{-- SweetAlert (bisa dipakai semua halaman) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">

        @include('components.layout.sidebar')

        <div class="layout-page">

            @include('components.layout.navbar')

            <div class="content-wrapper">
                <div class="container-xxl py-3">
                    @yield('content')
                </div>

                @include('components.layout.footer')
            </div>

        </div>

    </div>

    <!-- Sneat JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- Script tambahan dari @push('scripts') di tiap halaman --}}
    @stack('scripts')

</body>
</html>
