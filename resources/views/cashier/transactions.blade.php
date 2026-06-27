@extends('layouts.app')

@section('content')

<h2 class="mb-4">
🧾 Riwayat Transaksi
</h2>

<div class="card shadow border-0 rounded-4">

<div class="card-body">

<div class="table-responsive">

<form method="GET" class="mb-3">

    <input type="text"
           name="search"
           class="form-control"
           placeholder="Cari Invoice">

</form>
<div class="mb-3">

    <input type="text"
           id="searchTransaction"
           class="form-control"
           placeholder="🔍 Cari Invoice / Metode Pembayaran">

</div>

<table class="table table-hover" id="transactionTable">

<thead class="table-danger">

<tr>
<th>Invoice</th>
<th>Total</th>
<th>Metode</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

@foreach($transactions as $trx)

<tr>

<td>
{{ $trx->invoice_number }}
</td>

<td>
Rp {{ number_format($trx->total_price) }}
</td>

<td>

@if($trx->payment_method == 'QRIS')

<span class="badge bg-primary">
QRIS
</span>

@else

<span class="badge bg-success">
Tunai
</span>

@endif

</td>

<td>
{{ $trx->created_at->format('d/m/Y H:i') }}
</td>

<td>
<a href="/receipt/{{ $trx->id }}"
   class="btn btn-dark btn-sm">

    🖨 Cetak

</a>

<a href="/receipt/{{ $trx->id }}"
class="btn btn-sm btn-danger">

Lihat Struk

</a>

<a href="/transactions/detail/{{ $trx->id }}"
   class="btn btn-info btn-sm">

    Detail

</a>
</td>

<td>
    <form action="/transactions/{{ $trx->id }}"
          method="POST">

        @csrf
        @method('DELETE')

        <button class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus transaksi?')">

            Hapus

        </button>

    </form>
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<div class="mt-3">

{{ $transactions->links() }}

</div>

</div>

</div>

<script>

document.getElementById('searchTransaction')
.addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    document.querySelectorAll(
        '#transactionTable tbody tr'
    ).forEach(function(row){

        row.style.display =
            row.innerText.toLowerCase()
            .includes(value)
            ? ''
            : 'none';

    });

});

</script>
@endsection