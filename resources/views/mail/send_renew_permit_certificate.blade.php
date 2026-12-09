@component('mail::message')
Hi {{ $name }},
<br>
<br>
Tahniah. Pembayaran anda bagi *proses pembaharuan* telah berjaya diterima dan Sijil Permit Penjaja anda telah berjaya dikemas kini.
<br>
<br>
Sila pastikan anda *menggunakan Sijil Permit Penjaja yang terkini* bagi sebarang urusan berkaitan. Mesej ini turut disertakan dengan pautan untuk semakan sijil anda
<br>
<br>
Link Sijil Permit Penjaja :
<br>
🔗 {{ $link }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
