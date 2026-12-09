@extends('layouts.master')

@push('styles')
<style>
    * {
        font-size: 100% !important;
    }
</style>
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-5">
                <h5 class="fw-bold text-primary">Maklumat Pindaan Lesen Perniagaan</h5>
                <br>
                <h5 class="text-primary">{{ $application->name }}</h5>
                <h5 class="text-primary">{{ $application->ssm_no }}</h5>
                <br>
                <table class="table table-striped table-borderless">
                    <thead>
                        <tr class="table-primary" style="--cui-table-bg: #5046e5 !important; --cui-table-color: white !important">
                            <td>Maklumat</td>
                            <td>Sebelum</td>
                            <td>Selepas</td>
                            <td class="text-end">Harga (RM)</td>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $type = [
                                'company' => 'Syarikat Perniagaan',
                                'ownership' => 'Pemilik / Wakil',
                                'activity' => 'Aktiviti',
                                'store_sign' => 'Papan Tanda',
                                'charge' => 'Caj Fi Pemprosesan',
                            ];
                        @endphp
                        @foreach($amendment_items as $amendment_item)
                            @php
                                if ($amendment_item->type == 'activity') {
                                    $amendment_datas = [];
                                    $old_datas = [];
                                    $licenses = json_decode($amendment_item['data'], true);
                                    $licenses = json_decode($licenses, true);
                                    foreach($licenses as $license) {
                                        $activity_desc = $license['activity_desc'];
                                        foreach ($license['activity'] as $activity) {
                                            if (!empty($activity['size'])) {
                                                $activity_name = $activity['activity'];
                                                $size          = (int) $activity['size'];
                                                if ($activity_name == 'PEJABAT URUSAN') {
                                                    $license_find = App\Models\License::where('activity_desc', $activity_name);
                                                } else {
                                                    $license_find = App\Models\License::where('activity_desc', $activity_desc);
                                                }
                                                if ($activity_name != 'MENIAGA' && $activity_name != 'PEJABAT URUSAN') {
                                                    $license_find = $license_find->where('activity', $activity_name);
                                                }
                                                $license_find = $license_find->where('min_size', '<=', $size)->where('max_size', '>=', $size);
                                                $license_find = $license_find->first();

                                                $description1 = '';
                                                $description1 .= $license_find->activity_desc;
                                                if (!empty($license_find->activity)) {
                                                    $description1 .= ' (' . $license_find->activity . ')';
                                                }
                                                if (!empty($license_find->size)) {
                                                    $description1 .= ' (' . $license_find->size . ')';
                                                }

                                                array_push($amendment_datas, $description1);
                                            }
                                        }
                                    }
                                } elseif ($amendment_item->type == 'store_sign') {
                                    $amendment_datas = [];
                                    $old_datas = [];
                                    $store_signs = json_decode($amendment_item['data'], true);
                                    $store_signs = json_decode($store_signs, true);
                                    foreach ($store_signs as $store_sign) {
                                        $description2 = '';
                                        $description2 .= 'IKLAN PAPAN TANDA ' . $store_sign['size'] . ' M2';
                                        if (!empty($store_sign['double_side'])) {
                                            $description2 .= ' DUA MUKA';
                                        }
                                        if (!empty($store_sign['description'])) {
                                            $description2 .= ' (' . $store_sign['description'] . ')';
                                        }
                                        array_push($amendment_datas, $description2);
                                    }
                                } elseif ($amendment_item->type == 'charge') {
                                    $amendment_datas = [];
                                    $old_datas = [];
                                } else {
                                    $amendment_datas = json_decode($amendment_item['data'], true);
                                    $old_datas = json_decode($amendment_item['old_data'], true);
                                }
                            @endphp
                            <tr>
                                <td>{{ $type[$amendment_item->type] }}</td>
                                <td>
                                    @foreach($old_datas as $value)
                                        {{ $value }} <br><br>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($amendment_datas as $value)
                                        {{ $value }} <br><br>
                                    @endforeach
                                </td>
                                <td class="text-end">{{ $amendment_item->total_price }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-success">
                            <td></td>
                            <td class="text-end fw-bold" colspan=2>JUMLAH</td>
                            <td class="text-end fw-bold">{{ $amendment->total_price }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
</script>
@endpush
