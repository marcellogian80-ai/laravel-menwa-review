<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Edit Absensi</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Perbarui data kehadiran anggota</p>
                </div>
            </div>

            <!-- Form Edit -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ route('absensi.update', $absensi->id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Nama Anggota (readonly) -->
                        <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Anggota</label>
                            <input type="text" value="{{ $absensi->user->name }}" class="w-full p-4 rounded-2xl bg-gray-100 border border-gray-200" disabled>
                        </div>

                        <!-- Pilih Kegiatan -->
                        <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Kegiatan</label>
                            <select name="jadwal_id" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                                @foreach($jadwals as $j)
                                <option value="{{ $j->id }}" {{ $absensi->jadwal_id == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_kegiatan }} ({{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pilih Status -->
                        <div class="mb-8">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Status</label>
                            <select name="status" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                                <option value="hadir" {{ $absensi->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="izin" {{ $absensi->status == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ $absensi->status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="alpha" {{ $absensi->status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                            </select>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="group px-8 py-4 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300">
                                <i data-lucide="save" class="w-5 h-5 inline mr-2"></i>
                                Update
                            </button>
                            <a href="{{ route('absensi.index') }}" class="px-8 py-4 bg-slate-200 rounded-2xl text-slate-700 font-bold hover:bg-slate-300 transition-all">Batal</a>
                        </div>
                    </form>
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