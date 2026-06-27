@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    📊 Laporan
</h1>

<div class="mb-4">

    <a href="/reports?period=today"
       class="btn btn-maroon">
        Hari Ini
    </a>

    <a href="/reports?period=week"
       class="btn btn-secondary">
        Minggu Ini
    </a>

    <a href="/reports?period=month"
       class="btn btn-dark">
        Bulan Ini
    </a>

</div>

<div class="card shadow border-0 rounded-4 mb-4">

    <div class="card-body">

        <form method="GET">

            <div class="row">

                <div class="col-md-4">

                    <label>Dari Tanggal</label>

                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ $start }}">

                </div>

                <div class="col-md-4">

                    <label>Sampai Tanggal</label>

                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ $end }}">

                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button class="btn btn-danger w-100">
                        Tampilkan
                    </button>

                </div>

            </div>

        </form>

        @if($sales > 0)

        <a href="/reports/pdf?start_date={{ $start }}&end_date={{ $end }}"
           class="btn btn-success mt-3">

            Download PDF

        </a>

        @endif

    </div>

</div>

@if($sales > 0)

<div class="row mb-4">

    <div class="col-md-4">

        <div class="card dashboard-card sales p-4">

            <h5>💰 Omzet</h5>

            <h2>
                Rp {{ number_format($sales) }}
            </h2>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card dashboard-card expense p-4">

            <h5>💸 Pengeluaran</h5>

            <h2>
                Rp {{ number_format($expenses) }}
            </h2>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card dashboard-card profit p-4">

            <h5>📈 Laba Bersih</h5>

            <h2>
                Rp {{ number_format($profit) }}
            </h2>

        </div>

    </div>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

        <h4>📋 Riwayat Transaksi</h4>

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

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endif

@endsection