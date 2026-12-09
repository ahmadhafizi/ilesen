@extends('layouts.app')

@push('styles')
<style>
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <div class="row mb-3">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h5 class="fw-bold text-center">LESEN PERNIAGAAN SEMENTARA</h5>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary header-1"></div>
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Apa itu Lesen Perniagaan Sementara?</h5>
                    <p class="mb-1">Lesen Perniagaan Sementara membolehkan anda memulakan perniagaan dengan segera sementara menunggu kelulusan lesen perniagaan penuh daripada Majlis.</p>
                    <p class="mb-1">Dengan lesen ini, anda boleh menjalankan perniagaan secara sah dan mematuhi peraturan Majlis.</p>
                    <br>
                    <h5 class="fw-bold mb-3">Siapa Yang Boleh Memohon?</h5>
                    <p class="mb-1">Anda boleh memohon jika:</p>
                    <ul>
                        <li>Perniagaan telah berdaftar dengan SSM</li>
                        <li>Aktiviti perniagaan dibenarkan oleh Majlis</li>
                        <li>Premis perniagaan tidak berada di kawasan larangan</li>
                    </ul>
                    <br>
                    <h5 class="fw-bold mb-3">Dokumen Yang Diperlukan</h5>
                    <p class="mb-1">Sediakan dokumen berikut sebelum memohon:</p>
                    <ol>
                        <li>Kad Pengenalan / Passport pemohon</li>
                        <li>Dokumen pendaftaran perniagaan SSM. Anda boleh dapatkan dari:
                            <ul>
                                <li>mydata-ssm.gom.my</li>
                                <li>ssm-einfo.my</li>
                            </ul>
                        </li>
                        <li>Jika anda pemilik premis (dokumen Penjanjian Jual Beli / Geran Tanah), Jika anda penyewa premis (dokumen Penjanjian Sewa)</li>
                    </ol>
                    <br>
                    <h5 class="fw-bold mb-3">Cara Memohon</h5>
                    <p class="mb-1">Permohonan sangat mudah.</p>
                    <p class="mb-1">Layari laman web: <b>ilesen.mps.gov.my</b></p>
                    <ul>
                        <li>Isi maklumat perniagaan</li>
                        <li>Muat naik dokumen</li>
                        <li>Buat pembayaran secara online</li>
                        <li>Lesen dikeluarkan secara digital menerusi emel dan whatsapp</li>
                    </ul>
                    <br>
                    <h5 class="fw-bold mb-3">Tempoh Sah Lesen</h5>
                    <p class="mb-1">Lesen ini sah untuk tempoh sementara selama 6 bulan. MPS akan melakukan <b>lawatan pematuhan dalam tempoh 45 hari</b> dan sekiranya patuh kepada keperluan lesen perniagaan penuh, anda akan diberikan Lesen Perniagaan (penuh).</p>
                    <br>
                    <h5 class="fw-bold mb-3">Masa Kelulusan</h5>
                    <p class="mb-1">Jika maklumat lengkap dan bayaran berjaya, lesen perniagaan sementara dikeluarkan serta-merta. Anda akan menerima emel dan whatsapp dari MPS. Klik link yang diberi untuk memperolehi lesen tersebut. Anda perlu pamirkan di premis anda.</p>
                    <br>
                    <h5 class="fw-bold mb-3">Anda bersedia untuk memohon?</h5>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <a class="btn btn-primary" id="btn-submit" href="{{ url('permohonan/' . $ref_no . '/step1') }}">
                    MULAKAN PERMOHONAN
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-coreui-backdrop="static" data-coreui-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">SEMAKAN TUNGGAKAN ESIM</h5>
            </div>
            <div class="modal-body">
                <label class="mb-3">Sila masukkan nombor Kad Pengenalan <b>Pemilik</b> anda dan klik butang ‘SEMAK’.</label>
                <input type="text" class="form-control mb-3" id="input-id" placeholder="No. Kad Pengenalan (Contoh: 923456101234)" autocomplete="off" spellcheck="false" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                <div class="d-grid gap-2 mb-3">
                    <button type="button" class="btn btn-primary" id="btn-semak"><i class="fas fa-search me-2"></i> SEMAK</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const myModalElement = document.getElementById('staticBackdrop');
        const myModal = new coreui.Modal(myModalElement, {
            backdrop: 'static',
            keyboard: false
        });
        myModal.show();

        const $btn = $('#btn-semak');
        const $input = $('#input-id');

        function updatePlaceholder() {
            const type = $('input[name="type-id"]:checked').val();
            if (type === 'ssm') {
                $input.attr({
                    placeholder: 'No. SSM (Contoh: 123456-A)',
                    maxlength: 20
                });
            } else {
                $input.attr({
                    placeholder: 'No. Kad Pengenalan (Contoh: 900101011234)',
                    maxlength: 12
                });
            }
            $input.val('').focus();
        }
        updatePlaceholder();
        $('input[name="type-id"]').on('change', updatePlaceholder);

        function checkESIM() {
            const type = $('input[name="type-id"]:checked').val();
            const id = $input.val().trim();

            if (id === '') {
                Swal.fire({
                    icon: 'warning',
                    text: 'Sila masukkan nombor carian.'
                });
                $input.focus();
                return;
            }

            $btn.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-2"></span> Sedang Menyemak...'
            );

            myModal.hide();

            Swal.fire({
                title: 'Sedang menyemak...',
                text: 'Sila tunggu sebentar.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ url('semakan/esim/process') }}",
                type: "GET",
                dataType: "json",
                data: {
                    checking_type: 'kp',
                    checking_id: id
                },
                success: function(response) {
                    Swal.close();
                    if (response.status == 0) {
                        Swal.fire({
                            icon: "success",
                            title: "Tiada Tunggakan",
                            text: response.message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Tunggakan Dijumpai",
                            text: response.message,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showCancelButton: true,
                            confirmButtonText: "Laman Portal My e-SIM",
                            cancelButtonText: "Kembali ke Laman Utama",
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#6c757d",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('https://my-esim.mps.gov.my/', '_blank');
                                window.location.href = "{{ url('/') }}";
                            }
                            if (result.isDismissed) {
                                window.location.href = "{{ url('/') }}";
                            }
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    let message = 'Ralat semasa berhubung dengan pelayan.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Ralat',
                        text: message
                    });
                },
                complete: function() {
                    $btn.prop('disabled', false).html('SEMAK');
                }
            });
        }
        $btn.on('click', function(e) {
            e.preventDefault();
            checkESIM();
        });
        $input.on('keypress', function(e) {
            if (e.which === 13) {
                checkESIM();
            }
        });
    });
</script>
@endpush
