@extends('layouts.app')

@section('content')
@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    ✅ {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>

</div>

@endif

<h2 class="mb-4">
Kasir Warung
</h2>

<div class="row">

{{-- KOLOM PRODUK --}}

<div class="col-md-8">

<input type="text"
       id="search"
       class="form-control mb-3"
       placeholder="🔍 Cari menu...">

<div class="row">

@foreach($products as $product)

<div class="col-md-4 product-card">

<div class="card card-custom mb-3">

<div class="card-body text-center">

<h5 class="fw-bold">
{{ $product->name }}
</h5>

<h4 class="text-danger">
Rp {{ number_format($product->price) }}
</h4>

<form action="/cart/add/{{ $product->id }}"
      method="POST">

@csrf

<button class="btn btn-maroon w-100">
+ Tambah
</button>

</form>

</div>

</div>

</div>

@endforeach

</div>

</div>


{{-- KOLOM KERANJANG --}}

<div class="col-md-4">

<div class="card card-custom">

<div class="card-body">

<h4>
🛒 Keranjang
</h4>

<hr>

@php
$total = 0;
@endphp

@if(count($cart) > 0)

@foreach($cart as $id => $item)

@php
$subtotal = $item['qty'] * $item['price'];
$total += $subtotal;
@endphp

<div class="d-flex justify-content-between mb-3">

<div>

<b>{{ $item['name'] }}</b>

<br>

<div class="d-flex align-items-center mt-2">

<a href="/cart/decrease/{{ $id }}"
   class="btn btn-warning btn-sm me-2">

-

</a>

<span class="fw-bold">
{{ $item['qty'] }}
</span>

<a href="/cart/increase/{{ $id }}"
   class="btn btn-success btn-sm ms-2">

+

</a>

</div>

<small>
Rp {{ number_format($item['price']) }}
</small>

</div>

<div>

<a href="/cart/remove/{{ $id }}"
class="btn btn-danger btn-sm">

🗑

</a>

</div>

</div>

@endforeach

<hr>

<h4>
Total:
Rp {{ number_format($total) }}
</h4>

<form action="/checkout" method="POST">

@csrf

<label class="mb-2">
Metode Pembayaran
</label>

<select name="payment_method"
        class="form-select mb-3">

    <option value="Tunai">
        Tunai
    </option>

    <option value="QRIS">
        QRIS
    </option>

</select>
<button class="btn btn-maroon w-100">
Checkout
</button>

</form>

@else

<p>
Keranjang kosong
</p>

@endif

</div>

</div>

</div>

</div>


<script>

document.getElementById('search')
.addEventListener('keyup',function(){

let value = this.value.toLowerCase();

document.querySelectorAll('.product-card')
.forEach(card=>{

card.style.display =
card.innerText.toLowerCase()
.includes(value)
? ''
: 'none';

});


</script>
<script>

setTimeout(() => {

    let alert =
        document.querySelector('.alert');

    if(alert)
    {
        alert.remove();
    }

}, 3000);

</script>
@endsection