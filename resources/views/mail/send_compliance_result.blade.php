@component('mail::message')
Hi {{ $name }},
<br>
<br>
Keputusan pematuhan lesen anda telah selesai dinilai.
<br>
<br>
Sekiranya terdapat keperluan pindaan maklumat lesen, sila buat pembayaran melalui pautan berikut *(jika berkenaan)*:
<br>
🔗 {{ $link_payment }}
<br>
<br>
Untuk menyemak keputusan pematuhan lesen anda, sila layari pautan berikut:
<br>
🔗 {{ $link }}
<br>
<br>
Terima kasih atas kerjasama anda.
<br>
Majlis Perbandaran Selayang
@endcomponent
