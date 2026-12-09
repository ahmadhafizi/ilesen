@component('mail::message')
Hi {{ $name }},
<br>
<br>
Tahniah! Pembayaran anda telah berjaya diterima.
<br>
Mesej ini disertakan dengan pautan untuk memuat turun dokumen berikut:
<br>
<br>
📄 Sijil Permit Penjaja Sementara:
<br>
🔗 {{ $link_certificate }}
<br>
<br>
🧾 Resit Pembayaran:
<br>
🔗 {{ $link_receipt }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
