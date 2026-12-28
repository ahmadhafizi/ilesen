@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    * {
        font-size: 100% !important;
    }
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <form id="cancellationForm" action="{{ url('pembatalan/application/detail/' . $application->ref_no . '/update') }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold text-center">PEMBATALAN LESEN PERNIAGAAN</h1>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Maklumat Perniagaan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Syarikat/Perniagaan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="bus_name" name="bus_name" value="{{ (!empty($application->name)) ? $application->name : $ssm->company_name }}" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No SSM</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="ssm_no" name="ssm_no" value="{{ (!empty($application->ssm_no)) ? $application->ssm_no : $ssm->registration_number }}" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Maklumat Pemilik / Wakil</h6>
                </div>
                <div class="card-body">
                    <h1 class="fw-bold">Maklumat Pemohon</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Pemohon</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="requestor_name" name="requestor_name" value="{{ (!empty($requestor->name)) ? $requestor->name : @$requestor_ic->name }}" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Kad Pengenalan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="requestor_ic_no" name="requestor_ic_no" value="{{ (!empty($requestor->ic_no)) ? $requestor->ic_no : @$requestor_ic->ic_no }}" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Telefon Bimbit:</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">60</span>
                                <input type="text" class="form-control" id="requestor_phone" name="requestor_phone" value="{{ substr(@$requestor->phone, 3) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Emel:</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control" id="requestor_email" name="requestor_email" value="{{ @$requestor->email }}" disabled>
                        </div>
                    </div>
                    @if(!empty($representative))
                    <h1 class="fw-bold mb-3">Maklumat Wakil Pemohon</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Wakil Pemohon:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="representative_name" name="representative_name" value="{{ (!empty($representative->name)) ? $representative->name : @$representative_ic->name }}" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kad Pengenalan:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="representative_ic_no" name="representative_ic_no" value="{{ (!empty($representative->ic_no)) ? $representative->ic_no : @$representative_ic->ic_no }}" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Telefon Bimbit:</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">60</span>
                                <input type="text" class="form-control" id="representative_phone" name="representative_phone" value="{{ substr(@$representative->phone, 3) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Emel:</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control" id="representative_email" name="representative_email" value="{{ @$representative->email }}">
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Maklumat Butir-Butir Lesen</h6>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">Maklumat Lesen Semasa</h6>
                    <table class="table table-striped table-borderless">
                        <tr>
                            <th>Aktiviti</th>
                            <th class="text-end">Harga (RM)</th>
                        </tr>
                        @foreach($licenses_info_array as $license_info)
                        <tr>
                            <td>{{ $license_info['desc'] }}</td>
                            <td class="text-end">{{ $license_info['amount'] }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Alasan Pembatalan Lesen</h6>
                </div>
                <div class="card-body">
                    <label for="cancellation_reason" class="form-label"> Sila nyatakan alasan pembatalan lesen anda. </label>
                    <textarea class="form-control" name="cancellation_reason" id="cancellation_reason" rows="5" placeholder="Masukkan alasan pembatalan lesen..." required
>{{ old('cancellation_reason') }}</textarea>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Pengesahan OTP</h6>
                </div>
                <div class="card-body">
                    <p class="mb-3">Sila mohon kod OTP untuk mengesahkan dan meneruskan proses pembatalan lesen. Kod OTP akan dihantar ke nombor telefon berdaftar anda.
                    </p>
                    <div class="d-grid mb-3">
                        <button type="button" class="btn btn-primary" id="requestOtpBtn">
                            <i class="fas fa-paper-plane me-1"></i>
                            Mohon OTP
                        </button>
                    </div>
                    <div class="text-center mb-3">
                        <small id="otpCountdown" class="text-muted"></small>
                    </div>
                    <div id="otpSection" style="display: none;">
                        <div class="mb-3">
                            <label for="otp_code" class="form-label fw-bold text-center">OTP Code</label>
                            <input type="text" class="form-control text-center" id="otp_code" name="otp_code" placeholder="Masukkan 6 digit kod OTP" maxlength="6" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}">
                            <small class="text-muted">Sila masukkan kod OTP 6 digit yang telah dihantar kepada anda.</small>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="button" class="btn btn-success" id="verifyOtpBtn" disabled>
                                <i class="fas fa-check-circle me-1"></i>
                                Sahkan OTP
                            </button>
                        </div>
                    </div>
                    <div id="otpMessage" class="mt-2"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-danger text-white" id="submitCancellationBtn" type="submit" disabled>
                    BUAT PEMBATALAN
                </button>
            </div>
        </div>
        <br><br><br>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let otpVerified = false;

    const requestOtpUrl = @json(url('pembatalan/otp/request/' . $application->ref_no));
    const verifyOtpUrl = @json(url('pembatalan/otp/verify/' . $application->ref_no));

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const requestOtpBtn = document.getElementById('requestOtpBtn');
    const verifyOtpBtn = document.getElementById('verifyOtpBtn');
    const otpSection = document.getElementById('otpSection');
    const otpCode = document.getElementById('otp_code');
    const otpMessage = document.getElementById('otpMessage');
    const submitBtn = document.getElementById('submitCancellationBtn');

    // Display OTP message
    function showOtpMessage(message, type = 'info') {
        otpMessage.innerHTML = `
            <div class="alert alert-${type} mb-0">
                ${message}
            </div>
        `;
    }

    // Request OTP
    requestOtpBtn.addEventListener('click', function () {
        requestOtpBtn.disabled = true;
        requestOtpBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menghantar OTP...';
        otpVerified = false;
        submitBtn.disabled = true;

        fetch(requestOtpUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                otpVerified = false;
                submitBtn.disabled = true;
                otpSection.style.display = 'block';
                otpCode.value = '';
                otpCode.readOnly = false;
                verifyOtpBtn.disabled = true;
                showOtpMessage(
                    data.message || 'Kod OTP telah berjaya dihantar.',
                    'success'
                );
                // Start countdown only after successful OTP delivery
                startOtpCountdown(300);
            } else {
                showOtpMessage(data.message || 'Gagal menghantar kod OTP.', 'danger');
            }
        })
        .catch(error => {
            showOtpMessage('Berlaku ralat. Sila cuba sekali lagi.', 'danger');
        })
        .finally(() => {
            if (!otpCountdownInterval) {
                requestOtpBtn.disabled = false;
                requestOtpBtn.innerHTML = `
                    <i class="fas fa-paper-plane me-1"></i>
                    Mohon OTP
                `;
            }
        });
    });

    // Enable verify button when 6 digits are entered
    otpCode.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').substring(0, 6);
        verifyOtpBtn.disabled = this.value.length !== 6;
        // Reset verification if OTP is changed
        if (otpVerified) {
            otpVerified = false;
            submitBtn.disabled = true;
            showOtpMessage('Sila sahkan semula kod OTP anda.', 'warning');
        }
    });

    // Verify OTP
    verifyOtpBtn.addEventListener('click', function () {
        const code = otpCode.value;
        if (code.length !== 6) {
            showOtpMessage('Sila masukkan kod OTP 6 digit yang sah.', 'warning');
            return;
        }
        verifyOtpBtn.disabled = true;
        verifyOtpBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyemak...';
        fetch(verifyOtpUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                otp_code: code
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.verified) {
                otpVerified = true;
                submitBtn.disabled = false;
                otpCode.readOnly = true;
                requestOtpBtn.disabled = true;
                showOtpMessage(
                    '<i class="fas fa-check-circle me-1"></i> Kod OTP berjaya disahkan. Anda boleh meneruskan pembatalan lesen.',
                    'success'
                );
                verifyOtpBtn.innerHTML = '<i class="fas fa-check me-1"></i> OTP Disahkan';
            } else {
                otpVerified = false;
                submitBtn.disabled = true;
                showOtpMessage(data.message || 'Kod OTP tidak sah atau telah tamat tempoh.', 'danger');
                verifyOtpBtn.disabled = false;
                verifyOtpBtn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Sahkan OTP';
            }
        })
        .catch(error => {
            showOtpMessage('Berlaku ralat semasa mengesahkan OTP. Sila cuba sekali lagi.', 'danger');
            verifyOtpBtn.disabled = false;
            verifyOtpBtn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Sahkan OTP';
        });
    });
    // Prevent submission without OTP verification
    document.getElementById('cancellationForm').addEventListener('submit', function (e) {
        if (!otpVerified) {
            e.preventDefault();
            showOtpMessage('Sila sahkan kod OTP sebelum meneruskan pembatalan lesen.', 'danger');
        }
    });

    // Counter OTP
    let otpCountdownInterval = null;
    function startOtpCountdown(seconds = 300) {
        clearInterval(otpCountdownInterval);
        let remaining = seconds;
        requestOtpBtn.disabled = true;
        function updateCountdown() {
            let minutes = Math.floor(remaining / 60);
            let seconds = remaining % 60;
            let time = String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');
            requestOtpBtn.innerHTML = `
                <i class="fas fa-clock me-1"></i>
                Mohon OTP Semula (${time})
            `;
            if (remaining <= 0) {
                clearInterval(otpCountdownInterval);
                requestOtpBtn.disabled = false;
                requestOtpBtn.innerHTML = `
                    <i class="fas fa-redo me-1"></i>
                    Mohon OTP Semula
                `;
                return;
            }
            remaining--;
        }
        updateCountdown();
        otpCountdownInterval = setInterval(updateCountdown, 1000);
    }
</script>
@endpush
