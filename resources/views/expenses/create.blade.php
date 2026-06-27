@extends('layouts.app')

@section('content')

<h1>Tambah Pengeluaran</h1>

<form action="/expenses" method="POST">

    @csrf

    <input
        type="date"
        name="date">

    <br><br>

    <input
        type="text"
        name="description"
        placeholder="Keterangan">

    <br><br>

    <input
        type="number"
        name="amount"
        placeholder="Nominal">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>
@endsection