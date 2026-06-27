@extends('layouts.app')

@section('content')

<h2>Edit Pengeluaran</h2>

<div class="card shadow border-0 rounded-4">

<div class="card-body">

<form action="/expenses/{{ $expense->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Tanggal</label>

        <input type="date"
               name="date"
               class="form-control"
               value="{{ $expense->date }}">

    </div>

    <div class="mb-3">

        <label>Keterangan</label>

        <input type="text"
               name="description"
               class="form-control"
               value="{{ $expense->description }}">

    </div>

    <div class="mb-3">

        <label>Nominal</label>

        <input type="number"
               name="amount"
               class="form-control"
               value="{{ $expense->amount }}">

    </div>

    <button class="btn btn-danger">

        Update

    </button>

</form>

</div>

</div>

@endsection