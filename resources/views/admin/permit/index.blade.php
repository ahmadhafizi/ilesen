@extends('layouts.master')

@push('styles')
<style>
    .small-info {
        font-size: 50%;
        color: grey;
    }
</style>
@endpush

@section('content')
<div class="row mb-3 overflow-auto">
    <div class="col-12 col-md-6 offset-md-6 mb-3">
        <select class="form-select w-100 shadow" onChange="window.location.href=this.value">
            <option value="{{ url('admin/permit') }}">Semua Permit</option>
            @foreach($permit_types as $permit_type)
            <option value="{{ url('admin/permit') .'?permit_type_id='.$permit_type->id }}" {{ (!empty(Request::get('permit_type_id'))&&Request::get('permit_type_id')==$permit_type->id) ? 'selected' : '' }}>{{ $permit_type->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow text-success fw-bold">
            <div class="card-body text-center mx-2">
                <h5>Hasil Diterima</h5>
                <h3>RM{{ number_format($ttl_payment_success, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Hasil Diterima <span class="small-info">({{ $ttl_permit_processing }} Diproses + {{ $ttl_permit_rejected }} Gagal)</span></h5>
                <h3>RM{{ number_format($ttl_payment_processing, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h6>Jumlah Permohonan Diterima</h6>
                <h3>{{ $ttl_permit_all }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h6>Jumlah Sedang Diproses</h6>
                <h3>{{ $ttl_permit_processing }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow text-success fw-bold">
            <div class="card-body text-center mx-2">
                <h6>Jumlah Permohonan Lulus</h6>
                <h3>{{ $ttl_permit_success }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h6>Jumlah Permohonan Gagal</h6>
                <h3>{{ $ttl_permit_rejected }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Permohonan Permit Penjaja Harian</h5>
                <canvas id="bc_daily_permits"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 mb-3">
        <div class="card shadow">
            <div class="card-body text-center mx-2">
                <h5>Graf Permohonan Permit Penjaja Bulanan</h5>
                <canvas id="bc_monthy_permits"></canvas>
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
    <div class="col-12 col-md-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2 overflow-auto">
                <div class="row">
                    <div class="col-12 col-md-4 offset-md-8">
                        <input type="text" id="daterange" class="form-control mb-3" placeholder="Enter date to filter" value="{{ @$daterange }}">
                    </div>
                </div>
                <table id="permit_type_table" class="table table-striped table-borderless">
                    <thead class="table-dark"></thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
    barChart1 = new Chart(document.getElementById('bc_daily_permits'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_daily_permit_index !!}],
            datasets : [
                {
                    label: 'Permohonan',
                    backgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    borderColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBackgroundColor : ["#FFADAD","#FFB5A7","#FFD6A5","#FFE5A5","#FDFFB6","#E2F4B6","#CAFFBF","#B4F8C8","#9BF6FF","#A0E7FF","#A0C4FF","#B1AFFF","#BDB2FF","#D0BFFF","#FFC6FF","#FFAFE5"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_daily_permit_total !!}],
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
    barChart1 = new Chart(document.getElementById('bc_monthy_permits'), {
        type: 'bar',
        data: {
            labels : [{!! $bc_monthly_permit_index !!}],
            datasets : [
                {
                    label: 'Permohonan',
                    backgroundColor : ["#83eae8"],
                    borderColor : ["#83eae8"],
                    pointBackgroundColor : ["#83eae8"],
                    pointBorderColor : '#fff',
                    data : [{!! $bc_monthly_permit_total !!}],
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
    $(document).ready(function(){
        var myTable = $('#permit_type_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/admin/permit_type/data") }}',
                data: function (data) {
                    data.daterange = $('#daterange').val();
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                { sTitle: 'Permit', data: 'name' },
                { sTitle: 'Jumlah Diterima', data: 'all', className: 'text-center' },
                { sTitle: 'Sedang Diproses', data: 'processing', className: 'text-center' },
                { sTitle: 'Lulus', data: 'success', className: 'text-center' },
                { sTitle: 'Gagal', data: 'rejected', className: 'text-center' },
            ],
        });
        $('#daterange').daterangepicker({
            "autoApply": false,
            "autoUpdateInput": false,
            "drops": "up",
            "locale": {
                "format": "YYYY-MM-DD",
                "separator": " - ",
                "applyLabel": "Apply",
                "cancelLabel": "Cancel",
                "fromLabel": "From",
                "toLabel": "To",
                "customRangeLabel": "Custom",
                "weekLabel": "W",
                "daysOfWeek": [
                    "Su",
                    "Mo",
                    "Tu",
                    "We",
                    "Th",
                    "Fr",
                    "Sa"
                ],
                "monthNames": [
                    "January",
                    "February",
                    "March",
                    "April",
                    "May",
                    "June",
                    "July",
                    "August",
                    "September",
                    "October",
                    "November",
                    "December"
                ],
                "firstDay": 1
            },
        }, function(start, end, label) {

        });

        $('#daterange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
            $('#permit_type_table').DataTable().ajax.reload();
        });
        $('#daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            $('#permit_type_table').DataTable().ajax.reload();
        });
    });
</script>
@endpush
