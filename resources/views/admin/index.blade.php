@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Jumlah Lesen Dikeluarkan</h5>
                <h3>{{ $ttl_application_success }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Hasil Diterima</h5>
                <h3>RM{{ number_format($ttl_payment_success, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Zon Gombak</h5>
                <h3>{{ $zone1 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Zon Selayang</h5>
                <h3>{{ $zone2 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Zon Kepong</h5>
                <h3>{{ $zone3 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Zon Rawang</h5>
                <h3>{{ $zone4 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Permohonan Harian</h5>
                <canvas id="bc_daily_applications"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Permohonan Bulanan</h5>
                <canvas id="bc_monthy_applications"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Pembayaran Harian</h5>
                <canvas id="bc_daily_payments"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Pembayaran Bulanan</h5>
                <canvas id="bc_monthy_payments"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    barChart1 = new Chart(document.getElementById('bc_daily_applications'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_daily_application_index !!}],
            datasets : [
                {
                    label: 'Permohonan',
                    backgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    borderColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBackgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_daily_application_total !!}],
                },
            ]
        },
        options: {
            plugins: {
                legend: {
                    display: false,
                },
            },
            scales: {
                x: {
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    grid: {
                        display: false
                    }
                },
            },
            datasets: {
                bar: {
                    barThickness: 20, // Adjust thickness
                },
            },
        },
    });
    barChart1 = new Chart(document.getElementById('bc_monthy_applications'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_monthly_application_index !!}],
            datasets : [
                {
                    label: 'Permohonan',
                    backgroundColor : ["#83eae8"],
                    borderColor : ["#83eae8"],
                    pointBackgroundColor : ["#83eae8"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_monthly_application_total !!}],
                },
            ]
        },
        options: {
            plugins: {
                legend: {
                    display: false,
                },
            },
            scales: {
                x: {
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    grid: {
                        display: false
                    }
                },
            },
            datasets: {
                bar: {
                    barThickness: 20, // Adjust thickness
                },
            },
        },
    });
    barChart1 = new Chart(document.getElementById('bc_daily_payments'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_daily_payment_index !!}],
            datasets : [
                {
                    label: 'RM',
                    backgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    borderColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBackgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_daily_payment_total !!}],
                },
            ]
        },
        options: {
            plugins: {
                legend: {
                    display: false,
                },
            },
            scales: {
                x: {
                    ticks: {
                        precision: 2
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    grid: {
                        display: false
                    }
                },
            },
            datasets: {
                bar: {
                    barThickness: 20, // Adjust thickness
                },
            },
        },
    });
    barChart1 = new Chart(document.getElementById('bc_monthy_payments'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_monthly_payment_index !!}],
            datasets : [
                {
                    label: 'RM',
                    backgroundColor : ["#83eae8"],
                    borderColor : ["#83eae8"],
                    pointBackgroundColor : ["#83eae8"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_monthly_payment_total !!}],
                },
            ]
        },
        options: {
            plugins: {
                legend: {
                    display: false,
                },
            },
            scales: {
                x: {
                    ticks: {
                        precision: 2
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    grid: {
                        display: false
                    }
                },
            },
            datasets: {
                bar: {
                    barThickness: 20, // Adjust thickness
                },
            },
        },
    });
</script>
@endpush
