@component('mail::message')
Hi {{ $name }},
<br>
<br>
Anda dikehendaki untuk menambah aktiviti kaki lima pada lesen perniagaan anda.
<br>
<br>
Sila buat pembayaran melalui pautan di bawah untuk meneruskan proses tersebut.
<br>
🔗 {{ $link }}
<br>
<br>
Terima kasih atas kerjasama anda.
<br>
Majlis Perbandaran Selayang
@endcomponent
