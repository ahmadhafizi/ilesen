@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <form class="row mb-3" action="{{ $form_action }}" method="post">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 bg-info text-white">
                <div class="card-body">
                    <h3 class="fw-bold text-center">{{ $title ?? 'PEMBAHARUAN LESEN PERNIAGAAN' }}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 bg-info text-white">
                <div class="card-body">
                    <span class="fw-bold text-center"><i class="fas fa-info-circle text-success"></i> Sila pastikan semua maklumat telah disemak dan adalah tepat sebelum meneruskan proses pembayaran.</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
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
                <div class="card-header bg-info text-white">
                    <h6 class="fw-bold text-center">Maklumat Pemilik / Wakil</h6>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">Maklumat Pemohon</h6>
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
                    @if(!empty($representative))
                    <h6 class="fw-bold mb-3">Maklumat Wakil Pemohon</h6>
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
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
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
                        @if($license_info['amount'] > 0.00)
                        <tr>
                            <td>{{ $license_info['desc'] }}</td>
                            <td class="text-end">{{ $license_info['amount'] }}</td>
                        </tr>
                        @endif
                        @endforeach
                        @if(!empty($extension))
                        <tr>
                            <td class="text-end">Jumlah Aktiviti &amp; Papan Tanda</td>
                            <td class="text-end">{{ number_format($license_subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end">Caj Lanjut Tempoh (30%)</td>
                            <td class="text-end">{{ number_format($extension_amount, 2) }}</td>
                        </tr>
                        @endif
                        @if(!empty($penalty))
                        <tr>
                            <td class="text-end">Jumlah Aktiviti &amp; Papan Tanda</td>
                            <td class="text-end">{{ number_format($amount - $penalty, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end">Caj Denda Lewat (10%)</td>
                            <td class="text-end">{{ number_format($penalty, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="fw-bold" style="font-size: 110%">
                            <td class="text-end">JUMLAH</td>
                            <td class="text-end text-success">{{ number_format($amount, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 bg-info text-white">
                <div class="card-body">
                    <span class="fw-bold text-center">
                        <i class="fas fa-info-circle text-success"></i>
                        Sekiranya terdapat perubahan pada maklumat, sila buat pindaan terlebih dahulu.
                        <a href="{{ url('pindaan') }}" class="btn btn-success text-white btn-sm"><i class="fas fa-edit"></i> Buat Pindaan</a>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="fas fa-info-circle text-primary"></i> Lengkapkan maklumat di bawah dulu sebelum buat pembayaran</h6>
                    <br>
                    <div class="mb-3">
                        <h6 class="fw-bold mb-3">Kriteria Saiz Syarikat di Malaysia</h6>
                        <table class="table table-stripped table-bordered">
                            <tr>
                                <td class="fw-bold">Kategori</td>
                                <td class="fw-bold">Pembuatan</td>
                                <td class="fw-bold">Perkhidmatan & Sektor Lain</td>
                            </tr>
                            <tr>
                                <td>Mikro</td>
                                <td>Jualan Tahunan < RM300,000 atau pekerja < 5</td>
                                <td>Jualan Tahunan < RM300,000 atau pekerja < 5</td>
                            </tr>
                            <tr>
                                <td>Kecil (Small)</td>
                                <td>Jualan Tahunan RM300,000 - RM15 juta atau pekerja 5 - 75</td>
                                <td>Jualan Tahunan RM300,000 - RM3 juta atau pekerja 5 - 30</td>
                            </tr>
                            <tr>
                                <td>Sederhana (Medium)</td>
                                <td>Jualan Tahunan RM15 juta - RM50 juta atau pekerja 75 - 200</td>
                                <td>Jualan Tahunan RM3 juta - RM20 juta atau pekerja 30 - 75</td>
                            </tr>
                            <tr>
                                <td>Besar (Large)</td>
                                <td>Melebihi had PMKS</td>
                                <td>Melebihi had PMKS</td>
                            </tr>
                        </table>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-sm-3 col-form-label">Saiz Syarikat <br><small class="text-secondary">(rujuk jadual di atas)</small></div>
                        <div class="col-sm-9">
                            <select class="form-select" id="company_size" name="company_size" required>
                                <option value="">Sila Pilih</option>
                                <option value="Mikro" {{ (!empty($application) && $application->company_size == 'Mikro') ? 'selected' : '' }}>Mikro</option>
                                <option value="Kecil" {{ (!empty($application) && $application->company_size == 'Kecil') ? 'selected' : '' }}>Kecil</option>
                                <option value="Sederhana" {{ (!empty($application) && $application->company_size == 'Sederhana') ? 'selected' : '' }}>Sederhana</option>
                                <option value="Besar" {{ (!empty($application) && $application->company_size == 'Besar') ? 'selected' : '' }}>Besar</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Jumlah keseluruhan pekerja</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" id="total_employees" name="total_employees" value="{{ @$application->total_employees }}" placeholder="contoh: 10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Jumlah pekerja asing</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" id="foreign_employees" name="foreign_employees" value="{{ @$application->foreign_employees }}" placeholder="contoh: 10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Jangkaan keperluan pekerja baharu {{ date('Y') + 1 }}</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" id="expected_new_employees" name="expected_new_employees" value="{{ @$application->expected_new_employees }}" placeholder="contoh: 10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Telefon Bimbit</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">60</span>
                                <input type="text" class="form-control" id="requestor_phone" name="requestor_phone" value="{{ substr(@$requestor->phone, 3) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Emel</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control" id="requestor_email" name="requestor_email" value="{{ @$requestor->email }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 bg-info text-white">
                <div class="card-body">
                    <div class="mb-3 row align-items-center">
                        @php
                            $expiration_date = date('d-m-Y', strtotime($application->expiration_date));
                            if (!empty($new_expiration_date)) {
                            } elseif ($application->license_name === 'LESEN PERNIAGAAN') {
                                $new_expiration_date = date(
                                    'd-m-Y',
                                    strtotime('last day of December next year', strtotime($application->expiration_date))
                                );
                            } else {
                                $new_expiration_date = date(
                                    'd-m-Y',
                                    strtotime('+6 months', strtotime($application->expiration_date))
                                );
                            }
                        @endphp
                        <div class="col-sm-5 text-center">
                            <strong>Tarikh Tamat Lesen:</strong>
                            <br>
                            {{ $expiration_date }}
                        </div>
                        <div class="col-sm-2 text-center">
                            <strong>→</strong>
                        </div>
                        <div class="col-sm-5 text-center">
                            <strong>{{ !empty($extension) ? 'Tempoh Dilanjutkan Sehingga:' : 'Lesen Diperbaharui Sehingga:' }}</strong>
                            <br>
                            {{ $new_expiration_date }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg text-white fw-bold" type="submit">
                    BUAT PEMBAYARAN <span class="badge bg-success">RM {{ number_format($amount, 2) }}</span>
                </button>
            </div>
        </div>
        <br><br><br>
    </form>
</div>
@endsection

@push('scripts')
@endpush
