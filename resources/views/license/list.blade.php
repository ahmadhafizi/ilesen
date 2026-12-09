
@if(count($licenses) > 0)
<div class="container">
    <div class="row">
        <div class="col-8 mb-3"><b>Aktiviti Perniagaan</b></div>
        <div class="col-4 mb-3"><b>Saiz Keluasan Premis (m²)</b></div>
        @php $i = 1 @endphp
        @foreach($licenses as $license)
        <div class="col-8 mb-3 form-check">
            <input class="form-check-input license-checkbox" type="checkbox" value="{{ (empty($license->activity)) ? 'MENIAGA' : $license->activity }}" id="flexCheckDefault{{ $i }}" name="licenses[{{ $i }}][activity]" data-index="{{ $i }}">
            <label class="form-check-label" for="flexCheckDefault{{ $i }}">
                {{ (empty($license->activity)) ? 'MENIAGA' : $license->activity }}
            </label>
        </div>
        <div class="col-4 mb-3">
            <input type="number" class="form-control size-input" name="licenses[{{ $i }}][size]" placeholder="Isi jika ada" data-index="{{ $i }}" disabled>
        </div>
        @php $i++; @endphp
        @endforeach
        <div class="col-8 mb-3 form-check">
            <input class="form-check-input license-checkbox" type="checkbox" value="PEJABAT URUSAN" id="flexCheckDefault{{ $i }}" name="licenses[{{ $i }}][activity]" data-index="{{ $i }}">
            <label class="form-check-label" for="flexCheckDefault{{ $i }}">
                PEJABAT
            </label>
        </div>
        <div class="col-4 mb-3">
            <input type="number" class="form-control size-input" name="licenses[{{ $i }}][size]" placeholder="Isi jika ada" data-index="{{ $i }}" disabled>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        $('.license-checkbox').on('change', function () {
            console.log('bruh');
            let index = $(this).data('index');
            let sizeInput = $('.size-input[data-index="' + index + '"]');

            if ($(this).is(':checked')) {
                sizeInput.prop('disabled', false);
            } else {
                sizeInput.prop('disabled', true).val('');
            }
        });

        // ✅ Handle pre-checked (important if old form data exists)
        $('.license-checkbox:checked').each(function () {
            let index = $(this).data('index');
            $('.size-input[data-index="' + index + '"]').prop('disabled', false);
        });

    });
</script>

@else

@endif
