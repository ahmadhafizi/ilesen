@extends('layouts.permit')

@push('styles')
<style>
    .permit-radio{
        display:none;
    }

    .permit-type-card{
        cursor:pointer;
    }
</style>
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Jenis Permit</span>
        <span id="stepCounter">0 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:0%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step0/store') }}" method="post">
    @csrf
    <div class="pemohon-card">
        <div id="step0" class="step-panel active">
            <div class="pemohon-card-header">
                <h2><i class="fas fa-th-list" style="color:#5A4BEA;margin-right:8px;"></i>Pilih Jenis Permit</h2>
                <p>Pilih jenis permit yang sesuai dengan aktiviti perniagaan anda.</p>
            </div>
            <div class="pemohon-card-body">
                <div class="permit-grid" id="permitGrid">
                    <div class="permit-search-wrap">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="permit-search-input" id="permitSearchInput" placeholder="Cari jenis permit..." autocomplete="off" onkeyup="filterPermits()">
                        <button class="permit-search-clear" id="permitSearchClear" title="Kosongkan">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="permit-no-results" id="permitNoResults">
                        <i class="fas fa-search"></i>Tiada permit yang sepadan.<br><span style="font-size:0.78rem">Cuba kata kunci lain.</span>
                    </div>
                    @foreach($permit_types as $key => $items)
                    <div class="permit-group">
                        @foreach($items as $item)
                        <label class="permit-type-card {{ (!empty($permit) && $permit->permit_type_id == $item->id) ? 'selected' : '' }}" data-search="{{ strtolower($item->name.' '.$item->description) }}" id="permit_{{ $item->code }}">
                            <input type="radio" name="permit_type_id" value="{{ $item->id }}" class="permit-radio" onchange="pilihPermit('{{ $item->code }}')" {{ (!empty($permit) && $permit->permit_type_id == $item->id) ? 'checked' : '' }}>
                            <div class="permit-text">
                                <div class="permit-name">{{ $item->name }}</div>
                                <div class="permit-desc">{{ $item->description }}</div>
                            </div>
                            <div class="permit-meta">
                                @if($item->approval_type == 'auto')
                                    <span class="auto-badge">&#9889; Auto</span>
                                @endif
                                <span class="permit-fee-hint">
                                    @if($item->approval_type == 'auto')
                                        Auto-Lulus
                                    @else
                                        Semakan Pegawai
                                    @endif
                                </span>
                            </div>
                            <div class="permit-check">
                                <i class="fas fa-check" style="font-size:0.6rem"></i>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="pemohon-card-footer">
                <span></span>
                <button class="btn btn-primary" id="btnStep0Next" type="submit" {{ (!empty($permit) && !empty($permit->permit_type_id)) ? '' : 'disabled' }}>
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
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
    const searchInput = document.getElementById('permitSearchInput');
    const clearBtn = document.getElementById('permitSearchClear');
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterPermits();
        searchInput.focus();
    });
    function filterPermits() {
        const keyword = searchInput.value.trim().toLowerCase();
        clearBtn.style.display = keyword ? 'flex' : 'none';
        let totalVisible = 0;
        document.querySelectorAll('.permit-group').forEach(function(group){
            const cards = group.querySelectorAll('.permit-type-card');
            const counter = group.querySelector('.permit-group-count');
            let visibleCount = 0;
            cards.forEach(function(card){
                const text = card.dataset.search;
                if (keyword === '' || text.includes(keyword)) {
                    card.style.display = '';
                    visibleCount++;
                    totalVisible++;
                } else {
                    card.style.display = 'none';
                }
            });
            counter.textContent = visibleCount;
            group.style.display = visibleCount ? '' : 'none';
        });
        document.getElementById('permitNoResults').style.display = totalVisible ? 'none' : 'block';
    }
    function pilihPermit(kod) {
        document.querySelectorAll('#permitGrid .permit-type-card').forEach(card => {
            card.classList.remove('selected');
        });
        const selected = document.getElementById('permit_' + kod);
        if (selected) {
            selected.classList.add('selected');
            const radio = selected.querySelector('.permit-radio');
            if (radio) {
                radio.checked = true;
            }
            selected.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
        document.getElementById('btnStep0Next').disabled = false;
    }
    @if(!empty($ptid))
        document.getElementById('permit_{{ $ptid }}').click();
    @endif
</script>
<link href="{{ asset('coreui/css/style.css') }}" rel="stylesheet">
<script src="{{ asset('coreui/vendors/@coreui/coreui-pro/js/coreui.bundle.min.js') }}"></script>
<script>
    // checking esim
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
