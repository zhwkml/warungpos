@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Daftar Pengeluaran</h1>

    <a href="/expenses/create"
       class="btn btn-danger rounded-pill px-4">

        + Tambah Pengeluaran

    </a>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

    <div class="card dashboard-card expense p-4 mb-4">

    <h5>💸 Total Pengeluaran</h5>

    <h2>
        Rp {{ number_format($expenses->sum('amount')) }}
    </h2>

</div>
        <table class="table table-hover align-middle">

            <thead>

                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Nominal</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            @forelse($expenses as $expense)

                <tr>

                    <td>
                        {{ $expense->date }}
                    </td>

                    <td>
                        {{ $expense->description }}
                    </td>

                    <td class="text-danger fw-bold">
                        Rp {{ number_format($expense->amount) }}
                    </td>

                    <td>

    <a href="/expenses/{{ $expense->id }}/edit"
       class="btn btn-warning btn-sm">

        Edit

    </a>

    <form action="/expenses/{{ $expense->id }}"
          method="POST"
          style="display:inline">

        @csrf
        @method('DELETE')

        <button class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin hapus pengeluaran?')">

            Hapus

        </button>

    </form>

</td>

                </tr>

            @empty

                <tr>

                    <td colspan="3" class="text-center">

                        Belum ada pengeluaran.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection