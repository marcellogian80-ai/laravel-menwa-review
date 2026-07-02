<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Riwayat Absensi</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Catatan kehadiran Anda dalam kegiatan latihan</p>
                </div>
            </div>

            <!-- Daftar Riwayat -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Riwayat Kehadiran</h3>
                    </div>
                </div>
                <div class="divide-y divide-emerald-100 p-4">
                    @forelse($absensis as $a)
                    <div class="p-5 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all rounded-2xl">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="p-2 rounded-xl 
                                        {{ $a->status == 'hadir' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                        {{ $a->status == 'izin' ? 'bg-amber-100 text-amber-700' : '' }}
                                        {{ $a->status == 'sakit' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $a->status == 'alpha' ? 'bg-red-100 text-red-700' : '' }}">
                                        <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                                    </div>
                                    <h4 class="text-lg font-black text-slate-800">{{ $a->jadwal->nama_kegiatan }}</h4>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                        <span>{{ \Carbon\Carbon::parse($a->jadwal->tanggal)->format('d M Y') }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        <span>{{ \Carbon\Carbon::parse($a->waktu_absen)->format('d M Y H:i') }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-3 py-1 text-xs font-black rounded-full
                                            {{ $a->status == 'hadir' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                            {{ $a->status == 'izin' ? 'bg-amber-100 text-amber-700' : '' }}
                                            {{ $a->status == 'sakit' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $a->status == 'alpha' ? 'bg-red-100 text-red-700' : '' }}">
                                            {{ strtoupper($a->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-16 text-center">
                        <i data-lucide="clipboard-list" class="w-20 h-20 text-emerald-300 mx-auto mb-4"></i>
                        <p class="text-slate-400 font-bold text-lg italic">Belum ada riwayat absensi.</p>
                        <p class="text-slate-400 text-sm mt-2">Silakan lakukan absensi pada jadwal yang tersedia.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => { lucide.createIcons(); });
    </script>
</x-app-layout>