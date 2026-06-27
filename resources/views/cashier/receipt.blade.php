<!DOCTYPE html>
<html>

<head>

<title>Struk</title>

<style>

body{
    font-family: monospace;
    width:300px;
    margin:auto;
}

.center{
    text-align:center;
}
.back-btn{
    display:block;
    text-align:center;
    margin-top:10px;
}

@media print {

    .no-print {
        display: none;
    }


}

</style>

</head>

<body>

<div class="center">

<h2>AMPERA BABE</h2>

<p>
Jl. Iain Baru, Sungai Bangek, Koto Tangah, Padang, Sumatera Barat<br>
No HP : 081363889015
</p>

<hr>

<p>
{{ $transaction->invoice_number }}
</p>

<p>
{{ $transaction->created_at }}
</p>

</div>

@foreach($transaction->details as $detail)

<p>

{{ $detail->product->name }}

x {{ $detail->qty }}

<span style="float:right">

Rp {{ number_format($detail->qty * $detail->price) }}

</span>

</p>

@endforeach

<hr>

<p>

TOTAL

<span style="float:right">

Rp {{ number_format($transaction->total_price) }}

</span>

</p>


<hr>

<div class="center">

<p>

Terima Kasih 🙏

</p>

<p>
Metode :
{{ $transaction->payment_method }}
</p>

<button class="no-print" onclick="window.print()">

Cetak

</button>
<a href="/cashier"
   class="back-btn no-print">

    ← Kembali ke Kasir

</a>
</div>
<script>
window.onload = function () {
    window.print();
}
</script>
</body>

</html>