<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <div>
                        <h1 class="text-3xl font-black text-white tracking-tight">Pengumuman</h1>
                        <p class="text-emerald-100/80 mt-1 font-medium">Informasi resmi Resimen Mahasiswa Batalyon-5</p>
                    </div>
                </div>
            </div>

            <!-- ========== FILTER ========== -->
            <div class="mb-6">
            <form method="GET"
            action="{{ route('pengumuman.user') }}"
            id="filterForm"
            class="flex items-center gap-3 flex-wrap">

            <span class="text-sm font-bold text-emerald-700">
                Urutkan:
            </span>

            <select
                name="sort"
                id="filterSelect"
                class="px-4 py-2 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all text-sm text-slate-700">

                <option value="terbaru"
                    {{ request('sort','terbaru') == 'terbaru' ? 'selected' : '' }}>
                    📌 Terbaru
                </option>

                <option value="terlama"
                    {{ request('sort') == 'terlama' ? 'selected' : '' }}>
                    📜 Terlama
                </option>

            </select>

        </form>

        @if(request()->has('sort'))
        <a href="{{ route('pengumuman.user') }}"
        class="text-sm text-red-500 hover:text-red-700 font-bold">

            <i data-lucide="x-circle"
            class="w-4 h-4 inline"></i>

            Reset Filter

        </a>
        @endif
        </div>

            <!-- ========== DAFTAR PENGUMUMAN (TABEL 3 KOLOM) ========== -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Daftar Pengumuman</h3>
                    </div>
                </div>
                
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full divide-y divide-emerald-100">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Pengumuman</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Informasi</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($pengumuman as $p)
                                @php
                                    $createdAt = \Carbon\Carbon::parse($p->created_at);
                                    $isRecent = $createdAt->diffInDays(now()) <= 7;
                                    $isOld = $createdAt->diffInDays(now()) > 30;
                                @endphp
                                <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all group">
                                    <!-- Kolom 1: Judul + Isi -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-start gap-3">
                                            <div class="p-2 bg-emerald-100 rounded-xl text-emerald-700 mt-1">
                                                <i data-lucide="megaphone" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-bold text-slate-800">{{ $p->judul }}</h4>
                                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $p->isi }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Kolom 2: Pengirim + Tanggal -->
                                    <td class="px-6 py-4">
                                        <div class="space-y-1 text-sm">
                                            <div class="flex items-center gap-2 text-slate-600">
                                                <i data-lucide="user" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                <span>{{ $p->user->name ?? 'Admin' }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-slate-600">
                                                <i data-lucide="clock" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                <span>{{ $createdAt->format('d M Y H:i') }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Kolom 3: Status -->
                                    <td class="px-6 py-4">
                                        @if($isRecent)
                                            <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-blue-100 text-blue-800 inline-flex items-center gap-1">
                                                🔵 Pengumuman Terbaru
                                            </span>
                                        @elseif($isOld)
                                            <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-slate-100 text-slate-700 inline-flex items-center gap-1">
                                                📜 Pengumuman Lama
                                            </span>
                                        @else
                                            <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 inline-flex items-center gap-1">
                                                📢 Pengumuman
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-16 text-center">
                                        <i data-lucide="bell-off" class="w-16 h-16 text-emerald-300 mx-auto mb-4"></i>
                                        <p class="text-slate-400 font-bold text-lg italic">Belum ada pengumuman.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ========== PAGINATION (TENGAH) ========== -->
            <div class="mt-6 flex justify-center">
                {{ $pengumuman->withQueryString()->links('pagination::tailwind') }}
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => { 
            if (typeof lucide !== 'undefined') {
                lucide.createIcons(); 
            }
        });

        // Auto-submit filter saat select berubah
        document.getElementById('filterSelect').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    </script>
</x-app-layout>