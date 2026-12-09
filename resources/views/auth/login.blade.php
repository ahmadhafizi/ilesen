@extends('layouts.app')
@push('styles')
@endpush
@section('content')
<div style="vertical-align: middle;height: 90vh;display: flex;align-items: center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-group d-block d-md-flex row shadow">
                    <div class="card col-md-7 text-white bg-primary py-5 mb-0">
                        <div class="card-body text-center">
                            <div>
                                <img style="height:100px; width: auto" src="{{ asset('images/logo-mps-white-outline.png') }}" alt="">
                                <h2>Majlis Perbandaran Selayang</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card col-md-5 p-4 mb-0">
                        <form class="card-body" method="POST" action="{{ route('login') }}">
                            @csrf
                            <h1>Log Masuk</h1>
                            <p class="text-medium-emphasis">Log Masuk Pegawai MPS</p>
                            <div class="input-group mb-4">
                                <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                <input class="form-control @error('email') is-invalid @enderror" type="text" onchange="autofill()" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="input-group mb-4 d-none">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input class="form-control @error('password') is-invalid @enderror" type="password" placeholder="Password" id="password" name="password" required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary mb-3" type="submit">Sign In</button>
                            </div>
                            <p class="text-medium-emphasis d-none">Don't have an account? <a href="{{ url('register') }}" class="btn btn-link btn-sm text-decoration-none">Sign Up</a></p>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function autofill(){
        document.getElementById('password').value = document.getElementById('email').value;
    }
</script>
@endsection
