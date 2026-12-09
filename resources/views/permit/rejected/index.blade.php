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
<div class="pemohon-card-area">
    <div class="pemohon-card">
        <div id="step0" class="step-panel active">
            <div class="pemohon-card-header">
                <h2><i class="fas fa-th-list" style="color:#5A4BEA;margin-right:8px;"></i>Sebab permohonan ditolak</h2>
            </div>
            <div class="pemohon-card-body">
                <div id="selectedPermitBadge" class="mb-2">
                    <div style="background:#F0EEFF;border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:10px;margin-bottom:0.5rem;border:1.5px solid #C5BFF7;">
                        <div style="width:36px;height:36px;border-radius:8px;background:#5A4BEA;color:white;font-size:0.65rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $permit_type->code }}</div>
                        <div>
                            <div style="font-size:0.78rem;color:#9494A8;font-weight:600;">Permit Dipilih</div>
                            <div style="font-size:0.92rem;font-weight:700;color:#2E2E3A">{{ $permit_type->name }}</div>
                        </div>
                        <span class="badge ${p.approval_type === 'auto' ? 'badge-green' : 'badge-blue'}" style="margin-left:auto;">🔍 Pegawai MPS</span>
                    </div>
                </div>
                <div class="akujanji-box">
                    <div class="akujanji-text">
                        Hello {{ $hawker->name }},
                        <br>
                        {{ @$permit->name }} {{ @$permit->ssm_no }}
                        <br>
                        {{ strtoupper(@$address->street .' '. @$address->district  .' '. @$address->city  .' '. @$address->postcode) }}
                    </div>
                </div>
                <div class="akujanji-box">
                    <div class="akujanji-title">Sebab permohonan anda ditolak:</div>
                    <div class="akujanji-text">
                        {!! nl2br(@$permit->reject_remark) !!}
                    </div>
                </div>
                <div class="akujanji-box">
                    <div class="akujanji-title">
                        Terima Kasih
                        <br>
                        Majlis Perbandaran Selayang
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
