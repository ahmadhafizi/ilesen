@extends('layouts.app')

@push('styles')
<style>
    .semakan-item .card-header {
        height: 6px;
        padding: 0;
    }
    .semakan-item dt {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.85rem !important;
    }
    .semakan-item dd {
        margin-bottom: 0.6rem;
    }
    .semakan-receipt {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.55rem 0.75rem;
        border: 1px solid #e3e6f0;
        border-radius: 10px;
        text-decoration: none;
        color: inherit;
        background: #fff;
    }
    .semakan-receipt:hover {
        border-color: #0d6efd;
        background: #f3f7ff;
    }
    .semakan-receipt small {
        color: #6c757d;
        font-size: 0.8rem !important;
    }
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <div class="row mb-3">
        <div class="col-12 col-lg-8 offset-lg-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body d-flex align-items-center">
                    <a href="{{ url('/') }}" class="btn btn-primary text-nowrap me-3"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a>
                    <h5 class="fw-bold mb-0">Semakan Lesen &amp; Permit</h5>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <p class="mb-3">Masukkan No. Kad Pengenalan pemilik, No. SSM, atau kedua-duanya untuk melihat lesen, permit dan resit anda.</p>
                    @if($errors->any())
                    <div class="alert alert-danger py-2">
                        @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif
                    <form method="POST" action="{{ url('semakan/lesen') }}" data-loading-text="Sedang menyemak...">
                        @csrf
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label fw-bold" for="ic_no">No. Kad Pengenalan</label>
                                <input type="text" class="form-control" id="ic_no" name="ic_no" value="{{ old('ic_no') }}" inputmode="numeric" maxlength="14" placeholder="Contoh: 900101011234" autocomplete="off">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label fw-bold" for="ssm_no">No. SSM</label>
                                <input type="text" class="form-control" id="ssm_no" name="ssm_no" value="{{ old('ssm_no') }}" maxlength="40" placeholder="Contoh: 202001012345 atau 123456-A" autocomplete="off">
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="btn-submit"><i class="fa-solid fa-magnifying-glass me-2"></i>Semak</button>
                        </div>
                    </form>
                </div>
            </div>

            @if(!empty($searched))
                @if($licenses->isEmpty() && $permits->isEmpty())
                <div class="card mb-3">
                    <div class="card-body text-center py-4">
                        <i class="fa-solid fa-folder-open fa-2x text-secondary mb-3"></i>
                        <h6 class="fw-bold">Tiada rekod dijumpai</h6>
                        <p class="mb-0">Tiada lesen atau permit untuk maklumat yang dimasukkan. Sila semak semula nombor yang dimasukkan.</p>
                    </div>
                </div>
                @else
                <p class="fw-bold mb-3">{{ $licenses->count() }} lesen dan {{ $permits->count() }} permit dijumpai.</p>
                @endif

                @foreach([['Lesen Perniagaan', $licenses, 'Lihat Lesen', 'bg-primary'], ['Permit Penjaja', $permits, 'Lihat Permit', 'bg-success']] as [$heading, $items, $certificateLabel, $color])
                    @if($items->isNotEmpty())
                    <h5 class="fw-bold mt-4 mb-3">{{ $heading }}</h5>
                    @foreach($items as $item)
                    <div class="card semakan-item shadow-sm mb-3">
                        <div class="card-header {{ $item->status == 'aktif' ? $color : 'bg-secondary' }}"></div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ strtoupper($item->name ?: '-') }}</h6>
                                    <small class="text-muted">{{ $item->type }}</small>
                                </div>
                                @if($item->status == 'dibatalkan')
                                <span class="badge bg-danger text-white">Dibatalkan</span>
                                @elseif($item->status == 'tamat')
                                <span class="badge bg-warning text-dark">Tamat</span>
                                @else
                                <span class="badge bg-success text-white">Aktif</span>
                                @endif
                            </div>
                            <dl class="row mb-2">
                                <dt class="col-12 col-md-3">No. Rujukan</dt>
                                <dd class="col-12 col-md-9">{{ $item->ref_no }}</dd>
                                @if($item->ssm_no)
                                <dt class="col-12 col-md-3">No. SSM</dt>
                                <dd class="col-12 col-md-9">{{ $item->ssm_no }}</dd>
                                @endif
                                @if($item->owner)
                                <dt class="col-12 col-md-3">Pemilik</dt>
                                <dd class="col-12 col-md-9">{{ strtoupper($item->owner) }}</dd>
                                @endif
                                @if($item->validity && !$item->terminated)
                                <dt class="col-12 col-md-3">Tempoh</dt>
                                <dd class="col-12 col-md-9">{{ $item->validity }}</dd>
                                @endif
                                <dt class="col-12 col-md-3">Alamat</dt>
                                <dd class="col-12 col-md-9">{{ $item->address ?: '-' }}</dd>
                            </dl>
                            @if($item->certificate)
                            <div class="d-grid d-md-block mb-3">
                                <a href="{{ $item->certificate }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fa-solid fa-file-pdf me-2"></i>{{ $certificateLabel }}</a>
                            </div>
                            @endif
                            @if($item->receipts->isNotEmpty())
                            <div class="fw-bold mb-2">Resit</div>
                            <div class="d-grid gap-2">
                                @foreach($item->receipts as $receipt)
                                <a href="{{ $receipt->url }}" target="_blank" rel="noopener" class="semakan-receipt">
                                    <span>
                                        <i class="fa-solid fa-receipt me-2"></i><b>{{ $receipt->label }}</b>
                                        <br><small>{{ $receipt->ref_no }} · <span class="text-nowrap">{{ $receipt->date }}</span></small>
                                    </span>
                                    <span class="fw-bold text-nowrap">RM{{ $receipt->amount }}</span>
                                </a>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    @endif
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
