@component('mail::message')
Hi {{ $name }},
<br>
<br>
Permohonan Permit Penjaja Sementara anda telah diluluskan.
<br>
<br>
Sila lengkapkan pembayaran melalui pautan di bawah untuk meneruskan proses permit anda:
<br>
🔗 {{ $link_payment }}
<br>
<br>
Sekiranya pembayaran tidak dibuat dalam tempoh sebelum tarikh mula permit, permohonan anda mungkin akan dibatalkan.
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
