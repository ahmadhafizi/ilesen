@component('mail::message')
Hi {{ $name }},
<br>
<br>
Program pematuhan akan dijalankan pada tarikh berikut:
<br>
🗓 {{ $date }}
<br>
<br>
Pihak daripada Majlis Perbandaran Selayang akan hadir bagi tujuan pemantauan kepatuhan lesen. Sehubungan itu, tuan/puan dimohon untuk memastikan semua keperluan pematuhan seperti yang dinyatakan di pautan berikut telah dipenuhi:
<br>
🔗 {{ $link }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
