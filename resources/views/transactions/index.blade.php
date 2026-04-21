@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
<section class="card mb-6 overflow-hidden">
    <div class="grid gap-5 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Manajemen Transaksi</p>
            <h1 class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl">Daftar Transaksi</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Lihat, filter, dan rapikan semua pemasukan serta pengeluaran dari satu halaman yang lebih nyaman dibaca di layar kecil.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
            <a href="{{ route('transactions.create') }}" class="btn-primary text-sm">+ Catat transaksi</a>
            <a href="{{ route('dashboard') }}" class="btn-secondary text-sm">Lihat dashboard</a>
        </div>
    </div>
</section>

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h2 class="text-lg font-semibold text-slate-900">Filter transaksi</h2>
        <p class="mt-1 text-sm text-slate-500">Gunakan filter untuk fokus ke periode atau kategori tertentu.</p>
    </div>
</div>

<form method="GET" action="{{ route('transactions.index') }}" class="card mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <div>
        <label class="form-label" for="type">Tipe</label>
        <select id="type" name="type" class="form-input">
            <option value="">Semua</option>
            <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
            <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
        </select>
    </div>

    <div>
        <label class="form-label" for="category">Kategori</label>
        <select id="category" name="category" class="form-input">
            <option value="">Semua</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="form-label" for="month">Bulan</label>
        <select id="month" name="month" class="form-input">
            <option value="">Semua</option>
            @for($month = 1; $month <= 12; $month++)
                <option value="{{ $month }}" @selected((string) request('month') === (string) $month)>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}</option>
            @endfor
        </select>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <button type="submit" class="btn-primary text-sm">Terapkan</button>
        <a href="{{ route('transactions.index') }}" class="btn-secondary text-sm">Reset</a>
    </div>
</form>

<div class="mt-6 grid gap-4 xl:hidden">
    @forelse($transactions as $transaction)
        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $transaction->description }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $transaction->date->format('d M Y') }} • {{ $transaction->category }}</p>
                </div>
                <span class="{{ $transaction->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                    {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                </span>
            </div>
            @if($transaction->note)
                <p class="mt-3 text-sm text-slate-500">{{ $transaction->note }}</p>
            @endif
            <div class="mt-4 flex items-center justify-between gap-3">
                <p class="text-base font-bold {{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $transaction->type === 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                </p>
                <div class="flex gap-2">
                    <a href="{{ route('transactions.edit', $transaction) }}" class="btn-secondary px-3 py-2 text-xs">Edit</a>
                    <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-2xl bg-red-50 px-3 py-2 text-xs font-medium text-red-600 ring-1 ring-red-100 transition hover:bg-red-100">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card py-12 text-center text-slate-400">Belum ada transaksi yang tercatat.</div>
    @endforelse
</div>

<div class="card mt-6 hidden overflow-hidden p-0 xl:block">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-6 py-4 font-medium">Tanggal</th>
                    <th class="px-6 py-4 font-medium">Deskripsi</th>
                    <th class="px-6 py-4 font-medium">Kategori</th>
                    <th class="px-6 py-4 font-medium">Tipe</th>
                    <th class="px-6 py-4 text-right font-medium">Nominal</th>
                    <th class="px-6 py-4 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-6 py-4 text-slate-500">{{ $transaction->date->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-slate-800">{{ $transaction->description }}</p>
                            @if($transaction->note)
                                <p class="mt-1 text-xs text-slate-400">{{ $transaction->note }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $transaction->category }}</td>
                        <td class="px-6 py-4">
                            <span class="{{ $transaction->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                                {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-semibold {{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $transaction->type === 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('transactions.edit', $transaction) }}" class="btn-secondary px-3 py-2 text-xs">Edit</a>
                                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-100">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada transaksi yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $transactions->links() }}
</div>
@endsection
