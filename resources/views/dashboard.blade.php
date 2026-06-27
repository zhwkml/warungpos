@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Dashboard Rumah Makan
</h2>

<div class="row">

    <div class="col-md-4">
        <div class="card dashboard-card sales p-4">
            <h5>💰 Omzet Hari Ini</h5>
            <h2>Rp {{ number_format($todaySales) }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card dashboard-card expense p-4">
            <h5>💸 Pengeluaran</h5>
            <h2>Rp {{ number_format($todayExpenses) }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card dashboard-card profit p-4">
            <h5>📈 Laba Bersih</h5>
            <h2>Rp {{ number_format($todayProfit) }}</h2>
        </div>
    </div>

</div>

<div class="row mt-4">

    <div class="col-md-3">

        <div class="card card-custom p-4 h-100">

            <h5>💳 Metode Pembayaran</h5>

            <hr>

            <p>
                💵 Tunai :
                <b>Rp {{ number_format($cashSales) }}</b>
            </p>

            <p>
                📱 QRIS :
                <b>Rp {{ number_format($qrisSales) }}</b>
            </p>

        </div>

    </div>

    <div class="col-md-9">

        <div class="card card-custom p-4">

            <h5>📋 Riwayat Transaksi</h5>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($latestTransactions as $trx)

                        <tr>

                            <td>{{ $trx->invoice_number }}</td>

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

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <div class="row mt-4">

    <div class="col-md-12">

        <div class="card card-custom p-4">

            <h5>
                🔥 Produk Terlaris
            </h5>

            <hr>

            @forelse($bestProducts as $item)

                <div class="d-flex justify-content-between mb-3">

                    <div>

                        <strong>

                            {{ $loop->iteration }}.
                            {{ $item->product->name }}

                        </strong>

                    </div>

                    <div>

                        <span class="badge bg-danger">

                            {{ $item->total_sold }}
                            Terjual

                        </span>

                    </div>

                </div>

            @empty

                <p>
                    Belum ada transaksi.
                </p>

            @endforelse

        </div>

        <div class="card card-custom p-4 mt-4">

            <h5>📊 Penjualan 7 Hari Terakhir</h5>

            <div style="height:300px;">
                <canvas id="salesChart"></canvas>
            </div>

        </div>
    </div>

</div>
    </div>

</div>

<script>
window.onload = function () {

    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Penjualan',
                data: @json($chartData),
                borderColor: '#800020',
                backgroundColor: 'rgba(128,0,32,0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

};
</script>
@endsection