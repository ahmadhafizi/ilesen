<style>
    .sidebar-toggler {
        --cui-sidebar-toggler-color: black;
    }
    .header-toggler {
        color: black;
    }
</style>
<div class="sidebar sidebar-fixed sidebar-light" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand text-center">
            <img class="sidebar-brand-full" src="{{ asset('images/logo-mps-white-outline.png') }}" width="auto" height="32">
            <img class="sidebar-brand-narrow" src="{{ asset('images/logo-mps-white-outline.png') }}" width="auto" height="32">
        </div>
        <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
        <button class="btn-close d-lg-none" type="button" data-coreui-theme="light" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector(&quot;#sidebar&quot;)).toggle()"></button>
    </div>
    <ul class="sidebar-nav border-end" data-coreui="navigation" data-simplebar="">
        @if(Auth::user()->hasRole('admin'))
        <li class="nav-title">Dashboard</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/home') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Lesen Perniagaan Baru</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/compliance') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Audit Pematuhan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/amendment') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pindaan Maklumat</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/renew') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pembaharuan Lesen</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/permit') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Permit Penjaja</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/renew_permit') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pembaharuan Permit</span>
            </a>
        </li>
        <li class="nav-title">Senarai</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/application') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Lesen Perniagaan Baru</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/compliance/list') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Audit Pematuhan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/amendment/list') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pindaan Maklumat</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/renew/list') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pembaharuan Lesen</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/permit/list') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Permit Penjaja</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/renew_permit/list') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pembaharuan Permit</span>
            </a>
        </li>
        @endif
        @if(Auth::user()->hasRole('officer'))
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer/home') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer/new') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pematuhan Diterima</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer/scheduled') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pematuhan Dijadualkan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer/audited') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pematuhan Diaudit</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer/completed') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Pematuhan Selesai</span>
            </a>
        </li>
        <li class="nav-item nav-group show">
            <a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-pencil') }}"></use>
                </svg> Penambahan
                <span class="nav-group-toggle-indicator">
                    <i class="icon icon-sm cil-minus show"></i>
                    <i class="icon icon-sm cil-plus hide"></i>
                </span>
            </a>
            <ul class="nav-group-items compact">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('officer/kakilima') }}">
                        Kaki Lima
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('officer/keterangan') }}">
                        Keterangan Aktiviti
                    </a>
                </li>
            </ul>
        </li>
        @endif
        @if(Auth::user()->hasRole('officer1'))
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer1/permit/processing') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Senarai Permohonan Baharu</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer1/permit/approved') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Senarai Menunggu Bayaran</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer1/home') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Senarai Aktif</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('officer1/permit/rejected') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Senarai Rejected</span>
            </a>
        </li>
        @endif
        @if(Auth::user()->hasRole('kewangan'))
        <li class="nav-item">
            <a class="nav-link" href="{{ url('kewangan/home') }}">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-apple') }}"></use>
                </svg>
                <span>Senarai Bayaran</span>
            </a>
        </li>
        @endif
    </ul>
</div>
