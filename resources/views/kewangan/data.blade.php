<div class="mps-data">
    @if($error)
    <span class="text-danger">{{ $error }}</span>
    @endif
    @foreach($requests as $api => $data)
    <div class="text-secondary {{ $loop->first ? '' : 'mt-2' }}">{{ $api }}</div>
    @foreach($data as $param => $value)
    <div><b>{{ $param }}</b>: @if((string) $value !== '')<button type="button" class="btn-copy" title="Klik untuk salin">{{ $value }}</button>@else - @endif</div>
    @endforeach
    @endforeach
</div>
