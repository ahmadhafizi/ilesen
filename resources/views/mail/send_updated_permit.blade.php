@component('mail::message')
Hi {{ $name }},
<br>
<br>
Permit Penjaja Sementara anda telah dikemas kini pada {{ $date }}. Sila muat turun semula. 
<br>
Mesej ini besertakan dengan pautan untuk semakan sijil:
<br>
Link Permit Penjaja Sementara :
<br>
🔗 {{ $link }}
<br>
<br>
Terima kasih
<br>
Majlis Perbandaran Selayang
@endcomponent
