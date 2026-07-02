<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Form Absensi</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Isi kehadiran kegiatan latihan</p>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Isi Kehadiran</h3>
                    </div>
                </div>
                
                <div class="p-8">
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-100 rounded-2xl text-red-700 border border-red-200 flex items-center gap-3">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if($jadwals->count())
                        <form method="POST" action="{{ route('absensi.store') }}">
                            @csrf
                            <div class="mb-6">
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Pilih Kegiatan</label>
                                <select name="jadwal_id" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                                    <option value="">-- Pilih Jadwal --</option>
                                    @foreach($jadwals as $j)
                                    <option value="{{ $j->id }}">{{ $j->nama_kegiatan }} ({{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-8">
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Status Kehadiran</label>
                                <select name="status" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                                    <option value="hadir">✅ Hadir</option>
                                    <option value="izin">📝 Izin</option>
                                    <option value="sakit">🤒 Sakit</option>
                                    <option value="alpha">❌ Alpha (Tanpa Keterangan)</option>
                                </select>
                            </div>
                            <div class="flex gap-4">
                                <button type="submit" class="group px-8 py-4 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300 flex items-center gap-2">
                                    <i data-lucide="check-circle" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                    Simpan Absensi
                                </button>
                                <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-slate-200 rounded-2xl text-slate-700 font-bold hover:bg-slate-300 transition-all">Batal</a>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-12">
                            <i data-lucide="calendar-x" class="w-20 h-20 text-emerald-300 mx-auto mb-4"></i>
                            <p class="text-slate-500 text-lg font-medium">Belum ada jadwal yang tersedia untuk absen.</p>
                            <p class="text-slate-400 mt-2">Silakan cek kembali nanti.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => { lucide.createIcons(); });
    </script>
</x-app-layout>