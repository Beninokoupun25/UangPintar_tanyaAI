@extends('layouts.app')
@section('title', 'Edit Transaksi')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Edit Transaksi</h1>
    <p class="mt-1 text-sm text-slate-500">Perbarui detail transaksi yang sudah tersimpan.</p>
</div>

<div class="card">
    <form method="POST" action="{{ route('transactions.update', $transaction) }}">
        @method('PUT')
        @include('transactions._form', ['submitLabel' => 'Perbarui transaksi'])
    </form>
</div>
@endsection
