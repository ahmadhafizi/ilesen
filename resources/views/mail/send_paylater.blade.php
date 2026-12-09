@component('mail::message')
Hi {{ $name }},
<br>
<br>
Berikut adalah pautan untuk membuat pembayaran pada bila-bila masa yang sesuai:
<br>
🔗 {{ $link }}
<br>
<br>
Sila lakukan pembayaran dalam masa seminggu bagi mengelakkan sebarang kesulitan.
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
