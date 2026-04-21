@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<section class="card relative mb-6 overflow-hidden">
    <div class="metric-glow"></div>
    <div class="relative grid gap-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-end">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600">Ringkasan {{ now()->translatedFormat('F Y') }}</p>
            <h2 class="mt-3 text-2xl font-bold leading-tight text-slate-900 sm:text-3xl">Selamat datang, {{ auth()->user()->name }}!</h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">Pantau arus kas, lihat ritme pengeluaran, dan ambil keputusan usaha lebih cepat dari satu dashboard yang nyaman dipakai di desktop maupun HP.</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-3xl bg-slate-900 p-4 text-white shadow-lg shadow-slate-900/10">
                <p class="text-xs uppercase tracking-[0.2em] text-emerald-200">Total Masuk</p>
                <p class="mt-3 text-lg font-semibold">Rp {{ number_format($incomeTotal, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl bg-white p-4 ring-1 ring-slate-200">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Total Keluar</p>
                <p class="mt-3 text-lg font-semibold text-slate-900">Rp {{ number_format($expenseTotal, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</section>

<div class="mb-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    <div class="card relative overflow-hidden">
        <div class="absolute -right-10 -top-10 h-28 w-28 rounded-full bg-emerald-100 blur-2xl"></div>
        <p class="relative mb-2 text-xs font-medium uppercase tracking-wide text-slate-400">Pemasukan Bulan Ini</p>
        <p class="relative text-2xl font-bold text-emerald-600 sm:text-3xl">Rp {{ number_format($incomeMonth, 0, ',', '.') }}</p>
        <p class="relative mt-2 text-xs text-slate-400">Total keseluruhan: Rp {{ number_format($incomeTotal, 0, ',', '.') }}</p>
    </div>
    <div class="card relative overflow-hidden">
        <div class="absolute -right-10 -top-10 h-28 w-28 rounded-full bg-red-100 blur-2xl"></div>
        <p class="relative mb-2 text-xs font-medium uppercase tracking-wide text-slate-400">Pengeluaran Bulan Ini</p>
        <p class="relative text-2xl font-bold text-red-500 sm:text-3xl">Rp {{ number_format($expenseMonth, 0, ',', '.') }}</p>
        <p class="relative mt-2 text-xs text-slate-400">Total keseluruhan: Rp {{ number_format($expenseTotal, 0, ',', '.') }}</p>
    </div>
    <div class="card relative overflow-hidden {{ $profitMonth >= 0 ? 'border-emerald-200 bg-emerald-50/80' : 'border-red-200 bg-red-50/80' }}">
        <p class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-400">Keuntungan Bulan Ini</p>
        <p class="text-2xl font-bold sm:text-3xl {{ $profitMonth >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
            {{ $profitMonth >= 0 ? '+' : '' }}Rp {{ number_format($profitMonth, 0, ',', '.') }}
        </p>
        <p class="mt-2 text-xs {{ $profitMonth >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
            {{ $profitMonth >= 0 ? 'Usahamu sedang untung.' : 'Perlu perhatian bulan ini.' }}
        </p>
    </div>
</div>

<div class="grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="font-semibold text-slate-700">Grafik 6 Bulan Terakhir</h3>
            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded-full bg-emerald-400"></span> Pemasukan</span>
                <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded-full bg-red-400"></span> Pengeluaran</span>
            </div>
        </div>
        <canvas id="chartKeuangan" height="200"></canvas>
    </div>

    <div class="card">
        <h3 class="mb-4 font-semibold text-slate-700">Pengeluaran per Kategori</h3>
        @forelse($categoryExpense as $cat)
            <div class="mb-3">
                <div class="mb-1 flex justify-between text-sm">
                    <span class="text-slate-600">{{ $cat->category }}</span>
                    <span class="font-medium text-slate-700">Rp {{ number_format($cat->total, 0, ',', '.') }}</span>
                </div>
                @php $pct = $expenseMonth > 0 ? round($cat->total / $expenseMonth * 100) : 0; @endphp
                <div class="h-1.5 w-full rounded-full bg-slate-100">
                    <div class="h-1.5 rounded-full bg-red-400" style="width: {{ $pct }}%"></div>
                </div>
            </div>
        @empty
            <p class="py-4 text-center text-sm text-slate-400">Belum ada pengeluaran bulan ini</p>
        @endforelse

        <a href="{{ route('chat.index') }}" class="btn-primary mt-4 block w-full text-center text-sm">
            Tanya AI Keuangan
        </a>
    </div>
</div>

<div class="card mt-5">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h3 class="font-semibold text-slate-700">Transaksi Terakhir</h3>
        <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-emerald-600 hover:underline">Lihat semua -></a>
    </div>
    @forelse($recentTransactions as $tx)
        <div class="flex flex-col gap-3 border-b border-slate-50 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg {{ $tx->type === 'income' ? 'bg-emerald-50' : 'bg-red-50' }}">
                    <span class="text-sm">{{ $tx->type === 'income' ? '+' : '-' }}</span>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-700">{{ $tx->description }}</p>
                    <p class="text-xs text-slate-400">{{ $tx->category }} - {{ $tx->date->format('d M Y') }}</p>
                </div>
            </div>
            <span class="text-sm font-semibold sm:text-right {{ $tx->type === 'income' ? 'text-emerald-600' : 'text-red-500' }}">
                {{ $tx->type === 'income' ? '+' : '-' }}Rp {{ number_format($tx->amount, 0, ',', '.') }}
            </span>
        </div>
    @empty
        <div class="py-8 text-center">
            <p class="mb-3 text-sm text-slate-400">Belum ada transaksi. Yuk mulai catat!</p>
            <a href="{{ route('transactions.create') }}" class="btn-primary text-sm">+ Catat Transaksi Pertama</a>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
const chartData = @json($chartData);
const canvas = document.getElementById('chartKeuangan');

if (canvas) {
    new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.label),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: chartData.map(d => d.income),
                    backgroundColor: 'rgba(52, 211, 153, 0.7)',
                    borderRadius: 6,
                },
                {
                    label: 'Pengeluaran',
                    data: chartData.map(d => d.expense),
                    backgroundColor: 'rgba(248, 113, 113, 0.7)',
                    borderRadius: 6,
                },
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        callback: value => 'Rp ' + (value / 1000).toFixed(0) + 'k',
                        font: { size: 11 }
                    }
                },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });
}
</script>
@endpush
