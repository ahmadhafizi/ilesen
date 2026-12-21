@extends('layouts.app')

@push('styles')
<style>
    * {
        color: #3a3bbd !important;
    }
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
    .bg-biru {
        background: #d6f2fd;
        color: white;
    }
    .bg-biru-header {
        background: linear-gradient(
            to right,
            #0198fd 0%,
            #0198fd 10%,
            #d6f2fd 40%,
            #d6f2fd 100%
        );
        color: white;
    }
    .bg-hijau {
        background: #e6fbe7;
        color: white;
    }
    .bg-hijau-header {
        background: linear-gradient(
            to right,
            #50a040 0%,
            #50a040 10%,
            #e6fbe7 40%,
            #e6fbe7 100%
        );
        color: white;
    }
    .bg-oren {
        background: #fdf2ce;
        color: white;
    }
    .bg-oren-header {
        background: linear-gradient(
            to right,
            #fda904 0%,
            #fda904 10%,
            #fdf2ce 40%,
            #fdf2ce 100%
        );
        color: white;
    }
    .bg-ungu {
        background: #eceafc;
        color: white;
    }
    .bg-ungu-header {
        background: linear-gradient(
            to right,
            #9733f2 0%,
            #9733f2 10%,
            #eceafc 40%,
            #eceafc 100%
        );
        color: white;
    }
    .img-icon {
        width: 100px;
        height: auto;
    }
    .card-header {
        border-bottom: 0px;
    }
    @media only screen and (max-width: 768px) {
        .bg-main {
            text-align: center;
        }
        .bg-biru-header {
            background: linear-gradient(
                to right,
                #0198fd 0%,
                #0198fd 30%,
                #d6f2fd 60%,
                #d6f2fd 100%
            );
            color: white;
        }
        .bg-hijau-header {
            background: linear-gradient(
                to right,
                #50a040 0%,
                #50a040 30%,
                #e6fbe7 60%,
                #e6fbe7 100%
            );
            color: white;
        }
        .bg-oren-header {
            background: linear-gradient(
                to right,
                #fda904 0%,
                #fda904 30%,
                #fdf2ce 60%,
                #fdf2ce 100%
            );
            color: white;
        }
        .bg-ungu-header {
            background: linear-gradient(
                to right,
                #9733f2 0%,
                #9733f2 30%,
                #eceafc 60%,
                #eceafc 100%
            );
            color: white;
        }
    }
</style>
@endpush

@section('content')
@if (Route::has('login'))
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid px-4 d-flex">
        <a href="/" class="btn btn-link text-decoration-none btn-home fw-bold" style="position:relative; z-index:998; height:5vh;">
            <img style="height: 100%; width: auto" src="{{ asset('images/v2/ilesen-logo.png') }}">
            |
                <img style="height: 100%; width: auto" src="{{ asset('images/lesen-logo-mps.png') }}">
            <span class="d-none d-md-inline"> | Majlis Perbandaran Selayang</span>
        </a>
        <a href="{{ route('login') }}" class="btn text-white shadow-sm" style="background: #0274fc"><i class="fa-regular fa-user text-white"></i> Log Masuk</a>
    </div>
</nav>
@endif
<div style="height: 7vh"></div>
<img class="d-block d-md-none" style="height: auto; width: 100%" src="{{ asset('images/v2/header-mobile.png') }}" alt="">
<img class="d-none d-md-block" style="height: auto; width: 100%" src="{{ asset('images/v2/header-desktop.png') }}" alt="">
<div class="container-fluid px-4">
    <br>
    <div class="card bg-ungu shadow mb-4">
        <div class="card-header bg-ungu-header">
            <span class="fw-bold text-white">SEMAKAN LESEN, PERMIT &amp; RESIT</span>
        </div>
        <div class="card-body">
            <p class="mb-3">Semak lesen, permit dan resit anda menggunakan No. Kad Pengenalan pemilik, No. SSM, atau kedua-duanya.</p>
            <form method="POST" action="{{ url('semakan/lesen') }}" data-loading-text="Sedang menyemak...">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-5">
                        <input type="text" class="form-control form-control-lg" name="ic_no" inputmode="numeric" maxlength="14" placeholder="No. Kad Pengenalan" aria-label="No. Kad Pengenalan" autocomplete="off">
                    </div>
                    <div class="col-12 col-md-5">
                        <input type="text" class="form-control form-control-lg" name="ssm_no" maxlength="40" placeholder="No. SSM" aria-label="No. SSM" autocomplete="off">
                    </div>
                    <div class="col-12 col-md-2 d-grid">
                        <button type="submit" class="btn btn-lg text-white shadow-sm" id="btn-submit" style="background: #9733f2"><i class="fa-solid fa-magnifying-glass text-white me-1"></i> Semak</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <h3 class="fw-bold">Pilih Urusan Anda</h3>
    <br>
    <div class="card bg-biru shadow mb-3">
        <div class="card-header bg-biru-header">
            <span class="fw-bold text-white">PENIAGA</span>
        </div>
        <div class="card-body">
            <div class="row">
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permohonan') }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-1-1.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Lesen Baharu</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3 d-none d-none" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-1-2.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Lesen Berisiko</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('pembaharuan') }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-1-3.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Pembaharuan Lesen</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('lanjut-tempoh') }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-1-6.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Lanjut Tempoh Lesen Sementara</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('pindaan') }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-1-4.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Pindaan</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('pembatalan') }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-1-5.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Pembatalan</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="card bg-hijau shadow mb-3">
        <div class="card-header bg-hijau-header">
            <span class="fw-bold text-white">PENJAJA</span>
        </div>
        <div class="card-body">
            <div class="row">
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=1' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-1.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Individu Meja Lipat / Kereta Tolak / Kaki Lima</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=2' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-2.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Berkelompok Meja Lipat</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=3' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-3.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Buah Bermusim</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=9' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-4.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Food Truck / Penjaja Beredar</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=4' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-5.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Promosi/Ekspo/Jualan Gudang Dalam Kompleks/Premis</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=5' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-6.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Berkelompok Promosi/Ekspo/Jualan Gudang</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=6' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-7.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Promosi Jualan Perayaan</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=7' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-8.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Meja / Kerusi</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=10' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-1.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Penjaja Statik</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=11' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-2.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Berkelompok Penjaja Statik</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=12' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-9.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit IKS (Industri Kecil Sederhana)</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=13' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-2-10.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Cuci Kenderaan Luar Premis</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/pembaharuan') }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-1-3.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Pembaharuan Permit</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="card bg-oren shadow mb-3">
        <div class="card-header bg-oren-header">
            <span class="fw-bold text-white">LAIN-LAIN</span>
        </div>
        <div class="card-body">
            <div class="row">
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="{{ url('permit/permohonan') . '?ptid=8' }}">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-3-1.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Permit Gegantung / Kain Rentang / Belon Di Hadapan Premis</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3 d-none" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-3-2.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Iklan di MPS Frames</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3 d-none" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-3-3.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Tapak Penjaja MPS</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3 d-none" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-3-4.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Tuntutan Cagaran</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="card bg-ungu shadow mb-3 d-none">
        <div class="card-header bg-ungu-header">
            <span class="fw-bold text-white">HAIWAN PELIHARAAN</span>
        </div>
        <div class="card-body">
            <div class="row">
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-4-1.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Lesen Anjing Baharu</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-4-2.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Pembaharuan Lesen Anjing</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-4-3.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Pembatalan Lesen Anjing</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a class="text-decoration-none col-12 col-md-3 mb-3" href="#">
                    <div class="card card-effect shadow">
                        <div class="card-body">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger text-white">Akan Datang</span>
                            <div class="row">
                                <div class="col-12 col-md-4 d-flex align-items-center justify-content-center">
                                    <img class="img-icon" src="{{ asset('images/v2/icon-4-4.png') }}" alt="">
                                </div>
                                <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                    <h6 class="fw-bold text-center text-md-start">Pindah Lesen Anjing</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <footer class="text-center" style="height: 10vh">
        <hr>
        <small class="fw-bold">MAJLIS PERBANDARAN SELAYANG</small><br>
        <small class="fw-bold" style="font-size: 0.7em">Rakan Strategik MPS - ROKETZ</small>
    </footer>
    <br>

    <div class="fixed-bottom bg-primary text-white p-3 shadow-lg d-none" id="bottomAnnouncement">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <div>
                <strong class="text-white">
                    <i class="fas fa-info-circle me-2 text-white"></i>
                    Makluman Penting
                </strong>
                <div class="small text-white">
                    <b class="text-white">Notifikasi melalui WhatsApp ditangguhkan</b> buat sementara waktu berikutan gangguan teknikal. Buat masa ini, semua notifikasi akan dihantar melalui e-mel sahaja. Segala kesulitan amat dikesali.
                </div>
            </div>
            <button type="button"
                    class="btn-close btn-close-white text-white"
                    onclick="document.getElementById('bottomAnnouncement').remove()">
            </button>
        </div>
    </div>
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
        <button class="btn-roketz-chatbot d-none" type="button" onclick="openSmallWindow()">
            <img src="{{ asset('images/chatbot.png') }}">
            <div class="card shadow" style="background-color: white">
                <div class="card-body p-1 fw-bold">
                    Pembantu AI
                </div>
            </div>
        </button>
        <script>
            function openSmallWindow() {
                window.location.href = "{{ url('mpsbot') }}";
            }
        </script>
        <!-- End Chatbot -->
@endsection

@push('scripts')
@endpush
