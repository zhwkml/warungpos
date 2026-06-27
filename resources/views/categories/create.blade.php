@extends('layouts.app')

@section('content')

<h1>Tambah Kategori</h1>

<form action="/categories" method="POST">
    @csrf

    <input
        type="text"
        name="name"
        placeholder="Nama Kategori">

    <button type="submit">
        Simpan
    </button>
</form>
@endsection