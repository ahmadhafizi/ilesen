@extends('layouts.master')

@push('styles')
<style>
    .bg-ungu {
        background: linear-gradient(
            to right,
            rgba(235, 220, 255, 0.9),
            rgba(225, 205, 255, 0.9),
            rgba(215, 190, 255, 0.9)
        );
        color: #5a4a7a;
    }
    .bg-biru {
        background: linear-gradient(
            to right,
            rgb(205, 220, 249, 0.8),
            rgb(227, 236, 251, 0.8),
            rgb(234, 241, 251, 0.8)
        );
        color: #00008B;
    }
    .bg-hijau {
        background: linear-gradient(
            to right,
            rgb(197, 228, 230, 0.8),
            rgb(196, 229, 228, 0.8),
            rgb(207, 238, 231, 0.8)
        );
        color: #006400;
    }
    .bg-oren {
        background: linear-gradient(
            to right,
            rgb(252, 225, 214, 0.8),
            rgb(251, 229, 216, 0.8),
            rgb(253, 233, 222, 0.8)
        );
        color: #CC5500;
    }
    .bg-hijau1 {
        background: linear-gradient(
            to right,
            rgba(220, 245, 220, 0.9),
            rgba(200, 235, 200, 0.9),
            rgba(180, 225, 180, 0.9)
        );
        color: #2e7d32;
    }

    .bg-kuning1 {
        background: linear-gradient(
            to right,
            rgba(255, 248, 210, 0.9),
            rgba(255, 241, 180, 0.9),
            rgba(255, 233, 150, 0.9)
        );
        color: #b26a00;
    }

    .bg-merah1 {
        background: linear-gradient(
            to right,
            rgba(255, 225, 225, 0.9),
            rgba(255, 205, 205, 0.9),
            rgba(255, 185, 185, 0.9)
        );
        color: #c62828;
    }
</style>
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 text-center">
        <h5>KESELURUHAN</h5>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diterima</h5>
                <h3>{{ $total_new }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Dijadual</h5>
                <h3>{{ $total_scheduled }}</h3>
            </div>
        </div>
    </div>
    @php $total_zone = $total_new + $total_scheduled + $total_audited + $total_completed; @endphp
    @php $percent_audited = ($total_audited/$total_zone)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diaudit</h5>
                <h3>{{ $total_audited }} <span style="font-size: 50%">({{ number_format($percent_audited, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_completed = ($total_completed/$total_zone)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Selesai</h5>
                <h3>{{ $total_completed }} <span style="font-size: 50%">({{ number_format($percent_completed, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_terminated = ($total_terminated/$total_zone)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Lesen Digantung</h5>
                <h3>{{ $total_terminated }} <span style="font-size: 50%">({{ number_format($percent_terminated, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    <div class="col-12 text-center">
        <h5>PEMATUHAN DITERIMA</h5>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-hijau1">
            <div class="card-body text-center mx-2">
                <h5>< 30 hari</h5>
                <h3>{{ $total_green }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-kuning1">
            <div class="card-body text-center mx-2">
                <h5>30 - 45 hari</h5>
                <h3>{{ $total_yellow }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-merah1">
            <div class="card-body text-center mx-2">
                <h5>> 45 hari</h5>
                <h3>{{ $total_red }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 text-center">
        <h5>ZON GOMBAK</h5>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-biru">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diterima</h5>
                <h3>{{ $total_new_1 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-biru">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Dijadual</h5>
                <h3>{{ $total_scheduled_1 }}</h3>
            </div>
        </div>
    </div>
    @php $total_zone_1 = $total_new_1 + $total_scheduled_1 + $total_audited_1 + $total_completed_1; @endphp
    @php $percent_audited_1 = ($total_audited_1/$total_zone_1)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-biru">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diaudit</h5>
                <h3>{{ $total_audited_1 }} <span style="font-size: 50%">({{ number_format($percent_audited_1, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_completed_1 = ($total_completed_1/$total_zone_1)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-biru">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Selesai</h5>
                <h3>{{ $total_completed_1 }} <span style="font-size: 50%">({{ number_format($percent_completed_1, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_terminated_1 = ($total_terminated_1/$total_zone_1)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-biru">
            <div class="card-body text-center mx-2">
                <h5>Lesen Digantung</h5>
                <h3>{{ $total_terminated_1 }} <span style="font-size: 50%">({{ number_format($percent_terminated_1, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    <div class="col-12 text-center">
        <h5>ZON SELAYANG</h5>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-hijau">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diterima</h5>
                <h3>{{ $total_new_2 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-hijau">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Dijadual</h5>
                <h3>{{ $total_scheduled_2 }}</h3>
            </div>
        </div>
    </div>
    @php $total_zone_2 = $total_new_2 + $total_scheduled_2 + $total_audited_2 + $total_completed_2; @endphp
    @php $percent_audited_2 = ($total_audited_2/$total_zone_2)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-hijau">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diaudit</h5>
                <h3>{{ $total_audited_2 }} <span style="font-size: 50%">({{ number_format($percent_audited_2, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_completed_2 = ($total_completed_2/$total_zone_2)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-hijau">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Selesai</h5>
                <h3>{{ $total_completed_2 }} <span style="font-size: 50%">({{ number_format($percent_completed_2, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_terminated_2 = ($total_terminated_2/$total_zone_2)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-hijau">
            <div class="card-body text-center mx-2">
                <h5>Lesen Digantung</h5>
                <h3>{{ $total_terminated_2 }} <span style="font-size: 50%">({{ number_format($percent_terminated_2, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    <div class="col-12 text-center">
        <h5>ZON KEPONG</h5>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-ungu">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diterima</h5>
                <h3>{{ $total_new_3 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-ungu">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Dijadual</h5>
                <h3>{{ $total_scheduled_3 }}</h3>
            </div>
        </div>
    </div>
    @php $total_zone_3 = $total_new_3 + $total_scheduled_3 + $total_audited_3 + $total_completed_3; @endphp
    @php $percent_audited_3 = ($total_audited_3/$total_zone_3)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-ungu">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diaudit</h5>
                <h3>{{ $total_audited_3 }} <span style="font-size: 50%">({{ number_format($percent_audited_3, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_completed_3 = ($total_completed_3/$total_zone_3)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-ungu">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Selesai</h5>
                <h3>{{ $total_completed_3 }} <span style="font-size: 50%">({{ number_format($percent_completed_3, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_terminated_3 = ($total_terminated_3/$total_zone_3)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-ungu">
            <div class="card-body text-center mx-2">
                <h5>Lesen Digantung</h5>
                <h3>{{ $total_terminated_3 }} <span style="font-size: 50%">({{ number_format($percent_terminated_3, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    <div class="col-12 text-center">
        <h5>ZON RAWANG</h5>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-oren">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diterima</h5>
                <h3>{{ $total_new_4 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-oren">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Dijadual</h5>
                <h3>{{ $total_scheduled_4 }}</h3>
            </div>
        </div>
    </div>
    @php $total_zone_4 = $total_new_4 + $total_scheduled_4 + $total_audited_4 + $total_completed_4; @endphp
    @php $percent_audited_4 = ($total_audited_4/$total_zone_4)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-oren">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diaudit</h5>
                <h3>{{ $total_audited_4 }} <span style="font-size: 50%">({{ number_format($percent_audited_4, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_completed_4 = ($total_completed_4/$total_zone_4)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-oren">
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Selesai</h5>
                <h3>{{ $total_completed_4 }} <span style="font-size: 50%">({{ number_format($percent_completed_4, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
    @php $percent_terminated_4 = ($total_terminated_4/$total_zone_4)*100; @endphp
    <div class="col-12 col-md mb-3">
        <div class="card shadow bg-oren">
            <div class="card-body text-center mx-2">
                <h5>Lesen Digantung</h5>
                <h3>{{ $total_terminated_4 }} <span style="font-size: 50%">({{ number_format($percent_terminated_4, 1) }}%)</span></h3>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
