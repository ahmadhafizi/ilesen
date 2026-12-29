@extends('layouts.master')

@section('content')
@php
    $sent     = $payment->mps_status == 'success';
    $sections = [
        'Maklumat Bayaran' => [
            'No Rujukan'     => $payment->ref_no,
            'Jenis Bayaran'  => $type,
            'Jumlah'         => 'RM ' . number_format($payment->amount, 2),
            'Tarikh Bayaran' => $date,
            'Kaedah Bayaran' => $channel,
            'Bank'           => $payment->buyer_bank_name,
            'ID Transaksi'   => $payment->transaction_id,
            'Status Bank'    => $payment->status_description ?: 'Berjaya',
        ],
        'Maklumat Pembayar' => array_merge([
            'Nama'                         => $payer['name'],
            'Syarikat'                     => $payer['company'],
            'No SSM'                       => $payer['ssm_no'],
            'No Rujukan ' . $payer['label'] => $payer['ref_no'],
        ], $payer['extra']),
        'Penghantaran ke MPS' => [
            'No Akaun ' . $payer['label'] => $payer['account_no'],
            'No Resit'                   => $payment->mps_noresit,
            'Mesej MPS'                  => $payment->mps_message,
        ],
    ];
@endphp
<div class="row mb-3">
    <div class="col-12 mb-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Maklumat Bayaran {{ $payment->ref_no }}</h5>
        <div class="d-flex gap-2">
            @if(!$sent)
            <button type="button" class="btn btn-success text-white btn-send-mps" data-url="{{ url('kewangan/bayaran/' . $payment->id . '/hantar') }}" data-ref="{{ $payment->ref_no }}" data-amount="{{ number_format($payment->amount, 2) }}">Hantar ke MPS</button>
            @endif
            <a class="btn btn-secondary text-white" href="{{ url('kewangan/home') }}" onclick="if (document.referrer.indexOf('{{ url('kewangan/home') }}') === 0) { history.back(); return false; }">Kembali</a>
        </div>
    </div>
    @foreach($sections as $title => $rows)
    <div class="col-12 {{ $loop->last ? '' : 'col-lg-6' }} mb-3">
        <div class="card shadow h-100">
            <div class="card-body">
                <h6 class="mb-3">{{ $title }}</h6>
                <table class="table table-borderless mb-0">
                    @if($loop->last)
                    <tr>
                        <th class="ps-0" style="width: 40%" scope="row">Status</th>
                        <td><span class="badge {{ $sent ? 'bg-success text-white' : 'bg-warning text-dark' }}">{{ $sent ? 'Sudah Dihantar' : 'Belum Dihantar' }}</span></td>
                    </tr>
                    @endif
                    @foreach($rows as $label => $value)
                    <tr>
                        <th class="ps-0" style="width: 40%" scope="row">{{ $label }}</th>
                        <td class="text-break">{{ $value ?: '-' }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    @endforeach
    @if($cagaran)
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body">
                <h6 class="mb-3">Pecahan Bayaran</h6>
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="ps-0" style="width: 40%" scope="row">Bayaran Permit</th>
                        <td>RM {{ number_format($payment->amount - $cagaran->charge_cagaran, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="ps-0" scope="row">Cagaran</th>
                        <td>RM {{ number_format($cagaran->charge_cagaran, 2) }}
                            <span class="badge {{ $cagaran->cagaran_mps_status == 'success' ? 'bg-success text-white' : 'bg-warning text-dark' }}">{{ $cagaran->cagaran_mps_status == 'success' ? 'Sudah Dihantar' : 'Belum Dihantar' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th class="ps-0" scope="row">No Akaun Cagaran</th>
                        <td>{{ $cagaran->cagaran_account_no ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
@include('kewangan.send')
@endpush
