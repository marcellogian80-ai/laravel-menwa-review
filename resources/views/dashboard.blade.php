<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(Auth::user()->role == 'admin')
                <div class="relative overflow-hidden mb-12 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-10 shadow-2xl border border-emerald-500/20">
                    <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl animate-pulse" style="animation-delay: -1s;"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 to-violet-500/10 backdrop-blur-sm"></div>

                    <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-8">
                        <div class="text-center lg:text-left">
                            <div class="inline-flex items-center gap-3 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-2xl border border-white/30 mb-4">
                                <div class="w-3 h-3 bg-emerald-400 rounded-full animate-ping"></div>
                                <span class="text-sm font-bold text-white uppercase tracking-wider">MENWA YON-V AKPRIND</span>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center gap-5 lg:items-center">
                                @if(Auth::user()->foto)
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Foto Profil" class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover border-2 border-emerald-400 shadow-xl shrink-0">
                                @else
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-emerald-300 border-2 border-white/20 shadow-xl shrink-0">
                                        <i data-lucide="user" class="w-8 h-8 sm:w-10 sm:h-10"></i>
                                    </div>
                                @endif
                                <div class="text-center sm:text-left">
                                    <h1 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-white to-emerald-100 bg-clip-text text-transparent tracking-tight leading-tight">
                                        Selamat Datang, 
                                        <span class="block sm:inline bg-gradient-to-r from-emerald-400 via-emerald-300 to-violet-400 bg-clip-text text-transparent drop-shadow-lg">
                                            {{ Auth::user()->name }}
                                        </span>
                                    </h1>
                                </div>
                            </div>

                            <p class="mt-6 text-emerald-100/90 text-xl font-semibold bg-emerald-900/30 px-6 py-3 rounded-2xl inline-block backdrop-blur-sm border border-emerald-400/30">
                                <i data-lucide="shield" class="w-5 h-5 inline mr-2"></i>
                                Sistem Komando Digital
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-4 bg-white/15 backdrop-blur-lg px-8 py-4 rounded-3xl border border-white/25 shadow-2xl">
                            <div class="p-3 bg-gradient-to-br from-emerald-400 to-violet-400 rounded-2xl shadow-lg">
                                <i data-lucide="shield-check" class="w-7 h-7 text-emerald-900"></i>
                            </div>
                            <div class="text-center sm:text-left">
                                <p class="text-xs text-emerald-200 uppercase tracking-widest font-bold">Status Otoritas</p>
                                <p class="text-2xl font-black bg-gradient-to-r from-emerald-300 to-violet-300 bg-clip-text text-transparent">
                                    {{ strtoupper(Auth::user()->role) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="relative overflow-hidden mb-12 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-10 shadow-2xl border border-emerald-500/20">
                    <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl animate-pulse" style="animation-delay: -1s;"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 to-violet-500/10 backdrop-blur-sm"></div>

                    <div class="relative z-10 flex flex-col sm:flex-row items-center justify-center gap-6">
                        @if(Auth::user()->foto)
                            <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Foto Profil" class="w-20 h-20 rounded-full object-cover border-4 border-emerald-400 shadow-xl">
                        @else
                            <div class="w-20 h-20 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-emerald-300 border-4 border-white/20 shadow-xl">
                                <i data-lucide="user" class="w-10 h-10"></i>
                            </div>
                        @endif
                        <div class="text-center sm:text-left">
                            <p class="text-sm text-emerald-200 uppercase tracking-widest font-bold">Anggota Aktif</p>
                            <h1 class="text-3xl lg:text-4xl font-black text-white">
                                {{ Auth::user()->name }}
                            </h1>
                            <p class="text-emerald-100/80 text-sm mt-1">MENWA YON-V AKPRIND</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-500/20 backdrop-blur-sm border-l-4 border-green-500 text-green-100 p-4 rounded-2xl mb-6 flex items-center gap-3">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/20 backdrop-blur-sm border-l-4 border-red-500 text-red-100 p-4 rounded-2xl mb-6 flex items-center gap-3">
                    <i data-lucide="alert-circle" class="w-6 h-6 text-red-400"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-10">
                    
                    @if(Auth::user()->role == 'admin')
                        <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 p-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                                <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Statistik Anggota per Program Studi</h3>
                            </div>
                            <canvas id="prodiChart" width="400" height="200" style="max-height: 300px;"></canvas>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
                            <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-emerald-100/50 hover:border-emerald-400 transition-all duration-500 hover:-translate-y-2">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl group-hover:from-emerald-600 group-hover:to-violet-600 shadow-lg transition-all">
                                        <i data-lucide="users" class="w-7 h-7 text-white"></i>
                                    </div>
                                    <span class="text-xs font-black text-emerald-500 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">Live Data</span>
                                </div>
                                <div>
                                    <h3 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-slate-800 to-emerald-800 bg-clip-text text-transparent mb-2">
                                        {{ App\Models\User::where('role', 'anggota')->count() }}
                                    </h3>
                                    <p class="text-lg font-bold text-slate-600 group-hover:text-emerald-700 transition-colors">Total Anggota</p>
                                </div>
                            </div>

                            <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-violet-100/50 hover:border-violet-400 transition-all duration-500 hover:-translate-y-2">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="p-4 bg-gradient-to-br from-violet-500 to-violet-600 rounded-2xl group-hover:from-violet-600 group-hover:to-emerald-600 shadow-lg transition-all">
                                        <i data-lucide="calendar" class="w-7 h-7 text-white"></i>
                                    </div>
                                    <span class="text-xs font-black text-violet-500 uppercase tracking-widest bg-violet-100 px-3 py-1 rounded-full">Live Data</span>
                                </div>
                                <div>
                                    <h3 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-slate-800 to-violet-800 bg-clip-text text-transparent mb-2">
                                        {{ App\Models\Jadwal::count() }}
                                    </h3>
                                    <p class="text-lg font-bold text-slate-600 group-hover:text-violet-700 transition-colors">Jadwal Aktif</p>
                                </div>
                            </div>

                            <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-emerald-100/50 hover:border-emerald-400 transition-all duration-500 hover:-translate-y-2">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="p-4 bg-gradient-to-br from-emerald-400 to-emerald-500 rounded-2xl group-hover:from-emerald-500 group-hover:to-violet-500 shadow-lg transition-all">
                                        <i data-lucide="megaphone" class="w-7 h-7 text-white"></i>
                                    </div>
                                    <span class="text-xs font-black text-emerald-500 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-full">Live Data</span>
                                </div>
                                <div>
                                    <h3 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-slate-800 to-emerald-800 bg-clip-text text-transparent mb-2">
                                        {{ App\Models\Pengumuman::count() }}
                                    </h3>
                                    <p class="text-lg font-bold text-slate-600 group-hover:text-emerald-700 transition-colors">Pengumuman</p>
                                </div>
                            </div>

                            <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-violet-100/50 hover:border-violet-400 transition-all duration-500 hover:-translate-y-2">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="p-4 bg-gradient-to-br from-violet-400 to-violet-500 rounded-2xl group-hover:from-violet-500 group-hover:to-emerald-500 shadow-lg transition-all">
                                        <i data-lucide="clipboard-check" class="w-7 h-7 text-white"></i>
                                    </div>
                                    <span class="text-xs font-black text-violet-500 uppercase tracking-widest bg-violet-100 px-3 py-1 rounded-full">Live Data</span>
                                </div>
                                <div>
                                    <h3 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-slate-800 to-violet-800 bg-clip-text text-transparent mb-2">
                                        {{ App\Models\Absensi::count() }}
                                    </h3>
                                    <p class="text-lg font-bold text-slate-600 group-hover:text-violet-700 transition-colors">Absensi Tercatat</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                            <div class="p-8 border-b border-emerald-100/50 flex justify-between items-center bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                                <div class="flex items-center gap-4">
                                    <div class="w-3 h-12 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full shadow-lg"></div>
                                    <div>
                                        <h3 class="text-2xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Personel Terbaru</h3>
                                        <p class="text-emerald-600 font-bold text-sm uppercase tracking-wider">Komando Aktif</p>
                                    </div>
                                </div>
                                <a href="{{ route('anggota.index') }}" class="group px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-3xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300 transform">
                                    <i data-lucide="users" class="w-4 h-4 inline mr-2 group-hover:-translate-x-1 transition-transform"></i>
                                    Management Panel
                                </a>
                            </div>
                            <div class="p-4 divide-y divide-emerald-100/50">
                                @php $latestAnggota = App\Models\User::where('role', 'anggota')->latest()->take(5)->get(); @endphp
                                @forelse($latestAnggota as $a)
                                <div class="flex items-center justify-between p-6 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-violet-50 transition-all duration-300 group">
                                    <div class="flex items-center gap-5">
                                        <div class="relative">
                                            <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-violet-500 rounded-3xl flex items-center justify-center text-white font-black text-xl shadow-2xl border-4 border-white/50 group-hover:scale-110 transition-all duration-300">
                                                {{ substr($a->name, 0, 2) }}
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-xl font-black text-slate-800 group-hover:text-emerald-700 transition-all">{{ $a->name }}</p>
                                            <p class="text-sm font-bold text-emerald-600 mt-1">{{ $a->nim ?? 'N/A' }} • {{ $a->prodi ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-black px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-2xl uppercase tracking-widest shadow-lg group-hover:from-emerald-600 group-hover:to-violet-600 transition-all">Active</span>
                                    </div>
                                </div>
                                @empty
                                <div class="p-16 text-center">
                                    <i data-lucide="users" class="w-16 h-16 text-emerald-300 mx-auto mb-4"></i>
                                    <p class="text-slate-400 font-bold text-lg italic">Belum ada data personel yang terdaftar.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>

                    @else
                        @php
                            $today = now()->format('Y-m-d');
                            $tomorrow = now()->addDay()->format('Y-m-d');
                            
                            // Ambil semua jadwal hari ini, urutkan berdasarkan waktu mulai
                            $jadwalHariIni = App\Models\Jadwal::where('tanggal', $today)
                                ->orderBy('waktu_mulai', 'asc')
                                ->get();
                            
                            // Ambil semua jadwal besok, urutkan berdasarkan waktu mulai
                            $jadwalBesok = App\Models\Jadwal::where('tanggal', $tomorrow)
                                ->orderBy('waktu_mulai', 'asc')
                                ->get();
                            
                            // Tentukan jadwal terdekat yang akan ditampilkan
                            $jadwalTerdekat = null;
                            $label = null;
                            $allJadwal = collect();
                            
                            if ($jadwalHariIni->isNotEmpty()) {
                                $jadwalTerdekat = $jadwalHariIni->first();
                                $label = 'HARI INI! 🔥';
                                $allJadwal = $jadwalHariIni;
                            } elseif ($jadwalBesok->isNotEmpty()) {
                                $jadwalTerdekat = $jadwalBesok->first();
                                $label = 'BESOK 📅';
                                $allJadwal = $jadwalBesok;
                            }
                        @endphp

                        @if($jadwalTerdekat)
                            <div class="bg-gradient-to-r from-yellow-500 to-amber-500 rounded-3xl p-6 shadow-2xl border border-yellow-300/30 mb-8">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-4 mb-2">
                                            <div class="p-3 bg-white/20 backdrop-blur-sm rounded-2xl">
                                                <i data-lucide="calendar" class="w-8 h-8 text-white"></i>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="text-xs font-black text-white uppercase tracking-widest bg-black/20 px-3 py-1 rounded-full">
                                                        {{ $label }}
                                                    </span>
                                                    <span class="text-white/80 text-sm">{{ \Carbon\Carbon::parse($jadwalTerdekat->tanggal)->format('d M Y') }}</span>
                                                </div>
                                                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $jadwalTerdekat->nama_kegiatan }}</h3>
                                                <p class="text-white/80 text-sm mt-1">
                                                    🕐 {{ substr($jadwalTerdekat->waktu_mulai, 0, 5) }} - {{ substr($jadwalTerdekat->waktu_selesai, 0, 5) }} 
                                                    📍 {{ $jadwalTerdekat->tempat }}
                                                </p>
                                            </div>
                                        </div>
                                        @if($allJadwal->count() > 1)
                                            <div class="mt-3 ml-14">
                                                <p class="text-white/70 text-xs font-bold uppercase tracking-wider">+ {{ $allJadwal->count() - 1 }} jadwal lainnya hari ini</p>
                                            </div>
                                        @endif
                                    </div>
                                    <a href="{{ route('absensi.create') }}" 
                                       class="px-6 py-3 bg-white text-amber-700 rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:bg-amber-50 transition-all duration-300 flex items-center gap-2 shrink-0">
                                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                                        Absen Sekarang
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-3xl p-6 shadow-2xl border border-emerald-400/30 mb-8">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                    <div class="p-3 bg-white/20 backdrop-blur-sm rounded-2xl">
                                        <i data-lucide="calendar-x" class="w-8 h-8 text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-white">Tenang, tidak ada jadwal hari ini.</h3>
                                        <p class="text-emerald-100/80 text-sm">Nikmati waktu luangmu! 💪</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @php
                            $user = Auth::user();
                            $totalJadwalBulanIni = App\Models\Jadwal::whereMonth('tanggal', now()->month)
                                ->whereYear('tanggal', now()->year)
                                ->count();
                            
                            $totalAbsensiBulanIni = App\Models\Absensi::where('user_id', $user->id)
                                ->whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->count();
                            
                            $absensiTerakhir = App\Models\Absensi::where('user_id', $user->id)
                                ->latest()
                                ->first();
                            
                            // LOGIKA HITUNG PENGUMUMAN BARU (LANGKAH 1)
                            $pengumumanBaruCount = 0;
                            if (session()->has('last_checked_announcement')) {
                                $lastChecked = session('last_checked_announcement');
                                $pengumumanBaruCount = App\Models\Pengumuman::where('created_at', '>', $lastChecked)->count();
                            } else {
                                $pengumumanBaruCount = App\Models\Pengumuman::count();
                            }
                        @endphp

                        <div class="bg-gradient-to-br from-emerald-900 to-emerald-800 rounded-3xl p-6 shadow-2xl border border-emerald-500/20">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div>
                                    <h2 class="text-2xl font-bold text-white">
                                        Halo, <span class="text-yellow-400">{{ $user->name }}</span>! 
                                    </h2>
                                    <p class="text-emerald-100/80 mt-1">Selamat datang kembali di Sistem Informasi MENWA YON-V.</p>
                                </div>
                                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-2xl border border-white/20">
                                    <span class="text-xs text-emerald-200 uppercase tracking-widest font-bold">Anggota Aktif</span>
                                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/10 hover:bg-white/20 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-yellow-500/20 rounded-xl">
                                            <i data-lucide="calendar" class="w-5 h-5 text-yellow-400"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-white">{{ $totalJadwalBulanIni }}</div>
                                            <div class="text-xs text-emerald-200">Total Jadwal Bulan Ini</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/10 hover:bg-white/20 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-emerald-500/20 rounded-xl">
                                            <i data-lucide="clipboard-check" class="w-5 h-5 text-emerald-400"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-white">{{ $totalAbsensiBulanIni }}</div>
                                            <div class="text-xs text-emerald-200">Absensi Bulan Ini</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/10 hover:bg-white/20 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-amber-500/20 rounded-xl">
                                            <i data-lucide="bell" class="w-5 h-5 text-amber-400"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-white">{{ $pengumumanBaruCount }}</div>
                                            <div class="text-xs text-emerald-200">Pengumuman Belum Dibaca</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($absensiTerakhir)
                                <div class="mt-4 flex items-center gap-3 bg-white/5 backdrop-blur-sm px-4 py-3 rounded-2xl border border-white/10">
                                    <i data-lucide="clock" class="w-4 h-4 text-emerald-300"></i>
                                    <span class="text-sm text-emerald-100">
                                        Absensi terakhir: <strong class="text-white">{{ $absensiTerakhir->jadwal->nama_kegiatan ?? 'Kegiatan' }}</strong>
                                        pada <strong class="text-white">{{ \Carbon\Carbon::parse($absensiTerakhir->created_at)->format('d M Y H:i') }}</strong>
                                        dengan status
                                        <span class="px-2 py-0.5 rounded-full text-xs font-bold
                                            {{ $absensiTerakhir->status == 'hadir' ? 'bg-green-500/30 text-green-300' : '' }}
                                            {{ $absensiTerakhir->status == 'izin' ? 'bg-amber-500/30 text-amber-300' : '' }}
                                            {{ $absensiTerakhir->status == 'sakit' ? 'bg-blue-500/30 text-blue-300' : '' }}
                                            {{ $absensiTerakhir->status == 'alpha' ? 'bg-red-500/30 text-red-300' : '' }}
                                        ">{{ strtoupper($absensiTerakhir->status) }}</span>
                                    </span>
                                </div>
                            @else
                                <div class="mt-4 flex items-center gap-3 bg-white/5 backdrop-blur-sm px-4 py-3 rounded-2xl border border-white/10">
                                    <i data-lucide="info" class="w-4 h-4 text-emerald-300"></i>
                                    <span class="text-sm text-emerald-100">Anda belum pernah melakukan absensi. Yuk, ikuti jadwal latihan!</span>
                                </div>
                            @endif
                        </div>

                        @php
                            $totalAbsensi = App\Models\Absensi::where('user_id', Auth::id())->count();
                            $hadir = App\Models\Absensi::where('user_id', Auth::id())->where('status', 'hadir')->count();
                            $izin = App\Models\Absensi::where('user_id', Auth::id())->where('status', 'izin')->count();
                            $sakit = App\Models\Absensi::where('user_id', Auth::id())->where('status', 'sakit')->count();
                            $alpha = App\Models\Absensi::where('user_id', Auth::id())->where('status', 'alpha')->count();
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-emerald-100/50 hover:border-emerald-400 hover:shadow-emerald-500/10 hover:bg-emerald-50/50 transition-all duration-500 transform hover:-translate-y-2">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl group-hover:from-emerald-600 group-hover:to-violet-600 shadow-lg transition-all">
                                        <i data-lucide="calendar-days" class="w-7 h-7 text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-slate-800 to-emerald-800 bg-clip-text text-transparent mb-2">
                                        {{ App\Models\Jadwal::where('tanggal', '>=', now())->count() }}
                                    </h3>
                                    <p class="text-lg font-bold text-slate-600 group-hover:text-emerald-700 transition-colors">Jadwal Mendatang</p>
                                    <a href="{{ route('jadwal.user') }}" class="inline-block mt-3 text-emerald-600 hover:text-emerald-800 text-sm font-bold">Lihat Jadwal →</a>
                                </div>
                            </div>

                            <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-violet-100/50 hover:border-violet-400 hover:shadow-violet-500/10 hover:bg-violet-50/50 transition-all duration-500 transform hover:-translate-y-2">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="p-4 bg-gradient-to-br from-violet-500 to-violet-600 rounded-2xl group-hover:from-violet-600 group-hover:to-emerald-600 shadow-lg transition-all">
                                        <i data-lucide="megaphone" class="w-7 h-7 text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="text-4xl lg:text-5xl font-black bg-gradient-to-r from-slate-800 to-violet-800 bg-clip-text text-transparent mb-2">
                                        {{ App\Models\Pengumuman::count() }}
                                    </h3>
                                    <p class="text-lg font-bold text-slate-600 group-hover:text-violet-700 transition-colors">Pengumuman</p>
                                    <a href="{{ route('pengumuman.user') }}" class="inline-block mt-3 text-emerald-600 hover:text-emerald-800 text-sm font-bold">Baca Pengumuman →</a>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                            <div class="p-8 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                                <div class="flex items-center gap-4">
                                    <div class="w-3 h-12 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full shadow-lg"></div>
                                    <div>
                                        <h3 class="text-2xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Riwayat Absensi Saya</h3>
                                        <p class="text-emerald-600 font-bold text-sm uppercase tracking-wider">Ringkasan Kehadiran</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                                <div class="relative">
                                    <canvas id="absensiChart" width="250" height="250"></canvas>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <div class="text-3xl lg:text-4xl font-black bg-gradient-to-r from-emerald-600 to-emerald-400 bg-clip-text text-transparent drop-shadow-lg">
                                            {{ number_format(($hadir / max(1, $totalAbsensi)) * 100, 0) }}%
                                        </div>
                                        <div class="text-xs uppercase tracking-wider text-emerald-600 font-bold mt-1">Tingkat Kehadiran</div>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="group p-4 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-2xl border border-emerald-200/50 hover:shadow-lg transition-all">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-2xl font-black text-emerald-700">{{ $hadir }}</div>
                                                    <div class="text-xs text-emerald-600 font-bold uppercase tracking-wider">Hadir</div>
                                                </div>
                                                <div class="w-10 h-10 bg-emerald-500/20 rounded-xl flex items-center justify-center group-hover:bg-emerald-500/30 transition-all">
                                                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="group p-4 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl border border-red-200/50 hover:shadow-lg transition-all">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-2xl font-black text-red-700">{{ $alpha }}</div>
                                                    <div class="text-xs text-red-600 font-bold uppercase tracking-wider">Alpha</div>
                                                </div>
                                                <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center group-hover:bg-red-500/30 transition-all">
                                                    <i data-lucide="x-circle" class="w-5 h-5 text-red-600"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="group p-4 bg-gradient-to-br from-amber-50 to-amber-100 rounded-2xl border border-amber-200/50 hover:shadow-lg transition-all">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-2xl font-black text-amber-700">{{ $izin }}</div>
                                                    <div class="text-xs text-amber-600 font-bold uppercase tracking-wider">Izin</div>
                                                </div>
                                                <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center group-hover:bg-amber-500/30 transition-all">
                                                    <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="group p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl border border-blue-200/50 hover:shadow-lg transition-all">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-2xl font-black text-blue-700">{{ $sakit }}</div>
                                                    <div class="text-xs text-blue-600 font-bold uppercase tracking-wider">Sakit</div>
                                                </div>
                                                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center group-hover:bg-blue-500/30 transition-all">
                                                    <i data-lucide="thermometer" class="w-5 h-5 text-blue-600"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pt-4 border-t border-emerald-200/50">
                                        <a href="{{ route('absensi.riwayat') }}" class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                                            <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                                            Detail Analitik Absensi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>

    @if(Auth::user()->role == 'admin')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @php
                $prodiStats = App\Models\User::where('role', 'anggota')
                    ->selectRaw('prodi, count(*) as total')
                    ->groupBy('prodi')
                    ->get();
                $labels = $prodiStats->pluck('prodi')->toArray();
                $data = $prodiStats->pluck('total')->toArray();
            @endphp

            const labels = @json($labels);
            const data = @json($data);
            const ctx = document.getElementById('prodiChart');

            if (ctx) {
                new Chart(ctx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Anggota',
                            data: data,
                            backgroundColor: 'rgba(16, 185, 129, 0.7)',
                            borderColor: 'rgba(5, 150, 105, 1)',
                            borderWidth: 1,
                            borderRadius: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { position: 'top', labels: { font: { size: 12, weight: 'bold' }, color: '#064e3b' } },
                            tooltip: { backgroundColor: '#064e3b', titleColor: '#fbbf24', bodyColor: '#ffffff' }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: 'rgba(0,0,0,0.05)' } },
                            x: { ticks: { font: { size: 11 } }, grid: { display: false } }
                        }
                    }
                });
            }
        });
    </script>
    @endif

    @if(Auth::user()->role != 'admin')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const totalAbsensi = {{ $totalAbsensi ?? 0 }};
            const hadir = {{ $hadir ?? 0 }};
            const izin = {{ $izin ?? 0 }};
            const sakit = {{ $sakit ?? 0 }};
            const alpha = {{ $alpha ?? 0 }};

            const ctx = document.getElementById('absensiChart');
            if (ctx && totalAbsensi > 0) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
                        datasets: [{
                            data: [hadir, izin, sakit, alpha],
                            backgroundColor: [
                                'rgba(16, 185, 129, 0.8)',
                                'rgba(251, 191, 36, 0.8)', 
                                'rgba(59, 130, 246, 0.8)',
                                'rgba(239, 68, 68, 0.8)'
                            ],
                            borderColor: [
                                'rgba(16, 185, 129, 1)',
                                'rgba(251, 191, 36, 1)',
                                'rgba(59, 130, 246, 1)',
                                'rgba(239, 68, 68, 1)'
                            ],
                            borderWidth: 3,
                            cutout: '65%',
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { 
                                position: 'bottom',
                                labels: { 
                                    padding: 20,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    font: { size: 12, weight: '600' }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(16, 185, 129, 0.95)',
                                titleColor: 'white',
                                bodyColor: 'white',
                                borderColor: 'rgba(16, 185, 129, 1)',
                                borderWidth: 1,
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                                        return `${context.label}: ${context.parsed} (${percentage}%)`;
                                    }
                                }
                            }
                        },
                        animation: {
                            animateRotate: true,
                            duration: 2000
                        }
                    }
                });
            }
        });
    </script>
    @endif
</x-app-layout>