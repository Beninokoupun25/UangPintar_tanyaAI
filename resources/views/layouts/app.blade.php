<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UangPintar') - AI Financial Coach UMKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            background:
                radial-gradient(circle at top left, rgba(16, 185, 129, 0.14), transparent 30%),
                radial-gradient(circle at top right, rgba(15, 23, 42, 0.06), transparent 28%),
                linear-gradient(180deg, #f8fafc 0%, #eef6f3 100%);
        }
        .sidebar-link { @apply flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition-all duration-200; }
        .sidebar-link.active { @apply bg-slate-900 text-white shadow-lg shadow-slate-900/10; }
        .sidebar-link:not(.active) { @apply text-slate-600 hover:bg-white hover:text-slate-900; }
        .card { @apply rounded-[28px] border border-white/80 bg-white/90 p-5 shadow-xl shadow-slate-200/60 backdrop-blur sm:p-6; }
        .btn-primary { @apply inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 font-medium text-white shadow-lg shadow-slate-900/10 transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-500 hover:shadow-emerald-200; }
        .btn-secondary { @apply inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 font-medium text-slate-700 ring-1 ring-slate-200 transition-all duration-200 hover:bg-slate-50; }
        .badge-income { @apply rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-100; }
        .badge-expense { @apply rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-red-100; }
        .form-input { @apply w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition duration-200 focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100; }
        .form-label { @apply mb-1.5 block text-sm font-medium text-slate-700; }
        .glass-panel { @apply rounded-[28px] border border-white/70 bg-white/70 shadow-xl shadow-slate-200/40 backdrop-blur; }
        .metric-glow { @apply absolute inset-x-0 top-0 h-20 rounded-t-[28px] bg-gradient-to-r from-emerald-200/50 via-transparent to-sky-200/40 blur-2xl; }
    </style>
</head>
<body class="min-h-screen text-slate-800">
<div class="min-h-screen lg:flex">
    <aside class="glass-panel fixed inset-y-3 left-3 z-40 hidden w-[272px] overflow-hidden lg:flex lg:flex-col">
        <div class="border-b border-slate-100/80 p-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 shadow-lg shadow-emerald-200">
                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-slate-900">UangPintar</h1>
                    <p class="text-xs text-slate-400">Dashboard usaha modern</p>
                </div>
            </div>
        </div>

        <div class="border-b border-slate-100/80 px-5 py-5">
            <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-700 p-4 text-white shadow-lg shadow-slate-900/10">
                <p class="text-xs uppercase tracking-[0.24em] text-emerald-100/80">Usaha kamu</p>
                <p class="mt-3 truncate text-base font-semibold">{{ auth()->user()->nama_usaha ?? auth()->user()->name }}</p>
                <p class="mt-1 truncate text-xs text-emerald-100/80">{{ auth()->user()->jenis_usaha ?? '' }}</p>
            </div>
        </div>

        <nav class="flex-1 space-y-2 p-4">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('transactions.index') }}" class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                Transaksi
            </a>
            <a href="{{ route('transactions.create') }}" class="sidebar-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                Catat Transaksi
            </a>
            <a href="{{ route('chat.index') }}" class="sidebar-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/></svg>
                Tanya AI
            </a>
        </nav>

        <div class="border-t border-slate-100/80 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-red-500 hover:bg-red-50">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-3 sm:p-5 lg:ml-[296px] lg:p-8">
        <div class="glass-panel sticky top-3 z-30 mb-5 flex items-center justify-between px-4 py-3 lg:hidden">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 text-white shadow-md shadow-emerald-200">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->nama_usaha ?? auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ auth()->user()->jenis_usaha ?? 'UMKM' }}</p>
                </div>
            </div>
            <button type="button" id="mobile-menu-toggle" class="rounded-2xl bg-slate-900 px-3 py-2 text-sm font-medium text-white shadow-lg shadow-slate-900/10">
                Menu
            </button>
        </div>

        <div id="mobile-menu" class="glass-panel mb-5 hidden overflow-hidden p-3 lg:hidden">
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('transactions.index') }}" class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">Transaksi</a>
                <a href="{{ route('transactions.create') }}" class="sidebar-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}">Catat Transaksi</a>
                <a href="{{ route('chat.index') }}" class="sidebar-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">Tanya AI</a>
            </nav>
        </div>

        @if(session('success'))
            <div class="mb-6 flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                <svg class="h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50/90 px-4 py-3 text-sm text-red-800 shadow-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
<script>
const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');

if (mobileMenuToggle && mobileMenu) {
    mobileMenuToggle.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
}
</script>
</body>
</html>
