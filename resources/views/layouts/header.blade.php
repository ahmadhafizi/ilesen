<header class="header header-light header-sticky p-0 mb-4">
    <div class="container-fluid px-4">
        <button class="header-toggler d-lg-none" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
            <svg class="icon icon-lg">
                <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-menu') }}"></use>
            </svg>
        </button>
        <form class="d-none d-sm-flex" role="search">
            <div class="d-none input-group border border-light border-opacity-25 rounded"><span class="input-group-text bg-transparent border-0 px-1" id="search-addon">
                <svg class="icon icon-lg my-1 mx-2 text-white text-opacity-25">
                    <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-search') }}"></use>
                </svg></span>
                <input class="form-control bg-transparent border-0" type="text" placeholder="Search..." aria-label="Search" aria-describedby="search-addon">
            </div>
        </form>
        <ul class="header-nav">
            <li class="nav-item dropdown"><a class="nav-link py-0" data-coreui-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('images/chatbot.png') }}" alt="user@email.com"><span class="avatar-status bg-success"></span></div>
                </a>
                <div class="dropdown-menu dropdown-menu-end pt-0">
                    <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">Account</div>
                    <a class="dropdown-item" href="{{ url('logout') }}">
                        <svg class="icon me-2">
                            <use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-account-logout') }}"></use>
                        </svg><span>Logout</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</header>
