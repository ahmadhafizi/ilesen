<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <link rel="icon" sizes="16x16" href="{{ asset('/images/logo-sm.png') }}">
        <title>Mohon Permit — MPS iLesen</title>
        <meta name="theme-color" content="#ffffff">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Main styles for this application-->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script> -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
        <link href="{{ asset('css/leaflet.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/permit.css') }}">
        <link rel="stylesheet" href="{{ asset('css/pemohon.css') }}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}"/>
        <style>
            .pemohon-app {
                background-image: url('{{ asset("images/background-lg.png") }}');
            }
            .select2-container--default .select2-selection--single {
                padding: 7px 7px !important;
                border: 1.5px solid var(--mps-gray-border) !important;
                border-radius: var(--mps-radius-sm) !important;
                font-size: 0.92rem !important;
                color: #1a1a2e !important;
                background: white !important;
                transition: var(--transition) !important;
                font-family: inherit !important;
            }
            .select2-container .select2-selection--single {
                height: inherit !important;
            }
            @media only screen and (max-width: 768px) {
                .pemohon-app {
                    background-image: url('{{ asset("images/background-sm.png") }}');
                }
            }
        </style>
        @stack('styles')
    </head>
    <body>
        <div class="pemohon-app" id="app">
            <div class="pemohon-header">
                <div class="logo-wrap">
                    <img src="{{ asset('images/logo-mps-white-outline.png') }}" alt="MPS" onerror="this.style.display='none'">
                    <div class="hdr-text">
                        <div class="sys">iLesen MPS</div>
                        <div class="org">Majlis Perbandaran Selayang</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <a href="{{ url('/') }}" style="color:#5A4BEA;font-size:0.88rem;text-decoration:none;display:flex;align-items:center;gap:5px;background:rgba(90,75,234,0.10);border:1.5px solid rgba(90,75,234,0.28);border-radius:50px;padding:5px 12px;font-weight:600;" title="Laman Utama">
                        <i class="fas fa-home"></i> <span style="font-size:0.76rem;">Utama</span>
                    </a>
                </div>
            </div>
            @yield('content')
        </div>
        <div class="loading-overlay" id="loadingOverlay">
            <div class="spinner spinner-blue" style="width:48px;height:48px;border-width:4px"></div>
            <div class="loading-text" id="loadingMsg">Sila tunggu...</div>
        </div>

        <!-- Scripts -->
        <script src="{{ asset('coreui/vendors/@coreui/coreui-pro/js/coreui.bundle.min.js') }}"></script>
        <script src="{{ asset('js/leaflet.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="{{ asset('js/permit-engine.js') . '?v=7' }}"></script>
        <script src="{{ asset('js/select2.min.js') }}"></script>
        <script>
            window.TOAST = {
                success: (message, title = '') => toastr.success(message, title),
                error: (message, title = '') => toastr.error(message, title),
                warning: (message, title = '') => toastr.warning(message, title),
                info: (message, title = '') => toastr.info(message, title)
            };
            window.LOADING = {
                show(message = 'Sila tunggu...') {
                    const overlay = document.getElementById('loadingOverlay');
                    const text = document.getElementById('loadingMsg');
                    if (text) {
                        text.textContent = message;
                    }
                    if (overlay) {
                        overlay.style.display = 'flex';
                    }
                },
                hide() {
                    const overlay = document.getElementById('loadingOverlay');
                    if (overlay) {
                        overlay.style.display = 'none';
                    }
                }
            };
            let state = {
                step: 0,
                selectedPermit: null,
                pemohon: {},
                permit: {},
                lokasi: {},
                syarikat: {},
                dokumenSimpan: [],
                dokumenUpload: {},
                caj: {},
                pernah: null,
                ssmPernah: null,
                agreeAkujanji: false,
                agreeDocSimpan: false,
                agreeHantar: false,
                triggerAnswers: {},
                mapObj: null,
                mapMarker: null,
            };
        </script>
        @stack('scripts')
    </body>
</html>
