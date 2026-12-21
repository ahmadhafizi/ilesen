@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    @if(!empty($title))
    <div class="col-12 col-md-6 mb-3 d-flex align-items-center">
        <h4 class="mb-0">{{ $title }}</h4>
    </div>
    @endif
    @if(!empty($filters))
    <div class="col-12 col-md-6 {{ empty($title) ? 'offset-md-6' : '' }} mb-3">
        <select class="form-select w-100" onChange="window.location.href=this.value">
            <option value="{{ $filter_url }}">{{ $filter_label }}</option>
            @foreach($filters as $value => $label)
            <option value="{{ $filter_url . '?' . $filter_param . '=' . $value }}" {{ (string) $filter_value === (string) $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    @endif
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Jumlah Pembaharuan Dilakukan</h5>
                <h3>{{ $ttl_renew_success }}</h3>
                @if(!empty($breakdown))
                <div class="d-flex justify-content-center gap-3">
                    @foreach($breakdown as $label => $count)
                    <span>{{ $label }}: <b>{{ $count }}</b></span>
                    @endforeach
                </div>
                @endif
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
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Pembaharuan Harian</h5>
                <canvas id="bc_daily_renews"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Pembaharuan Bulanan</h5>
                <canvas id="bc_monthy_renews"></canvas>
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
    barChart1 = new Chart(document.getElementById('bc_daily_renews'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_daily_renew_index !!}],
            datasets : [
                {
                    label: 'Permohonan',
                    backgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    borderColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBackgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_daily_renew_total !!}],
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
    barChart1 = new Chart(document.getElementById('bc_monthy_renews'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_monthly_renew_index !!}],
            datasets : [
                {
                    label: 'Permohonan',
                    backgroundColor : ["#83eae8"],
                    borderColor : ["#83eae8"],
                    pointBackgroundColor : ["#83eae8"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_monthly_renew_total !!}],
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
