@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 col-md-8 offset-md-2 my-3">
        <div class="card shadow mx-2">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <h5 class="fw-bold text-primary">PEMATUHAN LESEN PERNIAGAAN</h5>
                <h6 class="fw-bold text-primary">Pastikan maklumat bawah ini betul</h6>
                <p><b>Nama Syarikat:</b> {{ @$application->name }}</p>
                <p><b>SSM No:</b> {{ @$application->ssm_no }}</p>
                <p><b>Alamat:</b> {{ @$business_address->unit . ', ' . @$business_address->street . ', ' . @$business_address->district . ', ' . @$business_address->city . ', ' . @$business_address->postcode  }}</p>
                <p><b>Zon/Kawasan:</b> {{ @$business_address->zone }} / {{ @$business_address->location }}</p>
                <hr>
                <h6 class="fw-bold text-primary">MAKLUMAT LESEN SEMENTARA</h6>
                <table class="table table-striped table-borderless">
                    <tr>
                        <th>Aktiviti</th>
                        <th>Harga (RM)</th>
                    </tr>
                    @php $i = 1; @endphp
                    @foreach($licenses_info_array as $license_info)
                    <tr>
                        <td>{{ @$license_info['desc'] }}</td>
                        <td>{{ @$license_info['amount'] }}</td>
                    </tr>
                    @php $i++; @endphp
                    @endforeach
                </table>
                <hr>
                <h5 class="fw-bold text-primary">BAHAGIAN A: SEMAKAN DOKUMEN</h5>
                <h6 class="fw-bold text-primary">Senarai dokumen yang akan disemak</h6>
                <ul>
                    <li>Dokumen SSM (Maklumat Syarikat)</li>
                    <li>Perjanjian sewa / Penjanjian Sewa Beli / Geran Tanah</li>
                    <li>Visual Iklan Berwarna (disahkan Oleh Dewan Bahasa dan Pustaka)</li>
                    <li>Resit Alat Pemadam Api (Fire Extiguisher)</li>
                    @forelse($extra_documents_array as $extra_document_array)
                    <li>{{ $extra_document_array }}</li>
                    @empty
                    @endforelse
                </ul>
                <hr>
                <h5 class="fw-bold text-primary">BAHAGIAN B: RISIKO</h5>
                <h6 class="fw-bold text-primary">Senarai risiko-risiko yang akan diperhatikan</h6>
                <ol>
                    <li>
                        <b><u>Risiko Kesihatan Awam</u></b>
                        <ul>
                            <li>
                                <b>Kebersihan premis</b>
                                <ul>
                                    <li>Lantai kotor</li>
                                    <li>Dinding berminyak</li>
                                    <li>Longkang tersumbat</li>
                                </ul>
                            </li>
                            <li>
                                <b>Penyediaan makanan</b>
                                <ul>
                                    <li>Makanan terdedah</li>
                                    <li>Tiada penutup makanan</li>
                                    <li>Kawasan dapur kotor</li>
                                </ul>
                            </li>
                            <li>
                                <b>Pengendali makanan</b>
                                <ul>
                                    <li>Tiada suntikan tifoid</li>
                                    <li>Sijil kursus pengendali makanan</li>
                                </ul>
                            </li>
                            <li>
                                <b>Pengurusan sampah</b>
                                <ul>
                                    <li>Tong sampah terbuka</li>
                                    <li>Sampah tidak diurus</li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <b><u>Risiko Kebakaran</u></b>
                        <ul>
                            <li>
                                <b>Alat pemadam api</b>
                                <ul>
                                    <li>Tiada extinguisher</li>
                                    <li>Tamat tempoh</li>
                                </ul>
                            </li>
                            <li>
                                <b>Laluan kecemasan</b>
                                <ul>
                                    <li>Laluan terhalang</li>
                                </ul>
                            </li>
                            <li>
                                <b>Pendawaian elektrik</b>
                                <ul>
                                    <li>Kabel terdedah</li>
                                    <li>Plug overload</li>
                                </ul>
                            </li>
                            <li>
                                <b>Gas memasak</b>
                                <ul>
                                    <li>Penyimpanan gas tidak selamat</li>
                                </ul>
                            </li>
                            <li>
                                <b>Sistem alarm</b>
                                <ul>
                                    <li>Tidak berfungsi</li>
                                    <li>Tiada alarm</li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <b><u>Risiko Keselamatan Premis</u></b>
                        <ul>
                            <li>
                                <b>Struktur bangunan</b>
                                <ul>
                                    <li>Retakan serius</li>
                                    <li>Siling rosak</li>
                                </ul>
                            </li>
                            <li>
                                <b>Laluan pejalan kaki</b>
                                <ul>
                                    <li>Laluan disekat</li>
                                </ul>
                            </li>
                            <li>
                                <b>Lantai premis</b>
                                <ul>
                                    <li>Lantai licin</li>
                                </ul>
                            </li>
                            <li>
                                <b>Tangga kecemasan</b>
                                <ul>
                                    <li>Rosak</li>
                                </ul>
                            </li>
                            <li>
                                <b>Pencahayaan premis</b>
                                <ul>
                                    <li>terlalu gelap</li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <b><u>Risiko Pematuhan Lesen</u></b>
                        <ul>
                            <li>
                                <b>Lesen premis</b>
                                <ul>
                                    <li>Tiada lesen</li>
                                    <li>Lesen tamat tempoh</li>
                                    <li>Lesen tidak dipamerkan</li>
                                </ul>
                            </li>
                            <li>
                                <b>Aktiviti perniagaan</b>
                                <ul>
                                    <li>Tidak selaras lesen</li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <b><u>Risiko Operasi dan Sejarah</u></b>
                        <ul>
                            <li>
                                <b>Kesalahan berulang</b>
                                <ul>
                                    <li>Pernah dikompaun</li>
                                </ul>
                            </li>
                            <li>
                                <b>Aduan awam</b>
                                <ul>
                                    <li>Aduan pelanggan</li>
                                    <li>Aduan serius</li>
                                </ul>
                            </li>
                            <li>
                                <b>Operasi premis</b>
                                <ul>
                                    <li>Operasi selepas waktu</li>
                                </ul>
                            </li>
                            <li>
                                <b>Kawasan berisiko</b>
                                <ul>
                                    <li>Kawasan hotspot</li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
</script>
@endpush
