@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Daftar Menu</Menu></h1>

    <a href="/products/create"
       class="btn btn-danger">

        + Tambah Menu

    </a>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover">

    <thead>
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @foreach($products as $product)

        <tr>

            <td>{{ $product->name }}</td>

            <td>{{ $product->category->name }}</td>

            <td>
                Rp {{ number_format($product->price) }}
            </td>

            <td>

                <a href="/products/{{ $product->id }}/edit"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="/products/{{ $product->id }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus produk ini?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

        </div>

    </div>

</div>

@endsection