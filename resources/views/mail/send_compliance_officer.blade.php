@component('mail::message')
Hi {{ $name }},
<br>
<br>
Program pematuhan akan dijalankan pada tarikh berikut:
<br>
🗓 {{ $date }}
<br>
<br>
Tuan/Puan telah ditugaskan untuk melaksanakan pemantauan kepatuhan lesen bagi premis yang terlibat. Sila rujuk maklumat dan senarai premis melalui pautan berikut:
<br>
🔗 {{ $link }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
