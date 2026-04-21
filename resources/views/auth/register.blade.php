@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
<p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-500">Daftar</p>
<h1 class="mt-3 text-3xl font-bold text-slate-900">Buat akun UMKM kamu.</h1>
<p class="mt-3 text-sm leading-6 text-slate-500">Mulai catat pemasukan, pengeluaran, dan dapatkan insight sederhana dari AI.</p>

<form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
    @csrf
    <div>
        <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Nama pemilik</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required class="form-input" placeholder="Nama lengkap">
    </div>

    <div>
        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="form-input" placeholder="nama@usaha.com">
    </div>

    <div>
        <label for="nama_usaha" class="mb-2 block text-sm font-medium text-slate-700">Nama usaha</label>
        <input id="nama_usaha" name="nama_usaha" type="text" value="{{ old('nama_usaha') }}" required class="form-input" placeholder="Contoh: Kopi Nusantara">
    </div>

    <div>
        <label for="jenis_usaha" class="mb-2 block text-sm font-medium text-slate-700">Jenis usaha</label>
        <input id="jenis_usaha" name="jenis_usaha" type="text" value="{{ old('jenis_usaha') }}" required class="form-input" placeholder="Contoh: Kuliner">
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
            <input id="password" name="password" type="password" required class="form-input" placeholder="Minimal 8 karakter">
        </div>
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="form-input" placeholder="Ulangi password">
        </div>
    </div>

    <button type="submit" class="btn-primary w-full">Buat akun</button>
</form>

<p class="mt-6 text-sm text-slate-500">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Masuk di sini</a>
</p>
@endsection
