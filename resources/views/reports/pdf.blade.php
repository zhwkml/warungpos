<!DOCTYPE html>
<html>
<head>

<style>

body{
    font-family:sans-serif;
}

table{
    width:100%;
    border-collapse:collapse;
}

table, th, td{
    border:1px solid black;
}

th, td{
    padding:8px;
}

</style>

</head>
<body>

<h2>
Laporan Rumah Makan Ampera Babe
</h2>

<p>
Periode:
{{ $start }}
s/d
{{ $end }}
</p>

<hr>

<p>
Omzet:
Rp {{ number_format($sales) }}
</p>

<p>
Pengeluaran:
Rp {{ number_format($expenses) }}
</p>

<p>
Laba Bersih:
Rp {{ number_format($profit) }}
</p>

<hr>

<table>

<tr>
    <th>Invoice</th>
    <th>Total</th>
    <th>Metode</th>
    <th>Tanggal</th>
</tr>

@foreach($transactions as $trx)

<tr>

    <td>{{ $trx->invoice_number }}</td>

    <td>
        Rp {{ number_format($trx->total_price) }}
    </td>

    <td>{{ $trx->payment_method }}</td>

    <td>
        {{ $trx->created_at->format('d/m/Y') }}
    </td>

</tr>

@endforeach

</table>

</body>
</html>