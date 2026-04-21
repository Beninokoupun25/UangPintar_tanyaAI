<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') - UangPintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .form-input { @apply w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100; }
        .btn-primary { @apply inline-flex items-center justify-center rounded-xl bg-emerald-500 px-5 py-3 font-medium text-white transition hover:bg-emerald-600; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-slate-100">
    <div class="mx-auto flex min-h-screen max-w-6xl items-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid w-full overflow-hidden rounded-3xl border border-white/70 bg-white/90 shadow-2xl shadow-slate-200 backdrop-blur lg:grid-cols-[1.1fr_0.9fr]">
            <section class="hidden bg-slate-900 p-10 text-white lg:block">
                <div class="max-w-md">
                    <p class="mb-4 inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">UangPintar</p>
                    <h1 class="text-4xl font-bold leading-tight">Kelola arus kas UMKM dengan lebih tenang.</h1>
                    <p class="mt-4 text-sm leading-7 text-slate-300">Catat transaksi, pantau performa usaha, dan tanya AI keuangan dalam satu dashboard yang sederhana.</p>
                </div>
            </section>
            <section class="p-6 sm:p-8 lg:p-10">
                <div class="mx-auto max-w-md">
                    @if(session('success'))
                        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @yield('content')
                </div>
            </section>
        </div>
    </div>
</body>
</html>
