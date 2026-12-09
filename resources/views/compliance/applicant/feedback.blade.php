@extends('layouts.app')

@push('styles')
@endpush

@section('content')
@if(!empty($compliance_no))
<form class="row mb-3" action="{{ url('pematuhan/requestor') . '/' . $compliance->id . '/' . $compliance_no .'/feedback/store' }}" method="post">
    @csrf
    <div class="col-12 col-md-8 offset-md-2 my-3 ">
        <div class="card shadow mx-2">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                @if ($compliance_no == 1)
                    <p class="fw-bold">B1. Risiko Kesihatan Awam: </p>
                    @if (!empty($compliance->risk1_remark))
                        <p><b>Maklumbalas</b>: {!! nl2br(e($compliance->risk1_remark)) !!}</p>
                    @endif
                    <ul>
                    @php $risk1_array = json_decode($compliance->risk1_array); @endphp
                    @foreach($risk1_array as $risk1_id)
                        @php $compliance_risk1 = App\Models\ComplianceRisk::find($risk1_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk1->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk1->section . ' - ' . $compliance_risk1->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if ($compliance_no == 2)
                    <p class="fw-bold">B2. Risiko Kebakaran: </p>
                    @if (!empty($compliance->risk2_remark))
                        <p><b>Maklumbalas</b>: {!! nl2br(e($compliance->risk2_remark)) !!}</p>
                    @endif
                    <ul>
                    @php $risk2_array = json_decode($compliance->risk2_array); @endphp
                    @foreach($risk2_array as $risk2_id)
                        @php $compliance_risk2 = App\Models\ComplianceRisk::find($risk2_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk2->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk2->section . ' - ' . $compliance_risk2->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if ($compliance_no == 3)
                    <p class="fw-bold">B3. Risiko Keselamatan Premis: </p>
                    @if (!empty($compliance->risk3_remark))
                        <p><b>Maklumbalas</b>: {!! nl2br(e($compliance->risk3_remark)) !!}</p>
                    @endif
                    <ul>
                    @php $risk3_array = json_decode($compliance->risk3_array); @endphp
                    @foreach($risk3_array as $risk3_id)
                        @php $compliance_risk3 = App\Models\ComplianceRisk::find($risk3_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk3->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk3->section . ' - ' . $compliance_risk3->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if ($compliance_no == 4)
                    <p class="fw-bold">B4. Risiko Pematuhan Lesen: </p>
                    @if (!empty($compliance->risk4_remark))
                        <p><b>Maklumbalas</b>: {!! nl2br(e($compliance->risk4_remark)) !!}</p>
                    @endif
                    <ul>
                    @php $risk4_array = json_decode($compliance->risk4_array); @endphp
                    @foreach($risk4_array as $risk4_id)
                        @php $compliance_risk4 = App\Models\ComplianceRisk::find($risk4_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk4->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk4->section . ' - ' . $compliance_risk4->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if ($compliance_no == 5)
                    <p class="fw-bold">B5. Risiko Operasi Dan Sejarah: </p>
                    @if (!empty($compliance->risk5_remark))
                        <p><b>Maklumbalas</b>: {!! nl2br(e($compliance->risk5_remark)) !!}</p>
                    @endif
                    <ul>
                    @php $risk5_array = json_decode($compliance->risk5_array); @endphp
                    @foreach($risk5_array as $risk5_id)
                        @php $compliance_risk5 = App\Models\ComplianceRisk::find($risk5_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk5->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk5->section . ' - ' . $compliance_risk5->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                <hr>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Catatan</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="risk_remark" rows="5" placeholder="Sila ambil gambar sebagai bukti bahawa anda telah melaksanakan tindakan pembetulan seperti yang diarahkan oleh pegawai..."></textarea>
                    </div>
                </div>
                <hr>
                <video id="video" autoplay playsinline style="width:100%"></video>
                <canvas id="canvas" class="d-none"></canvas>
                <div class="d-grid gap-2 mt-2">
                    <button type="button" id="capture" class="btn btn-success text-white">
                        Tangkap Gambar
                    </button>
                </div>
                <hr>
                <h5 class="fw-bold">Senarai Gambar <small class="text-muted">(Maksimum 10 gambar)</small></h5>
                <div id="image-list" class="row"></div>
                <hr>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" id="btn-submit" type="submit">
                        Seterusnya
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@else
<form class="row mb-3" action="{{ url('pematuhan/requestor') . '/' . $compliance->id . '/6/feedback/store' }}" method="post">
    @csrf
    <div class="col-12 col-md-8 offset-md-2 my-3 ">
        <div class="card shadow mx-2">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <p class="fw-bold">B1. Risiko Kesihatan Awam: </p>
                @if ($compliance->risk1_score > 0)
                    <ul>
                    @php $risk1_array = json_decode($compliance->risk1_array); @endphp
                    @foreach($risk1_array as $risk1_id)
                        @php $compliance_risk1 = App\Models\ComplianceRisk::find($risk1_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk1->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk1->section . ' - ' . $compliance_risk1->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if (!empty($compliance_feedback->risk1_remark))
                    <p><b>Maklumbalas</b>: {!! nl2br(e($compliance_feedback->risk1_remark)) !!}</p>
                @endif
                @if(!empty($risk1_images))
                <div class="row">
                    @foreach($risk1_images as $risk1_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk1_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B2. Risiko Kebakaran: </p>
                @if ($compliance->risk2_score > 0)
                    <ul>
                    @php $risk2_array = json_decode($compliance->risk2_array); @endphp
                    @foreach($risk2_array as $risk2_id)
                        @php $compliance_risk2 = App\Models\ComplianceRisk::find($risk2_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk2->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk2->section . ' - ' . $compliance_risk2->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if (!empty($compliance_feedback->risk2_remark))
                    <p><b>Maklumbalas</b>: {!! nl2br(e($compliance_feedback->risk2_remark)) !!}</p>
                @endif
                @if(!empty($risk2_images))
                <div class="row">
                    @foreach($risk2_images as $risk2_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk2_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B3. Risiko Keselamatan Premis: </p>
                @if ($compliance->risk3_score > 0)
                    <ul>
                    @php $risk3_array = json_decode($compliance->risk3_array); @endphp
                    @foreach($risk3_array as $risk3_id)
                        @php $compliance_risk3 = App\Models\ComplianceRisk::find($risk3_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk3->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk3->section . ' - ' . $compliance_risk3->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if (!empty($compliance_feedback->risk3_remark))
                    <p><b>Maklumbalas</b>: {!! nl2br(e($compliance_feedback->risk3_remark)) !!}</p>
                @endif
                @if(!empty($risk3_images))
                <div class="row">
                    @foreach($risk3_images as $risk3_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk3_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B4. Risiko Pematuhan Lesen: </p>
                @if ($compliance->risk4_score > 0)
                    <ul>
                    @php $risk4_array = json_decode($compliance->risk4_array); @endphp
                    @foreach($risk4_array as $risk4_id)
                        @php $compliance_risk4 = App\Models\ComplianceRisk::find($risk4_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk4->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk4->section . ' - ' . $compliance_risk4->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if (!empty($compliance_feedback->risk4_remark))
                    <p><b>Maklumbalas</b>: {!! nl2br(e($compliance_feedback->risk4_remark)) !!}</p>
                @endif
                @if(!empty($risk4_images))
                <div class="row">
                    @foreach($risk4_images as $risk4_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk4_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B5. Risiko Operasi Dan Sejarah: </p>
                @if ($compliance->risk5_score > 0)
                    <ul>
                    @php $risk5_array = json_decode($compliance->risk5_array); @endphp
                    @foreach($risk5_array as $risk5_id)
                        @php $compliance_risk5 = App\Models\ComplianceRisk::find($risk5_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk5->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk5->section . ' - ' . $compliance_risk5->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if (!empty($compliance_feedback->risk5_remark))
                    <p><b>Maklumbalas</b>: {!! nl2br(e($compliance_feedback->risk5_remark)) !!}</p>
                @endif
                @if(!empty($risk5_images))
                <div class="row">
                    @foreach($risk5_images as $risk5_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk5_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" id="btn-submit" type="submit">
                        Hantar Maklumbalas Pematuhan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endif
@endsection

@push('scripts')
<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const imageList = document.getElementById('image-list');

    let images = []; // store base64 images
    const MAX_IMAGES = 10;

    // CAMERA INIT
    navigator.mediaDevices.getUserMedia({
        video: { facingMode: "environment" },
        audio: false
    })
    .then(stream => {
        video.srcObject = stream;
    })
    .catch(err => {
        console.error("Camera error:", err);
    });

    // CAPTURE IMAGE
    document.getElementById('capture').addEventListener('click', () => {

        if (images.length >= MAX_IMAGES) {
            Swal.fire({
                icon: 'warning',
                text: 'Maksimum 10 gambar sahaja'
            });
            return;
        } else {
            Swal.fire({
                icon: 'success',
                text: 'Gambar Ditangkap',
                timer: 1200,
                showConfirmButton: false
            });
        }

        const ctx = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);

        // ===== TIMESTAMP =====
        const now = new Date();
        const timestamp = now.toLocaleString('en-MY', {
            timeZone: 'Asia/Kuala_Lumpur',
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

        const padding = 10;
        const fontSize = 20;

        ctx.font = "bold " + fontSize + "px Arial";
        ctx.textAlign = "right";

        const textWidth = ctx.measureText(timestamp).width;
        const x = canvas.width - padding;
        const y = 30;

        ctx.fillStyle = "rgba(0, 0, 0, 0.5)";
        ctx.fillRect(x - textWidth - 10, y - 20, textWidth + 15, 30);

        ctx.fillStyle = "white";
        ctx.fillText(timestamp, x, y);
        // ===== END TIMESTAMP =====

        const imageData = canvas.toDataURL('image/png');

        images.push(imageData);

        renderImages();
    });

    // RENDER IMAGE LIST
    function renderImages() {
        imageList.innerHTML = '';

        images.forEach((img, index) => {

            let col = document.createElement('div');
            col.className = 'col-6 mb-3';

            col.innerHTML = `
                <div class="card">
                    <img src="${img}" class="img-fluid">
                    <div class="card-body p-2 text-center">
                        <button type="button" class="btn btn-danger rounded pill text-white btn-sm" onclick="removeImage(${index})">
                            Padam <svg class="nav-icon" style="height: 14px; width: 14px"><use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-x-circle') }}"></use></svg>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="compliance_images[]" value="${img}">
            `;

            imageList.appendChild(col);
        });
    }

    // REMOVE IMAGE
    function removeImage(index) {
        images.splice(index, 1);
        renderImages();
    }
</script>
@endpush
