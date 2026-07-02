<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Laporan Absensi</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Monitoring kehadiran seluruh anggota</p>
                </div>
            </div>

            <!-- Tabel Absensi dengan Aksi Edit & Hapus -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Data Absensi</h3>
                    </div>
                </div>
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full divide-y divide-emerald-100">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Anggota</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Kegiatan</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Waktu Absen</th>
                                <th class="px-6 py-4 text-left text-xs font-black text-emerald-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-black text-emerald-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($absensis as $a)
                            <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all group">
                                <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $a->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $a->jadwal->nama_kegiatan }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ \Carbon\Carbon::parse($a->jadwal->tanggal)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-600">{{ \Carbon\Carbon::parse($a->waktu_absen)->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-black rounded-full
                                        {{ $a->status == 'hadir' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                        {{ $a->status == 'izin' ? 'bg-amber-100 text-amber-700' : '' }}
                                        {{ $a->status == 'sakit' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $a->status == 'alpha' ? 'bg-red-100 text-red-700' : '' }}">
                                        {{ strtoupper($a->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Edit (sementara pakai #, nanti akan diperbaiki) -->
                                        <a href="{{ route('absensi.edit', $a->id) }}" class="p-2 bg-amber-100 rounded-xl text-amber-700 hover:bg-amber-500 hover:text-white transition-all">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                    <form action="{{ route('absensi.destroy', $a->id) }}" method="POST" class="inline">
                                        @csrf
                                         @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-100 rounded-xl text-red-700 hover:bg-red-500 hover:text-white transition-all" onclick="return confirm('Yakin hapus absensi ini?')">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <i data-lucide="bar-chart-2" class="w-12 h-12 mx-auto mb-3 text-emerald-300"></i>
                                    <p>Belum ada data absensi.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => { 
            if (typeof lucide !== 'undefined') {
                lucide.createIcons(); 
            }
        });
    </script>
</x-app-layout>