<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MENWA YON-V') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@0.545.0/dist/umd/lucide.js"></script>
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="font-sans antialiased bg-slate-50">
<div x-data="{ sidebarOpen: false }" class="min-h-screen flex">

    {{-- ===== SIDEBAR ===== --}}
    <aside
        x-cloak
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-gradient-to-b from-emerald-900 to-emerald-950 text-white
               transform transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 flex flex-col"
    >
        <div class="h-16 flex items-center gap-2 px-6 border-b border-white/10 shrink-0">
            <x-application-logo class="h-8 w-8 fill-current text-emerald-300" />
            <span class="font-bold tracking-wide text-sm">MENWA YON-V</span>
        </div>

        <nav class="flex-1 overflow-y-auto p-4 space-y-1">
            @auth
                @if(Auth::user()->role === 'admin')
                    <x-sidebar-link :href="route('dashboard')" icon="layout-dashboard" :active="request()->routeIs('dashboard')">Dashboard</x-sidebar-link>
                    <x-sidebar-link :href="route('anggota.index')" icon="users" :active="request()->routeIs('anggota.*')">Data Anggota</x-sidebar-link>
                    <x-sidebar-link :href="route('jadwal.index')" icon="calendar" :active="request()->routeIs('jadwal.*')">Jadwal</x-sidebar-link>
                    <x-sidebar-link :href="route('pengumuman.index')" icon="megaphone" :active="request()->routeIs('pengumuman.*')">Pengumuman</x-sidebar-link>
                    <x-sidebar-link :href="route('absensi.index')" icon="clipboard-check" :active="request()->routeIs('absensi.index') || request()->routeIs('absensi.edit')">Laporan Absensi</x-sidebar-link>
                @else
                    <x-sidebar-link :href="route('dashboard')" icon="layout-dashboard" :active="request()->routeIs('dashboard')">Dashboard</x-sidebar-link>
                    <x-sidebar-link :href="route('jadwal.user')" icon="calendar-days" :active="request()->routeIs('jadwal.user')">Jadwal Latihan</x-sidebar-link>
                    <x-sidebar-link :href="route('pengumuman.user')" icon="megaphone" :active="request()->routeIs('pengumuman.user')">Pengumuman</x-sidebar-link>
                    <x-sidebar-link :href="route('absensi.create')" icon="check-square" :active="request()->routeIs('absensi.create')">Form Absensi</x-sidebar-link>
                    <x-sidebar-link :href="route('absensi.riwayat')" icon="history" :active="request()->routeIs('absensi.riwayat')">Riwayat Absensi</x-sidebar-link>
                @endif
            @endauth
        </nav>

        <div class="p-5 border-t border-white/10 text-center shrink-0">
            <p class="text-[11px] uppercase tracking-widest text-emerald-300/80 font-bold">Motto Komando</p>
            <p class="text-sm italic text-white/90 mt-1">"Widya Castrena Dharmasiddha"</p>
        </div>
    </aside>

    {{-- Overlay saat sidebar terbuka di HP --}}
    <div
        x-show="sidebarOpen" x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/50 z-30 lg:hidden"
    ></div>

    {{-- ===== KOLOM KANAN: HEADER + BODY + FOOTER ===== --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- ===== HEADER / TOPBAR ===== --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 -ml-2 rounded-md text-slate-600 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-slate-800 truncate">
                    {{ $header ?? 'Dashboard' }}
                </h1>
            </div>

            @auth
                <div class="relative shrink-0" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 text-slate-700 hover:text-emerald-700 transition">
                        <span class="hidden sm:inline text-sm font-medium">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak @click.away="open = false"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 border border-slate-100">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Profil Saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm text-slate-600 hover:text-emerald-700">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-sm text-slate-600 hover:text-emerald-700">Daftar</a>
                    @endif
                </div>
            @endauth
        </header>

        {{-- ===== BODY (isi tiap halaman muncul di sini) ===== --}}
        <main class="flex-1 p-4 sm:p-6">
            {{ $slot }}
        </main>

        {{-- ===== FOOTER ===== --}}
        <footer class="bg-white border-t border-slate-200 px-4 sm:px-6 py-4 text-center text-xs sm:text-sm text-slate-500 shrink-0">
            © {{ date('Y') }} MENWA Batalyon-5 AKPRIND — Sistem Informasi Keanggotaan
            <span class="mx-1">·</span>
            <a href="{{ route('about') }}" class="hover:text-emerald-600 underline-offset-2 hover:underline">Tentang</a>
        </footer>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
</body>
</html>