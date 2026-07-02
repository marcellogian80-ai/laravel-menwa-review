<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <div>
                        <h1 class="text-3xl font-black text-white tracking-tight">Jadwal Latihan</h1>
                        <p class="text-emerald-100/80 mt-1 font-medium">Informasi jadwal kegiatan Resimen Mahasiswa Batalyon-5</p>
                    </div>
                </div>
            </div>

            <!-- ========== FILTER ========== -->
            <div class="mb-6">
                <form method="GET" action="{{ route('jadwal.user') }}" id="filterForm" class="flex items-center gap-3 flex-wrap">
                    <span class="text-sm font-bold text-emerald-700">Filter Status:</span>
                    <select name="filter" id="filterSelect" class="px-4 py-2 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all text-sm text-slate-700">
                        <option value="">Semua</option>
                        <option value="terlaksana" {{ request('filter') == 'terlaksana' ? 'selected' : '' }}>Terlaksana</option>
                        <option value="belum_terlaksana" {{ request('filter') == 'belum_terlaksana' ? 'selected' : '' }}>Belum Terlaksana</option>
                    </select>
                </form>
                @if(request('filter'))
                    <a href="{{ route('jadwal.user') }}" class="text-sm text-red-500 hover:text-red-700 font-bold">
                        <i data-lucide="x-circle" class="w-4 h-4 inline"></i> Reset Filter
                    </a>
                @endif
            </div>

            <!-- ========== DAFTAR JADWAL (TABEL 3 KOLOM) ========== -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Daftar Jadwal</h3>
                    </div>
                </div>
                
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full divide-y divide-emerald-100">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Kegiatan</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Jadwal Pelaksanaan</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($jadwals as $j)
                                @php
                                    $today = \Carbon\Carbon::now()->startOfDay();
                                    $jadwalDate = \Carbon\Carbon::parse($j->tanggal)->startOfDay();
                                    $status = $jadwalDate < $today ? 'Terlaksana' : 'Belum Terlaksana';
                                    $statusClass = $jadwalDate < $today ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
                                    $statusIcon = $jadwalDate < $today ? '✅' : '⏳';
                                @endphp
                                <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all group">
                                    <!-- Kolom 1: Kegiatan -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="p-2 bg-emerald-100 rounded-xl text-emerald-700">
                                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-bold text-slate-800">{{ $j->nama_kegiatan }}</h4>
                                                @if($j->deskripsi)
                                                    <p class="text-xs text-slate-500 mt-1">{{ $j->deskripsi }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Kolom 2: Jadwal Pelaksanaan (Tanggal + Waktu + Tempat) -->
                                    <td class="px-6 py-4">
                                        <div class="space-y-1 text-sm">
                                            <div class="flex items-center gap-2 text-slate-600">
                                                <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                <span>{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-slate-600">
                                                <i data-lucide="clock" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                <span>{{ substr($j->waktu_mulai, 0, 5) }} - {{ substr($j->waktu_selesai, 0, 5) }} WIB</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-slate-600">
                                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                <span>{{ $j->tempat }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Kolom 3: Status -->
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-full {{ $statusClass }} inline-flex items-center gap-1">
                                            {{ $statusIcon }} {{ $status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-16 text-center">
                                        <i data-lucide="calendar-x" class="w-16 h-16 text-emerald-300 mx-auto mb-4"></i>
                                        <p class="text-slate-400 font-bold text-lg italic">Belum ada jadwal latihan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ========== PAGINATION (TENGAH) ========== -->
            <div class="mt-6 flex justify-center">
                {{ $jadwals->appends(request()->query())->links('pagination::tailwind') }}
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