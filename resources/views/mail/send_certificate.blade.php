@component('mail::message')
Hi {{ $name }},
<br>
<br>
Tahniah. Anda telah selesai membuat bayaran. Mesej ini besertakan dengan link untuk Sijil Lesen Perniagaan Sementara anda.
<br>
Link Sijil Lesen Perniagaan Sementara :
<br>
🔗 {{ $link }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
