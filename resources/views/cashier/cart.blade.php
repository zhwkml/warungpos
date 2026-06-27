@extends('layouts.app')

@section('content')

<h1>Keranjang</h1>

<table border="1" cellpadding="10">

<tr>
    <th>Produk</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Subtotal</th>
</tr>

@php
$total = 0;
@endphp

@foreach($cart as $item)

@php
$subtotal = $item['qty'] * $item['price'];
$total += $subtotal;
@endphp

<tr>
    <td>{{ $item['name'] }}</td>
    <td>{{ $item['qty'] }}</td>
    <td>Rp {{ number_format($item['price']) }}</td>
    <td>Rp {{ number_format($subtotal) }}</td>
</tr>

@endforeach

</table>

<h2>
    Total : Rp {{ number_format($total) }}
</h2>

<form action="/checkout" method="POST">

    @csrf

    <label>Uang Bayar</label>

    <br><br>

    <input type="number"
           name="payment"
           required>

    <br><br>

    <button type="submit">
        Checkout
    </button>

</form>

<a href="/cashier">
    Kembali ke Kasir
</a>

@endsection