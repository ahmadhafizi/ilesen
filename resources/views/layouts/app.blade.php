<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <link rel="icon" sizes="16x16" href="{{ asset('/images/logo-sm.png') }}">
        <title>MPS iLesen</title>
        <meta name="theme-color" content="#ffffff">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Vendors styles-->
        <link rel="stylesheet" href="{{ asset('coreui/vendors/simplebar/css/simplebar.css') }}">
        <!-- Main styles for this application-->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="{{ asset('coreui/css/style.css') }}" rel="stylesheet">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
        <script src="{{ asset('coreui/js/config.js') }}"></script>
        <link href="{{ asset('coreui/vendors/@coreui/chartjs/css/coreui-chartjs.css') }}" rel="stylesheet">
        <!-- Datatable -->
        <link href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <link href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" defer></script>
        <style>
            html, body {
                min-height: 100%;
            }
            body {
                font-family: 'Inter', sans-serif;
                background: #D9EBFA url('{{ asset("images/background-lg.png") }}') no-repeat center top fixed;
                background-size: cover;
            }
            #page-loader{
                position: fixed;
                width: 100%;
                height: 100vh;
                background: #ffffff url('{{ asset("images/loading.gif") }}') no-repeat center;
                z-index: 999999;
            }
            .navbar {
                background: white;
                height: 8vh;
            }
            .table-dark {
                --cui-table-bg: #e34d7c !important;
            }
            .table {
                --cui-table-striped-bg: #edf7fa;
            }
            .dataTables_filter {
                margin-bottom: 0.5rem;
            }
            .dataTables_wrapper .dataTables_filter input {
                color: black;
            }
            .dataTables_wrapper .dataTables_length select {
                color: black;
            }
            @media only screen and (max-width: 768px) {
                body {
                    background: #D9EBFA url('{{ asset("images/background-sm.png") }}') no-repeat center top fixed;
                    background-size: cover;
                }
            }
            .ocr-upload-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                padding: 1.5rem;
                border: 2px dashed #C5BFF7;
                border-radius: 14px;
                background: #F7F5FF;
                cursor: pointer;
                transition: all 0.2s;
                width: 100%;
                text-decoration: none;
            }
            .ocr-upload-btn:hover {
                border-color: #5A4BEA;
                background: rgba(90,75,234,0.06);
            }
            .ocr-upload-btn i {
                font-size: 2.5rem;
                color: #5A4BEA;
            }
            .ocr-upload-btn .upload-label {
                font-size: 0.95rem;
                font-weight: 600;
                color: #2E2E3A;
            }
            .ocr-upload-btn .upload-sub {
                font-size: 0.78rem;
                color: #6B6B80;
            }
        </style>
        @stack('styles')
    </head>
    <body data-coreui-theme="light">
        @yield('content')

        <!-- CoreUI and necessary plugins-->
        <script src="{{ asset('coreui/vendors/@coreui/coreui-pro/js/coreui.bundle.min.js') }}"></script>
        <script src="{{ asset('coreui/vendors/simplebar/js/simplebar.min.js') }}"></script>
        <!-- Plugins and scripts required by this view-->
        <script src="{{ asset('coreui/vendors/chart.js/js/chart.umd.js') }}"></script>
        <script src="{{ asset('coreui/vendors/@coreui/chartjs/js/coreui-chartjs.js') }}"></script>
        <script src="{{ asset('coreui/vendors/@coreui/utils/js/index.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

        <script>
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
            $(document).ready(function () {
                $('#page-loader').css('display', 'none');

                $(document).on('submit', 'form', function (e) {
                    var $form = $(this);
                    if (e.isDefaultPrevented() || !$form.find('#btn-submit, .btn-submit').length) {
                        return;
                    }
                    if ($form.data('submitted')) {
                        e.preventDefault();
                        return;
                    }
                    $form.data('submitted', true);
                    setTimeout(function () {
                        $form.find('button[type="submit"]').prop('disabled', true);
                    });
                    Swal.fire({
                        text: $form.data('loading-text') || "Sedang diproses. Sila tunggu sebentar",
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        imageUrl: "{{ asset('images/robot-loading.gif') }}",
                        imageWidth: 130,
                        imageHeight: 130
                    });
                });
                $(window).on('pageshow', function (e) {
                    if (e.originalEvent.persisted) {
                        $('form').data('submitted', false).find('button[type="submit"]').prop('disabled', false);
                        Swal.close();
                    }
                });
            });
            @if(Session::has('icon'))
                Swal.fire({
                    icon: "{{ Session::get('icon') }}",
                    text: "{{ Session::get('message') }}",
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif
            window.TOAST = {
                success: (message, title = '') => toastr.success(message, title),
                error: (message, title = '') => toastr.error(message, title),
                warning: (message, title = '') => toastr.warning(message, title),
                info: (message, title = '') => toastr.info(message, title)
            };
        </script>
        @php
            Session::forget('icon');
            Session::forget('message');
        @endphp
        @stack('scripts')
    </body>
</html>
