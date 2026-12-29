@php
    $pending = $payment->mps_manual_status == 'pending' && $payment->mps_status != 'success';
    $size    = empty($list) ? '' : 'btn-sm px-3 text-nowrap';
    $url     = url('kewangan/bayaran/' . $payment->id);
@endphp
<div class="{{ empty($list) ? 'd-flex flex-wrap gap-2' : 'd-grid gap-2' }}" data-ref="{{ $payment->ref_no }}" data-amount="{{ number_format($payment->amount, 2) }}" data-receipt="{{ $payment->mps_noresit }}">
    @if(!empty($list))
    <a class="btn btn-primary text-white {{ $size }}" href="{{ $url }}">Maklumat</a>
    @endif
    @if($pending)
    <button type="button" class="btn btn-info text-white {{ $size }} btn-manual" data-step="sahkan" data-url="{{ $url }}/manual/sahkan">Sahkan Manual</button>
    <button type="button" class="btn btn-outline-danger {{ $size }} btn-manual" data-step="batal" data-url="{{ $url }}/manual/batal">Batal Manual</button>
    @elseif($payment->mps_status != 'success')
    <button type="button" class="btn btn-success text-white {{ $size }} btn-send-mps" data-url="{{ $url }}/hantar">Hantar ke MPS</button>
    @if($manual)
    <button type="button" class="btn btn-outline-primary {{ $size }} btn-manual" data-step="jana" data-url="{{ $url }}/manual/jana">Rekod Manual</button>
    @endif
    @endif
</div>
