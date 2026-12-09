<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <link rel="icon" sizes="16x16" href="{{ asset('/images/logo-sm.png') }}">
        <title>MPS i-Lesen | Admin</title>
        <meta name="theme-color" content="#ffffff">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Vendors styles-->
        <link rel="stylesheet" href="{{ asset('coreui/vendors/simplebar/css/simplebar.css') }}">
        <!-- Main styles for this application-->
        <link href="{{ asset('coreui/css/style.css') }}" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
        <script src="{{ asset('coreui/js/config.js') }}"></script>
        <script src="{{ asset('coreui/js/color-modes.js') }}"></script>
        <link href="{{ asset('coreui/vendors/@coreui/chartjs/css/coreui-chartjs.css') }}" rel="stylesheet">
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <!-- Datatable -->
        <link href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <link href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" defer></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js" defer></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" defer></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js" defer></script>
        <style>
            body {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }
            #page-loader{
                position: fixed;
                width: 100%;
                height: 100vh;
                background: #ffffff url('{{ asset("images/loading.gif") }}') no-repeat center;
                z-index: 999999;
            }
            .dataTables_filter {
                margin-bottom: 0.5rem;
            }
            .table-dark {
                --cui-table-bg: #0284C7 !important;
            }
            .table {
                --cui-table-striped-bg: #edf7fa;
            }
            .bg-cyan {
                background-color: #83eae8;
            }
            .bg-merah {
                background-color: #e34d7c;
            }
            .dataTables_wrapper .dataTables_filter input {
                color: black;
            }
            .dataTables_wrapper .dataTables_length select {
                color: black;
            }
            .form-select {
                --cui-form-select-bg-img: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23323a49' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
            }
            button.dt-button {
                display: none;
            }
            .card {
                border-radius: 15px;
            }
            .btn-gradient-merah {
                color: white;
                background: -webkit-linear-gradient(to right, rgb(228, 77, 124, 0.8), rgb(228, 77, 124, 0.9), rgb(228, 77, 124, 1));
                background: linear-gradient(to right, rgb(228, 77, 124, 0.8), rgb(228, 77, 124, 0.9), rgb(228, 77, 124, 1));
            }
            .btn-gradient-merah:hover {
                color: white;
                background: -webkit-linear-gradient(to right, rgb(228, 77, 124, 0.6), rgb(228, 77, 124, 0.7), rgb(228, 77, 124, 0.8));
                background: linear-gradient(to right, rgb(228, 77, 124, 0.6), rgb(228, 77, 124, 0.7), rgb(228, 77, 124, 0.8));
            }
        </style>
        @stack('styles')
    </head>
    <body data-coreui-theme="light" style="background: white">
        <div id="page-loader"></div>
        @include('layouts.sidebar')
        <div class="wrapper d-flex flex-column min-vh-100" style="background-color: #f2f5ff">
            @include('layouts.header')
            <div class="body flex-grow-1">
                <div class="container-lg">
                    @yield('content')
                </div>
            </div>
        </div>

        <!-- CoreUI and necessary plugins-->
        <script src="{{ asset('coreui/vendors/@coreui/coreui-pro/js/coreui.bundle.min.js') }}"></script>
        <script src="{{ asset('coreui/vendors/simplebar/js/simplebar.min.js') }}"></script>
        <script src="{{ asset('coreui/vendors/i18next/js/i18next.min.js') }}"></script>
        <script src="{{ asset('coreui/vendors/i18next-http-backend/js/i18nextHttpBackend.js') }}"></script>
        <script src="{{ asset('coreui/vendors/i18next-browser-languagedetector/js/i18nextBrowserLanguageDetector.js') }}"></script>
        <script src="{{ asset('coreui/js/i18next.js') }}"></script>
        <!-- Plugins and scripts required by this view-->
        <script src="{{ asset('coreui/vendors/chart.js/js/chart.umd.js') }}"></script>
        <script src="{{ asset('coreui/vendors/@coreui/chartjs/js/coreui-chartjs.js') }}"></script>
        <script src="{{ asset('coreui/vendors/@coreui/utils/js/index.js') }}"></script>
        <script src="{{ asset('coreui/js/main.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Daterange Picker -->
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />


        <script>
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
            $(document).ready(function () {
                $('#page-loader').css('display', 'none');
            });
            @if(Session::has('icon'))
            Swal.fire({
                position: "top-end",
                icon: "{{ Session::get('icon') }}",
                text: "{{ Session::get('message') }}",
                showConfirmButton: false,
                timer: 1500
            });
            @endif
            let timeout;
            function startTimer() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    window.location.href = "{{ url('logout') }}";
                }, 10 * 60 * 1000);
            }

            $(document).on("mousemove keypress scroll click", startTimer);
            startTimer();
        </script>
        @php
            Session::forget('icon');
            Session::forget('message');
        @endphp
        @stack('scripts')
    </body>
</html>
