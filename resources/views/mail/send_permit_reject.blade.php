@component('mail::message')
Hi {{ $name }},
<br>
<br>
Mohon maaf. Permohonan Permit Penjaja Sementara anda telah ditolak.
<br>
<br>
Sebab penolakan:
<br>
🔗 {{ $link_reject }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
