@extends('layouts.app')

@push('styles')
<style>
    .card {
        border-radius: 15px;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .card-effect:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 40px rgba(0,0,0,0.08);
    }
    .bg-main {
        background: url('{{ asset("images/background-lg.png") }}');
        background-size: cover;
    }
    .bg-hijau {
        background: linear-gradient(
            to right,
            rgb(197, 228, 230, 0.8),
            rgb(196, 229, 228, 0.8),
            rgb(207, 238, 231, 0.8)
        );
        color: #006400;
    }
    .bg-merah {
        background: linear-gradient(
            to right,
            rgb(249, 220, 224, 0.8),
            rgb(249, 219, 221, 0.8),
            rgb(249, 223, 226, 0.8)
        );
        color: #8B0000;
    }
    .bg-biru {
        background: linear-gradient(
            to right,
            rgb(205, 220, 249, 0.8),
            rgb(227, 236, 251, 0.8),
            rgb(234, 241, 251, 0.8)
        );
        color: #00008B;
    }
    .bg-oren {
        background: linear-gradient(
            to right,
            rgb(252, 225, 214, 0.8),
            rgb(251, 229, 216, 0.8),
            rgb(253, 233, 222, 0.8)
        );
        color: #CC5500;
    }
    .img-icon {
        width: 100px;
        height: auto;
    }
    @media only screen and (max-width: 768px) {
        .bg-main {
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
@if (Route::has('login'))
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container d-flex">
        <a href="/" class="btn btn-link text-decoration-none btn-home" style="position:relative; z-index:998; height:7vh;">
            <img style="height: 100%; width: auto" src="{{ asset('images/logo-lg1.png') }}">
        </a>
        <a href="{{ route('login') }}" class="btn btn-light rounded-pill shadow-sm">Log Masuk</a>
    </div>
</nav>
@endif
<div class="container">
    <div style="height: 7vh"></div>
    <br>
    <div class="row">
        <div class="col-12 mb-3">
            <div class="card shadow bg-main">
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-10 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h2 class="fw-bold">Selamat Datang!</h2>
                                    <h4>Perkhidmatan Pelesenan Majlis Perbandaran Selayang</h4>
                                </div>
                            </div>
                            <div class="col-12 col-md-2 p-0">
                                <img class="img-icon" src="{{ asset('images/logo-mps-white-outline.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <a class="card shadow card-effect bg-hijau" href="{{ url('permohonan') }}">
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon1.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Permohonan Lesen</h5>
                                    <h4>Baharu Perniagaan</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <!-- <div class="col-12 col-md-4 mb-3">
            <div class="card shadow card-effect bg-hijau">
                <span class="position-absolute top-0 end-0 m-2 badge bg-danger">Akan Datang</span>
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon2.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Permohonan Lesen</h5>
                                    <h4>Baharu Penjaja</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="col-12 col-md-4 mb-3">
            <a class="card shadow card-effect bg-hijau" href="{{ url('permit/permohonan') }}">
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon7.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Permohonan Permit</h5>
                                    <h4>Penjaja/ Gegantung / Meja Lipat dll.</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <a class="card shadow card-effect bg-biru" href="{{ url('pembaharuan') }}">
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon4.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Pembaharuan</h5>
                                    <h4>Lesen</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <a class="card shadow card-effect bg-biru" href="{{ url('pindaan') }}">
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon5.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Pindaan Maklumat</h5>
                                    <h4>Lesen</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4 mb-3">
            <div class="card shadow card-effect bg-merah">
                <span class="position-absolute top-0 end-0 m-2 badge bg-danger">Akan Datang</span>
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon6.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Pembatalan</h5>
                                    <h4>Lesen</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-12 col-md-4 mb-3">
            <div class="card shadow card-effect bg-oren">
                <span class="position-absolute top-0 end-0 m-2 badge bg-danger">Akan Datang</span>
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon3.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Permohonan Lesen</h5>
                                    <h4>Baharu Perniagaan Kritikal</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- <div class="col-12 col-md-4 mb-3">
            <div class="card shadow card-effect bg-oren">
                <span class="position-absolute top-0 end-0 m-2 badge bg-danger">Akan Datang</span>
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-4 col-md-3 p-0">
                                <img class="img-icon" src="{{ asset('images/icon9.png') }}" alt="">
                            </div>
                            <div class="col-8 col-md-9 pe-0" style="display: flex; align-items: center;">
                                <div>
                                    <h5>Perkhidmatan</h5>
                                    <h4>Khidmat Nasihat Maya</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
    <footer class="text-center" style="height: 10vh">
        <hr>
        <small class="fw-bold">MAJLIS PERBANDARAN SELAYANG</small><br>
        <small class="fw-bold" style="font-size: 0.7em">Rakan Strategik MPS - ROKETZ</small>
    </footer>
</div>
        <!-- Start Chatbot -->
        <style>
            .btn-roketz-chatbot {
                position: fixed;
                bottom: 5%;
                right: 2%;
                z-index: 9999;
                background: transparent;
                border: 0;
                cursor: pointer;
            }
            .btn-roketz-chatbot img {
                height:100px;
                width:auto;
            }
        </style>
        <button class="btn-roketz-chatbot" type="button" onclick="openSmallWindow()">
            <img src="{{ asset('images/chatbot.png') }}">
            <div class="card shadow" style="background-color: #34548e; color: white;">
                <div class="card-body p-1">
                    AI Chatbot
                </div>
            </div>
        </button>
        <script>
            function openSmallWindow() {
                window.location.href = "{{ url('mpsbot') }}";
                // const width = 400;
                // const height = 700;
                // // Calculate position for bottom right corner
                // const left = window.screenX + window.outerWidth - width;
                // const top = window.screenY + window.outerHeight - height;
                // window.open(
                //     'https://chatbot.sancy101.com/mps/chat',
                //     '_blank',
                //     `toolbar=no,location=no,status=no,menubar=no,width=${width},height=${height},left=${left},top=${top},resizable=yes`
                // );
            }
        </script>
        <!-- End Chatbot -->
@endsection

@push('scripts')
@endpush
