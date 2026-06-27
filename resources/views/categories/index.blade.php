@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Daftar Kategori</h1>

    <a href="/categories/create"
       class="btn btn-danger">

        + Tambah Kategori

    </a>

</div>

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow border-0 rounded-4">

            <div class="card-body">

                @forelse($categories as $category)

                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                        <div>

                            @if($category->name == 'Makanan')
                                🍛
                            @elseif($category->name == 'Minuman')
                                🥤
                            @else
                                📦
                            @endif

                            <strong class="ms-2">
                                {{ $category->name }}
                            </strong>

                        </div>

                        <span class="badge bg-secondary">
                            Kategori
                        </span>

                    </div>

                @empty

                    <div class="text-center py-4">

                        Belum ada kategori.

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection