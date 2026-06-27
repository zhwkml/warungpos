@extends('layouts.app')

@section('content')

<h2 class="mb-4">
🧾 Detail Transaksi
</h2>

<div class="card card-custom p-4">

<h4>

Invoice:

{{ $transaction->invoice_number }}

</h4>

<p>

Metode Pembayaran:

<b>

{{ $transaction->payment_method }}

</b>

</p>

<p>

Tanggal:

{{ $transaction->created_at->format('d/m/Y H:i') }}

</p>

<hr>

<table class="table">

<thead>

<tr>
    <th>Produk</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Subtotal</th>
</tr>

</thead>

<tbody>

@foreach($transaction->details as $detail)

<tr>

    <td>

        {{ $detail->product->name }}

    </td>

    <td>

        {{ $detail->qty }}

    </td>

    <td>

        Rp {{ number_format($detail->price) }}

    </td>

    <td>

        Rp {{ number_format(
            $detail->qty * $detail->price
        ) }}

    </td>

</tr>

@endforeach

</tbody>

</table>

<hr>

<h3 class="text-end">

Total:

Rp {{ number_format(
    $transaction->total_price
) }}

</h3>

<a href="/transactions"
   class="btn btn-maroon">

    Kembali

</a>

</div>

@endsection