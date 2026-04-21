@extends('layouts.app')
@section('title', 'Catat Transaksi')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Catat Transaksi Baru</h1>
    <p class="mt-1 text-sm text-slate-500">Simpan pemasukan atau pengeluaran terbaru usahamu.</p>
</div>

<div class="card">
    <form method="POST" action="{{ route('transactions.store') }}">
        @include('transactions._form', ['submitLabel' => 'Simpan transaksi'])
    </form>
</div>
@endsection
