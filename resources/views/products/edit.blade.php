@extends('layouts.app')

@section('content')

<h2>Edit Produk</h2>

<div class="card card-custom p-4">

<form action="/products/{{ $product->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nama Produk</label>

        <input type="text"
               name="name"
               class="form-control"
               value="{{ $product->name }}">

    </div>

    <div class="mb-3">

        <label>Kategori</label>

        <select name="category_id"
                class="form-select">

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                {{ $product->category_id == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="price"
               class="form-control"
               value="{{ $product->price }}">

    </div>

    <button class="btn btn-maroon">

        Simpan Perubahan

    </button>

</form>

</div>

@endsection