@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<div class="container">
    <br>
    <div class="row mb-3">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h3 class="fw-bold text-center">SEMAKAN TUNGGAKAN ESIM</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary header-1"></div>
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Sila masukkan nombor SSM ataupun nombor Kad Pengenalan anda dan klik butang ‘SEMAK’.</h6>
                    <div class="form-check form-check-inline mb-3">
                        <input class="form-check-input" type="radio" name="type-id" id="inlineRadio1" value="kp" checked>
                        <label class="form-check-label" for="inlineRadio1">Kad Pengenalan</label>
                    </div>
                    <div class="form-check form-check-inline mb-3">
                        <input class="form-check-input" type="radio" name="type-id" id="inlineRadio2" value="ssm">
                        <label class="form-check-label" for="inlineRadio2">SSM No</label>
                    </div>
                    <input type="text" class="form-control mb-3" id="input-id" placeholder="No. Kad Pengenalan (Contoh: 923456101234)" autocomplete="off" spellcheck="false">
                    <div class="d-grid gap-2 mb-3">
                        <button class="btn btn-primary btn-lg" id="btn-semak">
                            <i class="fas fa-search me-2"></i>SEMAK
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        const $btn = $('#btn-semak');
        const $input = $('#input-id');

        function updatePlaceholder() {
            const type = $('input[name="type-id"]:checked').val();
            if (type === 'kp') {
                $input.attr({
                    placeholder: 'No. Kad Pengenalan (Contoh: 900101011234)',
                    maxlength: 12
                });
            } else {
                $input.attr({
                    placeholder: 'No. SSM (Contoh: 123456-A)',
                    maxlength: 20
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
                    checking_type: type,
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
                            showConfirmButton: false,
                            footer: '<a target="_blank" href="https://my-esim.mps.gov.my/">Laman Portal My e-SIM</a>'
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
