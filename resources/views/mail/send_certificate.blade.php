@component('mail::message')
Hi {{ $name }},
<br>
<br>
Tahniah! Anda telah berjaya menyelesaikan pembayaran.
<br>
Bersama-sama ini disertakan pautan untuk memuat turun Sijil Lesen Perniagaan Sementara dan Resit Pembayaran anda.
<br>
<br>
Link Sijil Lesen Perniagaan Sementara :
<br>
🔗 {{ $link }}
<br>
<br>
Link Resit Pembayaran :
<br>
🔗 {{ $link_receipt }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
