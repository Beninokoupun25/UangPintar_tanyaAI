@extends('layouts.app')
@section('title', 'Tanya AI')

@section('content')
{{-- Header Section - Lebih ringkas untuk mobile --}}
<section class="mb-4 md:mb-6 overflow-hidden">
    {{-- Grid diubah menjadi block di mobile, lalu grid di md --}}
    <div class="block md:grid md:gap-5 md:grid-cols-[1.2fr_0.8fr] md:items-end">
        <div class="mb-4 md:mb-0">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-600">Asisten Keuangan</p>
            <h1 class="mt-2 text-xl font-bold text-slate-900 sm:text-2xl md:text-3xl">Tanya AI Keuangan</h1>
            <p class="mt-1 text-sm leading-relaxed text-slate-500">Dapatkan ringkasan cepat, evaluasi pengeluaran, dan saran cash flow yang lebih mudah dipahami tanpa membuka banyak halaman.</p>
        </div>
        
        {{-- Card mode & sumber -- grid 2 kolom di mobile, tetap --}}
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-slate-900 p-3 text-white shadow-lg shadow-slate-900/10">
                <p class="text-[11px] uppercase tracking-[0.2em] text-emerald-200">Mode</p>
                <p class="mt-2 text-base font-semibold md:text-lg">AI Coach</p>
            </div>
            <div class="rounded-2xl bg-white p-3 ring-1 ring-slate-200">
                <p class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Sumber</p>
                <p class="mt-2 text-base font-semibold text-slate-900 md:text-lg">Data transaksi</p>
            </div>
        </div>
    </div>
</section>

{{-- Percakapan Header & Tombol Clear --}}
<div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h2 class="text-base font-semibold text-slate-900 sm:text-lg">Percakapan</h2>
        <p class="mt-0.5 text-xs text-slate-500">AI akan menjawab berdasarkan transaksi dan histori chat terbaru.</p>
    </div>
    @if($histories->isNotEmpty())
        <form method="POST" action="{{ route('chat.clear') }}" onsubmit="return confirm('Hapus semua riwayat chat?')">
            @csrf
            <button type="submit" class="w-full sm:w-auto text-xs bg-white/80 backdrop-blur-sm border border-red-200 text-red-600 hover:bg-red-50 rounded-full px-4 py-2 transition-all duration-200 font-medium">Bersihkan riwayat</button>
        </form>
    @endif
</div>

{{-- Main Content -- Grid di mobile menjadi block, baru grid di xl --}}
<div class="block xl:grid xl:grid-cols-[1.5fr_0.9fr] xl:gap-5">
    
    {{-- Chat Area --}}
    <div class="card flex min-h-[480px] flex-col mb-5 xl:mb-0">
        {{-- Chat History - Scrollable dan padding lebih kecil di mobile --}}
        <div class="space-y-3 rounded-2xl bg-slate-50/80 p-3 max-h-[460px] overflow-y-auto">
            @forelse($histories as $history)
                <div class="{{ $history->role === 'user' ? 'ml-auto bg-slate-900 text-white shadow-md' : 'bg-white text-slate-700 ring-1 ring-slate-100' }} max-w-[85%] sm:max-w-2xl rounded-2xl px-4 py-2.5 text-sm leading-relaxed break-words">
                    {{ $history->message }}
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center text-xs text-slate-400">
                    Belum ada percakapan. Coba tanya soal laba, pengeluaran, atau tips mengatur kas.
                </div>
            @endforelse
        </div>

        {{-- Form Input --}}
        <form method="POST" action="{{ route('chat.send') }}" class="mt-5 border-t border-slate-100 pt-5">
            @csrf
            <label for="message" class="form-label text-sm font-medium mb-1 block">Pertanyaanmu</label>
            <textarea 
                id="message" 
                name="message" 
                rows="3" 
                maxlength="1000" 
                class="form-input w-full rounded-xl border-slate-200 bg-white p-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all" 
                placeholder="Contoh: Pengeluaran saya bulan ini paling besar di kategori apa, dan apa yang sebaiknya saya evaluasi?" 
                required
            >{{ old('message') }}</textarea>
            
            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="btn-primary w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-5 rounded-xl text-sm transition-all shadow-md">
                    Kirim ke AI
                </button>
                <p class="text-[11px] leading-relaxed text-slate-400 text-center sm:text-left">
                    Balasan AI memakai data transaksi bulan ini dan riwayat chat terbaru.
                </p>
            </div>
        </form>
    </div>

    {{-- Ide Pertanyaan Sidebar - Margin top di mobile --}}
    <div class="card mt-5 xl:mt-0">
        <h2 class="text-base font-semibold text-slate-800 sm:text-lg">Ide pertanyaan</h2>
        <div class="mt-3 space-y-2.5 text-sm text-slate-600">
            <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-100 hover:bg-slate-100 transition-colors cursor-pointer text-sm leading-relaxed">
                Bagaimana kondisi keuntungan usaha saya bulan ini?
            </div>
            <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-100 hover:bg-slate-100 transition-colors cursor-pointer text-sm leading-relaxed">
                Kategori pengeluaran mana yang paling besar dan perlu ditekan?
            </div>
            <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-100 hover:bg-slate-100 transition-colors cursor-pointer text-sm leading-relaxed">
                Apa saran sederhana supaya cash flow saya lebih sehat?
            </div>
        </div>
    </div>
</div>
@endsection