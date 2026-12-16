@extends('layouts.app')
@push('styles')
<style>
    * {
        font-size: 100% !important;
    }
</style>
<link rel="stylesheet" href="{{ asset('css/pemohon.css') }}">
@endpush
@section('content')
<div class="container">
    <br>
    @if(empty($agreement))
    <div class="row mb-3">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step6') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 7/{{ total_step() }}</h1>
                    <h2>Sekarang anda akan memuat naik dokumen Pemilik / Penyewa Premis</h2>
                </div>
            </div>
        </div>
        <form class="col-12 col-md-8 offset-md-2 d-block d-md-none mb-3" action="{{ url('permohonan/' . $ref_no . '/step7/store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="mobile">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Jika anda pemilik premis (dokumen Penjanjian Jual Beli / Geran Tanah)</h1>
                    <h1 class="fw-bold mb-3">Jika anda penyewa premis (dokumen Penjanjian Sewa)</h1>
                    <small style="color: grey; font-size: 80% !important">Hanya muat naik muka depan dan jadual perjanjian sewa</small>
                    <ul>
                        <li>Pastikan tulisan & nombor jelas (tidak kabur)</li>
                        <li>Elakkan silau/pantulan cahaya dan bayang-bayang</li>
                    </ul>
                    <hr>
                    <video id="video" autoplay playsinline style="width:100%"></video>
                    <canvas id="canvas" class="d-none"></canvas>
                    <div class="d-grid gap-2 mt-2">
                        <button type="button" id="capture" class="btn btn-success text-white">
                            Tangkap Gambar
                        </button>
                    </div>
                    <hr>
                    <h5 class="fw-bold">Senarai Gambar <small class="text-muted">(Maksimum 10 gambar)</small></h5>
                    <div id="image-list" class="row"></div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Dokumen Tambahan</h1>
                    @forelse($application_documents as $application_document)
                    <div class="mb-3">
                        <div class="alert alert-info mb-2">
                            <i class="fas fa-info-circle"></i>
                            <span>Sila muat naik dokumen <b>{{ $application_document->document_name }}</b> untuk pengisian maklumat syarikat secara automatik.</span>
                        </div>
                        <div id="ocrUploadArea-{{ $application_document->id }}">
                            <div class="ocr-upload-btn" onclick="document.getElementById('fileApplicationDocument-{{ $application_document->id }}').click()">
                                <i class="fas fa-file-alt"></i>
                                <span class="upload-label" id="uploadLabel">Muat Naik Dokumen <b>{{ $application_document->document_name }}</b></span>
                                <span class="upload-sub">JPG, PNG, PDF — Maks 5MB</span>
                            </div>
                            <input type="file" id="fileApplicationDocument-{{ $application_document->id }}" name="fileApplicationDocument" accept="image/*,application/pdf" style="display:none" data-document_id="{{ $application_document->id }}" onchange="prosesOCR(this)">
                        </div>
                        <div id="ocrProcessing-{{ $application_document->id }}" style="display:none">
                            <div class="ocr-processing mt-2">
                                <div class="ocr-spinner"></div>
                                <div class="ocr-text">Sedang memproses <b>{{ $application_document->document_name }}</b> dengan AI...</div>
                            </div>
                        </div>
                        <div id="ocrResult-{{ $application_document->id }}" style="display:none">
                            <div class="ocr-success mt-2">
                                <i class="fas fa-check-circle"></i>
                                <span>Maklumat <b>{{ $application_document->document_name }}</b> berjaya disemak! Sila lanjut seterusnya</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    Tiada
                    @endforelse
                </div>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk proses dokumen
                </button>
            </div>
        </form>
        <form class="col-12 col-md-8 offset-md-2" action="{{ url('permohonan/' . $ref_no . '/step7/store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="desktop">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Jika anda pemilik premis (dokumen Penjanjian Jual Beli / Geran Tanah)</h1>
                    <h1 class="fw-bold mb-3">Jika anda penyewa premis (dokumen Penjanjian Sewa)</h1>
                    <small style="color: grey; font-size: 80% !important">Hanya muat naik muka depan dan jadual perjanjian sewa</small>
                    <div class="mb-3 row">
                        <label class="col-sm-6 col-form-label">Dokumen Pemilik / Penyewa Premis</label>
                        <div class="col-sm-6">
                            <input type="file" class="form-control" style="border-color: #dbdfe6; background-image: none;" name="file_agreements[]">
                            <small style="color: grey; font-size: 80% !important">Format diterima: PDF. Saiz maks: 5MB.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Dokumen Tambahan</h1>
                    @forelse($application_documents as $application_document)
                    <div class="mb-3">
                        <div class="alert alert-info mb-2">
                            <i class="fas fa-info-circle"></i>
                            <span>Sila muat naik dokumen <b>{{ $application_document->document_name }}</b> untuk pengisian maklumat syarikat secara automatik.</span>
                        </div>
                        <div id="ocrUploadArea-{{ $application_document->id }}">
                            <div class="ocr-upload-btn" onclick="document.getElementById('fileApplicationDocument-{{ $application_document->id }}').click()">
                                <i class="fas fa-file-alt"></i>
                                <span class="upload-label" id="uploadLabel">Muat Naik Dokumen <b>{{ $application_document->document_name }}</b></span>
                                <span class="upload-sub">JPG, PNG, PDF — Maks 5MB</span>
                            </div>
                            <input type="file" id="fileApplicationDocument-{{ $application_document->id }}" name="fileApplicationDocument" accept="image/*,application/pdf" style="display:none" data-document_id="{{ $application_document->id }}" onchange="prosesOCR(this)">
                        </div>
                        <div id="ocrProcessing-{{ $application_document->id }}" style="display:none">
                            <div class="ocr-processing mt-2">
                                <div class="ocr-spinner"></div>
                                <div class="ocr-text">Sedang memproses <b>{{ $application_document->document_name }}</b> dengan AI...</div>
                            </div>
                        </div>
                        <div id="ocrResult-{{ $application_document->id }}" style="display:none">
                            <div class="ocr-success mt-2">
                                <i class="fas fa-check-circle"></i>
                                <span>Maklumat <b>{{ $application_document->document_name }}</b> berjaya disemak! Sila lanjut seterusnya</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    Tiada
                    @endforelse
                </div>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk proses dokumen
                </button>
            </div>
        </form>
    </div>
    @else
    <form class="row mb-3" action="{{ url('permohonan/' . $ref_no . '/step7/store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step6') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 7/{{ total_step() }}</h1>
                    <h2>Sekarang sila semak semula maklumat permohonan sebelum membuat pembayaran</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary s1-header"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Pemohon</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Pemohon</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="requestor_name" name="requestor_name" value="{{ @$requestor->name }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Kad Pengenalan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="requestor_ic" name="requestor_ic" value="{{ @$requestor->ic_no }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Tel (Hp)</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">60</span>
                                <input type="text" class="form-control input-s1" id="phone_number" name="phone" value="{{ substr(@$requestor->phone, 3) }}" disabled required>
                            </div>
                            <div class="text-danger mt-1 filling-assistance" id="phone-filling-assistance" name="phone_number"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="email" name="email" value="{{ @$requestor->email }}" disabled required>
                            <div class="text-danger mt-1 filling-assistance" id="email-filling-assistance" name="email"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Syarikat/Perniagaan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s4" id="bus_name" name="bus_name" value="{{ @$application->name }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No SSM</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="ssm_no" name="ssm_no" value="{{ @$application->ssm_no }}" disabled required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary s2-header"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Alamat Premis Perniagaan</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Unit</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s2" id="bus_addr_unit" name="bus_addr_unit" value="{{ @$business_address->unit }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Jalan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s2" id="bus_addr_street" name="bus_addr_street" value="{{ @$business_address->street }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Taman/Kampung</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s2" id="bus_addr_district" name="bus_addr_district" value="{{ @$business_address->district }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Bandar</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s2" id="bus_addr_city" name="bus_addr_city" value="{{ @$business_address->city }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Poskod</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s2" id="bus_addr_postcode" name="bus_addr_postcode" value="{{ @$business_address->postcode }}" disabled required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary s3-header"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Alamat Surat Menyurat</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Unit</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_unit" name="mail_addr_unit" value="{{ @$mail_address->unit }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Jalan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_street" name="mail_addr_street" value="{{ @$mail_address->street }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Taman/Kampung</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_district" name="mail_addr_district" value="{{ @$mail_address->district }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Bandar</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_city" name="mail_addr_city" value="{{ @$mail_address->city }}" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Poskod</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_postcode" name="mail_addr_postcode" value="{{ @$mail_address->postcode }}" disabled required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(!empty($business_address->lat) && !empty($business_address->lng))
        <div class="col-12 col-md-8 offset-md-2 d-none">
            <div class="card mb-3">
                <div class="card-header bg-primary s4-header"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Lokasi Premis</h1>
                    <div class="mb-3 row">
                        <div class="col-sm-3"><button class="btn btn-primary" type="button" id="show_map">Show Map</button></div>
                        <div class="col-sm-9" id="div_map" style="display: none;">
                            <div id="map" style="height: 500px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary s4-header"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Perniagaan</h1>
                    <div class="mb-3">
                        <h1 class="fw-bold mb-3">Kriteria Saiz Syarikat di Malaysia</h1>
                        <div class="d-none d-md-block">
                            <table class="table table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kategori</th>
                                        <th>Pembuatan</th>
                                        <th>Perkhidmatan & Sektor Lain</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">Mikro</td>
                                        <td>Jualan Tahunan &lt; RM300,000 atau pekerja &lt; 5</td>
                                        <td>Jualan Tahunan &lt; RM300,000 atau pekerja &lt; 5</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Kecil (Small)</td>
                                        <td>Jualan Tahunan RM300,000 - RM15 juta atau pekerja 5 - 75</td>
                                        <td>Jualan Tahunan RM300,000 - RM3 juta atau pekerja 5 - 30</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Sederhana (Medium)</td>
                                        <td>Jualan Tahunan RM15 juta - RM50 juta atau pekerja 75 - 200</td>
                                        <td>Jualan Tahunan RM3 juta - RM20 juta atau pekerja 30 - 75</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Besar (Large)</td>
                                        <td>Melebihi had PMKS</td>
                                        <td>Melebihi had PMKS</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-md-none">
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white fw-bold">Mikro</div>
                                <div class="card-body">
                                    <div class="fw-bold text-primary mb-1">Pembuatan</div>
                                    <p>Jualan Tahunan &lt; RM300,000 atau pekerja &lt; 5</p>
                                    <hr>
                                    <div class="fw-bold text-primary mb-1">Perkhidmatan & Sektor Lain</div>
                                    <p class="mb-0">Jualan Tahunan &lt; RM300,000 atau pekerja &lt; 5</p>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white fw-bold">Kecil (Small)</div>
                                <div class="card-body">
                                    <div class="fw-bold text-primary mb-1">Pembuatan</div>
                                    <p>Jualan Tahunan RM300,000 - RM15 juta atau pekerja 5 - 75</p>
                                    <hr>
                                    <div class="fw-bold text-primary mb-1">Perkhidmatan & Sektor Lain</div>
                                    <p class="mb-0">Jualan Tahunan RM300,000 - RM3 juta atau pekerja 5 - 30</p>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white fw-bold">Sederhana (Medium)</div>
                                <div class="card-body">
                                    <div class="fw-bold text-primary mb-1">Pembuatan</div>
                                    <p>Jualan Tahunan RM15 juta - RM50 juta atau pekerja 75 - 200</p>
                                    <hr>
                                    <div class="fw-bold text-primary mb-1">Perkhidmatan & Sektor Lain</div>
                                    <p class="mb-0">Jualan Tahunan RM3 juta - RM20 juta atau pekerja 30 - 75</p>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white fw-bold">Besar (Large)</div>
                                <div class="card-body">
                                    <div class="fw-bold text-primary mb-1">Pembuatan</div>
                                    <p>Melebihi had PMKS</p>
                                    <hr>
                                    <div class="fw-bold text-primary mb-1">Perkhidmatan & Sektor Lain</div>
                                    <p class="mb-0">Melebihi had PMKS</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-sm-3 col-form-label">Saiz Syarikat <br><small class="text-secondary">(rujuk jadual di atas)</small></div>
                        <div class="col-sm-9">
                            <select class="form-select" id="company_size" name="company_size" required>
                                <option value="">Please select</option>
                                <option value="Mikro" {{ (!empty($application) && $application->company_size == 'Mikro') ? 'selected' : '' }}>Mikro</option>
                                <option value="Kecil" {{ (!empty($application) && $application->company_size == 'Kecil') ? 'selected' : '' }}>Kecil</option>
                                <option value="Sederhana" {{ (!empty($application) && $application->company_size == 'Sederhana') ? 'selected' : '' }}>Sederhana</option>
                                <option value="Besar" {{ (!empty($application) && $application->company_size == 'Besar') ? 'selected' : '' }}>Besar</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-sm-3 col-form-label">Anda permastautin? <br></div>
                        <div class="col-sm-9">
                            <select class="form-select" id="is_resident" name="is_resident" required>
                                <option value="">Please select</option>
                                <option value="yes" {{ (!empty($application) && $application->is_resident == 'yes') ? 'selected' : '' }}>Ya</option>
                                <option value="no" {{ (!empty($application) && $application->is_resident == 'no') ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Masa Operasi Perniagaan</label>
                        <div class="col-sm-1 col-form-label">From</div>
                        <div class="col-sm-3">
                            <select class="form-select input-s4" id="open_time" name="open_time" required>
                                <option value="">Please select</option>
                                <option value="1AM" {{ (!empty($application) && $application->open_time == '1AM') ? 'selected' : '' }}>1AM</option>
                                <option value="2AM" {{ (!empty($application) && $application->open_time == '2AM') ? 'selected' : '' }}>2AM</option>
                                <option value="3AM" {{ (!empty($application) && $application->open_time == '3AM') ? 'selected' : '' }}>3AM</option>
                                <option value="4AM" {{ (!empty($application) && $application->open_time == '4AM') ? 'selected' : '' }}>4AM</option>
                                <option value="5AM" {{ (!empty($application) && $application->open_time == '5AM') ? 'selected' : '' }}>5AM</option>
                                <option value="6AM" {{ (!empty($application) && $application->open_time == '6AM') ? 'selected' : '' }}>6AM</option>
                                <option value="7AM" {{ (!empty($application) && $application->open_time == '7AM') ? 'selected' : '' }}>7AM</option>
                                <option value="8AM" {{ (!empty($application) && $application->open_time == '8AM') ? 'selected' : '' }}>8AM</option>
                                <option value="9AM" {{ (!empty($application) && $application->open_time == '9AM') ? 'selected' : '' }}>9AM</option>
                                <option value="10AM" {{ (!empty($application) && $application->open_time == '10AM') ? 'selected' : '' }}>10AM</option>
                                <option value="11AM" {{ (!empty($application) && $application->open_time == '11AM') ? 'selected' : '' }}>11AM</option>
                                <option value="12PM" {{ (!empty($application) && $application->open_time == '12PM') ? 'selected' : '' }}>12PM</option>
                                <option value="1PM" {{ (!empty($application) && $application->open_time == '1PM') ? 'selected' : '' }}>1PM</option>
                                <option value="2PM" {{ (!empty($application) && $application->open_time == '2PM') ? 'selected' : '' }}>2PM</option>
                                <option value="3PM" {{ (!empty($application) && $application->open_time == '3PM') ? 'selected' : '' }}>3PM</option>
                                <option value="4PM" {{ (!empty($application) && $application->open_time == '4PM') ? 'selected' : '' }}>4PM</option>
                                <option value="5PM" {{ (!empty($application) && $application->open_time == '5PM') ? 'selected' : '' }}>5PM</option>
                                <option value="6PM" {{ (!empty($application) && $application->open_time == '6PM') ? 'selected' : '' }}>6PM</option>
                                <option value="7PM" {{ (!empty($application) && $application->open_time == '7PM') ? 'selected' : '' }}>7PM</option>
                                <option value="8PM" {{ (!empty($application) && $application->open_time == '8PM') ? 'selected' : '' }}>8PM</option>
                                <option value="9PM" {{ (!empty($application) && $application->open_time == '9PM') ? 'selected' : '' }}>9PM</option>
                                <option value="10PM" {{ (!empty($application) && $application->open_time == '10PM') ? 'selected' : '' }}>10PM</option>
                                <option value="11PM" {{ (!empty($application) && $application->open_time == '11PM') ? 'selected' : '' }}>11PM</option>
                                <option value="12AM" {{ (!empty($application) && $application->open_time == '12AM') ? 'selected' : '' }}>12AM</option>
                            </select>
                        </div>
                        <div class="col-sm-1 col-form-label"></div>
                        <div class="col-sm-1 col-form-label">To</div>
                        <div class="col-sm-3">
                            <select class="form-select input-s4" id="close_time" name="close_time" required>
                                <option value="">Please select</option>
                                <option value="1AM" {{ (!empty($application) && $application->close_time == '1AM') ? 'selected' : '' }}>1AM</option>
                                <option value="2AM" {{ (!empty($application) && $application->close_time == '2AM') ? 'selected' : '' }}>2AM</option>
                                <option value="3AM" {{ (!empty($application) && $application->close_time == '3AM') ? 'selected' : '' }}>3AM</option>
                                <option value="4AM" {{ (!empty($application) && $application->close_time == '4AM') ? 'selected' : '' }}>4AM</option>
                                <option value="5AM" {{ (!empty($application) && $application->close_time == '5AM') ? 'selected' : '' }}>5AM</option>
                                <option value="6AM" {{ (!empty($application) && $application->close_time == '6AM') ? 'selected' : '' }}>6AM</option>
                                <option value="7AM" {{ (!empty($application) && $application->close_time == '7AM') ? 'selected' : '' }}>7AM</option>
                                <option value="8AM" {{ (!empty($application) && $application->close_time == '8AM') ? 'selected' : '' }}>8AM</option>
                                <option value="9AM" {{ (!empty($application) && $application->close_time == '9AM') ? 'selected' : '' }}>9AM</option>
                                <option value="10AM" {{ (!empty($application) && $application->close_time == '10AM') ? 'selected' : '' }}>10AM</option>
                                <option value="11AM" {{ (!empty($application) && $application->close_time == '11AM') ? 'selected' : '' }}>11AM</option>
                                <option value="12PM" {{ (!empty($application) && $application->close_time == '12PM') ? 'selected' : '' }}>12PM</option>
                                <option value="1PM" {{ (!empty($application) && $application->close_time == '1PM') ? 'selected' : '' }}>1PM</option>
                                <option value="2PM" {{ (!empty($application) && $application->close_time == '2PM') ? 'selected' : '' }}>2PM</option>
                                <option value="3PM" {{ (!empty($application) && $application->close_time == '3PM') ? 'selected' : '' }}>3PM</option>
                                <option value="4PM" {{ (!empty($application) && $application->close_time == '4PM') ? 'selected' : '' }}>4PM</option>
                                <option value="5PM" {{ (!empty($application) && $application->close_time == '5PM') ? 'selected' : '' }}>5PM</option>
                                <option value="6PM" {{ (!empty($application) && $application->close_time == '6PM') ? 'selected' : '' }}>6PM</option>
                                <option value="7PM" {{ (!empty($application) && $application->close_time == '7PM') ? 'selected' : '' }}>7PM</option>
                                <option value="8PM" {{ (!empty($application) && $application->close_time == '8PM') ? 'selected' : '' }}>8PM</option>
                                <option value="9PM" {{ (!empty($application) && $application->close_time == '9PM') ? 'selected' : '' }}>9PM</option>
                                <option value="10PM" {{ (!empty($application) && $application->close_time == '10PM') ? 'selected' : '' }}>10PM</option>
                                <option value="11PM" {{ (!empty($application) && $application->close_time == '11PM') ? 'selected' : '' }}>11PM</option>
                                <option value="12AM" {{ (!empty($application) && $application->close_time == '12AM') ? 'selected' : '' }}>12AM</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 border-0 shadow-sm">
                <div class="card-header bg-primary s4-header"></div>
                <div class="card-body p-3 p-md-4">
                    <h4 class="fw-bold mb-4">Perlesenan</h4>
                    @php $total_license = 0; $total_cagaran = 0; $total_sign = 0; @endphp
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-file-alt text-primary me-2"></i>Butir-Butiran Lesen</h5>
                        @forelse($application_licenses as $application_license)
                            @php
                                $license = App\Models\License::find($application_license->license_id);
                            @endphp
                            @if($license)
                                @php
                                    $total_license += $license->amount;
                                    $total_cagaran += $license->cagaran_amount;
                                @endphp
                                <div class="border rounded-3 p-3 mb-2 bg-light">
                                    <div class="fw-semibold mb-2">{{ $license->activity_desc }}</div>
                                    @if(!empty($license->activity) || !empty($license->size))
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            @if(!empty($license->activity))
                                                <span class="badge bg-white text-dark border fw-normal">{{ $license->activity }}</span>
                                            @endif
                                            @if(!empty($license->size))
                                                <span class="badge bg-white text-dark border fw-normal">{{ $license->size }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted small">Fi Lesen</span>
                                        <span class="fw-bold text-primary">RM {{ number_format($license->amount, 2) }}</span>
                                    </div>
                                    @if($license->cagaran_amount > 0)
                                        <hr class="my-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted small">Cagaran</span>
                                            <span class="fw-bold">RM {{ number_format($license->cagaran_amount, 2) }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @empty
                            <div class="text-muted small">Tiada butiran lesen.</div>
                        @endforelse
                    </div>
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-sign text-primary me-2"></i>Papan Tanda</h5>
                        @forelse($store_signs as $store_sign)
                            @php $total_sign += $store_sign->price; @endphp
                            <div class="border rounded-3 p-3 mb-2 bg-light">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <div class="fw-semibold mb-1">Papan Tanda Perniagaan</div>
                                        <div class="text-muted small">Saiz {{ $store_sign->size }} meter persegi</div>
                                        @if($store_sign->double_side)
                                            <span class="badge bg-white text-dark border fw-normal mt-2">2 Muka</span>
                                        @endif
                                    </div>
                                    <div class="fw-bold text-primary text-nowrap">RM {{ number_format($store_sign->price, 2) }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-muted small">Tiada papan tanda.</div>
                        @endforelse
                    </div>
                    <div class="border rounded-3 p-3 p-md-4">
                        <h5 class="fw-bold mb-3">Ringkasan Bayaran</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Jumlah Fi Lesen</span>
                            <span class="fw-semibold">RM {{ number_format($total_license, 2) }}</span>
                        </div>
                        @if($total_cagaran > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Jumlah Cagaran</span>
                                <span class="fw-semibold">RM {{ number_format($total_cagaran, 2) }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Jumlah Papan Tanda</span>
                            <span class="fw-semibold">RM {{ number_format($total_sign, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Jumlah Fi Proses</span>
                            <span class="fw-semibold">RM {{ number_format($fee, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span class="fw-bold">Jumlah Keseluruhan</span>
                            <span class="fw-bold text-primary fs-5 text-nowrap">RM {{ number_format($total_license + $total_cagaran + $total_sign + $fee, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" type="submit">
                    Klik untuk langkah ke 8
                </button>
            </div>
        </div>
    </form>
    @endif
</div>
@endsection
@push('scripts')
<script>
    @if(count($application_documents) > 0)
    $('#btnSubmitD').prop('disabled', true);
    @endif
    function validateAgreements(input) {
        const files = Array.from(input.files);
        const fileList = document.getElementById('agreementFileList');
        const maxSize = 5 * 1024 * 1024;
        const allowedImages = ['image/jpeg', 'image/png', 'image/webp'];
        const pdfFiles = files.filter(file => file.type === 'application/pdf');
        fileList.innerHTML = '';
        if (!files.length) return;
        let error = '';
        if (files.some(file => !allowedImages.includes(file.type) && file.type !== 'application/pdf')) error = 'Hanya JPG, PNG, WebP atau PDF dibenarkan.';
        else if (files.some(file => file.size > maxSize)) error = 'Saiz setiap fail maksimum 5MB.';
        else if (pdfFiles.length && files.length !== 1) error = 'Hanya satu PDF dibenarkan dan tidak boleh dicampur dengan gambar.';
        else if (files.length > 10) error = 'Maksimum 10 gambar sahaja.';
        if (error) {
            input.value = '';
            TOAST.error(error);
            return;
        }
        files.forEach(file => {
            const item = document.createElement('div');
            item.className = 'alert alert-success py-2 mb-2';
            item.textContent = file.name;
            fileList.appendChild(item);
        });
    }
    const agreementForm = document.getElementById('file_agreements')?.closest('form');
    if (agreementForm) agreementForm.addEventListener('submit', function(event) {
        const input = document.getElementById('file_agreements');
        validateAgreements(input);
        if (!input.files.length) {
            event.preventDefault();
            TOAST.error('Sila muat naik dokumen Pemilik / Penyewa Premis.');
        }
    });
    async function prosesOCR(input) {
        const document_id = input.dataset.document_id;
        document.getElementById('ocrUploadArea-' + document_id).style.display = 'none';
        document.getElementById('ocrProcessing-' + document_id).style.display = 'block';
        try {
            var formData = new FormData();
            formData.append('fileApplicationDocument', input.files[0]);
            formData.append('document_id', input.dataset.document_id);
            const data = await $.ajax({
                url: "{{ url('/permohonan/' . $ref_no . '/processDocument') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            });
            if (data.status == 'success') {
                document.getElementById('ocrProcessing-' + document_id).style.display = 'none';
                document.getElementById('ocrResult-' + document_id).style.display = 'block';
                $('#btnSubmitD').prop('disabled', false);
            } else {
                document.getElementById('ocrProcessing-' + document_id).style.display = 'none';
                document.getElementById('ocrUploadArea-' + document_id).style.display = 'block';
                input.value = '';
                TOAST.error(data.message || 'Pemeriksaan gagal, sila cuba lagi.');
            }
        } catch(e) {
            document.getElementById('ocrProcessing-' + document_id).style.display = 'none';
            document.getElementById('ocrUploadArea-' + document_id).style.display = 'block';
            input.value = '';
            TOAST.error('Pemeriksaan gagal, sila cuba lagi.');
        }
    }
</script>
<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const imageList = document.getElementById('image-list');

    let images = []; // store base64 images
    const MAX_IMAGES = 10;

    // CAMERA INIT
    navigator.mediaDevices.getUserMedia({
        video: { facingMode: "environment" },
        audio: false
    })
    .then(stream => {
        video.srcObject = stream;
    })
    .catch(err => {
        console.error("Camera error:", err);
    });

    // CAPTURE IMAGE
    document.getElementById('capture').addEventListener('click', () => {

        if (images.length >= MAX_IMAGES) {
            Swal.fire({
                icon: 'warning',
                text: 'Maksimum 10 gambar sahaja'
            });
            return;
        } else {
            Swal.fire({
                icon: 'success',
                text: 'Gambar Ditangkap',
                timer: 1200,
                showConfirmButton: false
            });
        }

        const ctx = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);

        const imageData = canvas.toDataURL('image/png');

        images.push(imageData);

        renderImages();
    });

    // RENDER IMAGE LIST
    function renderImages() {
        imageList.innerHTML = '';

        images.forEach((img, index) => {

            let col = document.createElement('div');
            col.className = 'col-6 mb-3';

            col.innerHTML = `
                <div class="card">
                    <img src="${img}" class="img-fluid">
                    <div class="card-body p-2 text-center">
                        <button type="button" class="btn btn-danger rounded pill text-white btn-sm" onclick="removeImage(${index})">
                            Padam <svg class="nav-icon" style="height: 14px; width: 14px"><use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-x-circle') }}"></use></svg>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="file_agreements[]" value="${img}">
            `;

            imageList.appendChild(col);
        });
    }

    // REMOVE IMAGE
    function removeImage(index) {
        images.splice(index, 1);
        renderImages();
    }
</script>
@endpush
