<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
           <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <!-- Kiri: Judul -->
                        <div>
                            <h1 class="text-3xl font-black text-white tracking-tight">Jadwal Kegiatan</h1>
                            <p class="text-emerald-100/80 mt-1 font-medium">Kelola jadwal latihan & operasi Batalyon-5</p>
                        </div>
                        <!-- Kanan: Tombol Export PDF + Tambah Jadwal -->
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('jadwal.export') }}"
                                class="group px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-red-600 hover:to-red-700 transition-all duration-300 flex items-center gap-2">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                Export PDF
                            </a>
                            <a href="{{ route('jadwal.create') }}" class="group px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300 flex items-center gap-2">
                                <i data-lucide="calendar-plus" class="w-4 h-4 group-hover:rotate-12 transition-transform"></i>
                                Tambah Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Pencarian -->
            <div class="mb-6">
                <form method="GET" action="{{ route('jadwal.index') }}" id="searchForm" class="flex items-center gap-3">
                    <div class="relative flex-1 max-w-md">
                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4"></i>
                        <input type="text" name="search" id="searchInput"
                               placeholder="Cari jadwal berdasarkan nama kegiatan atau tempat..."
                               value="{{ request('search') }}"
                               class="w-full pl-9 pr-3 py-2 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all text-slate-700 text-sm">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-yellow-500 text-black rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all">
                        <i data-lucide="search" class="w-4 h-4 inline mr-1"></i> Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('jadwal.index') }}" class="text-sm text-red-500 hover:text-red-700 font-bold">
                            <i data-lucide="x-circle" class="w-4 h-4 inline"></i> Reset
                        </a>
                    @endif
                </form>
                @if(request('search'))
                    <p class="text-sm text-gray-600 mt-2">
                        Menampilkan <strong>{{ $jadwals->total() }}</strong> hasil pencarian untuk "<strong>{{ request('search') }}</strong>"
                    </p>
                @endif
            </div>

            <!-- Tabel Jadwal -->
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
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Tempat</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-black text-emerald-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @foreach($jadwals as $j)
                            <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all group">
                                <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $j->nama_kegiatan }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-600">{{ substr($j->waktu_mulai, 0, 5) }} - {{ substr($j->waktu_selesai, 0, 5) }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $j->tempat }}</td>
                                
                                <!-- Status -->
                                <td class="px-6 py-4 text-sm">
                                    @php
                                        $today = \Carbon\Carbon::now()->startOfDay();
                                        $jadwalDate = \Carbon\Carbon::parse($j->tanggal)->startOfDay();
                                    @endphp
                                    @if($jadwalDate < $today)
                                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">
                                            ✅ Terlaksana
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">
                                            ⏳ Belum Terlaksana
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('jadwal.edit', $j->id) }}" class="p-2 bg-amber-100 rounded-xl text-amber-700 hover:bg-amber-500 hover:text-white transition-all">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-red-100 rounded-xl text-red-700 hover:bg-red-500 hover:text-white transition-all" onclick="return confirm('Yakin hapus jadwal ini?')">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- ========== PAGINATION ========== -->
                    <div class="mt-6 flex justify-center">
                        {{ $jadwals->appends(request()->query())->links('pagination::tailwind') }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');

            if (searchInput && searchForm) {
                let timeout = null;
                searchInput.addEventListener('keyup', function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(function() {
                        searchForm.submit();
                    }, 500);
                });
            }
        });
    </script>
</x-app-layout>