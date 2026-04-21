@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
<p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-500">Masuk</p>
<h1 class="mt-3 text-3xl font-bold text-slate-900">Lanjut kelola keuangan usahamu.</h1>
<p class="mt-3 text-sm leading-6 text-slate-500">Masuk untuk melihat dashboard, mencatat transaksi, dan bertanya ke AI keuangan.</p>

<form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
    @csrf
    <div>
        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="form-input" placeholder="nama@usaha.com">
    </div>

    <div>
        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
        <input id="password" name="password" type="password" required class="form-input" placeholder="Masukkan password">
    </div>

    <label class="flex items-center gap-3 text-sm text-slate-600">
        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-500">
        Ingat saya
    </label>

    <button type="submit" class="btn-primary w-full">Masuk</button>
</form>

<p class="mt-6 text-sm text-slate-500">
    Belum punya akun?
    <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Daftar sekarang</a>
</p>
@endsection
