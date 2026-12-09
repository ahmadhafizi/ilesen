<tr>
<td class="header">
<a href="{{ url('/') }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="{{ asset('images/lesen-logo-mps.png') }}" class="logo" alt="MPS Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
