<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Tambah Jadwal</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Buat jadwal kegiatan baru untuk Batalyon-5</p>
                </div>
            </div>

            <!-- Form Create -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Form Tambah Jadwal</h3>
                    </div>
                </div>
                
                <div class="p-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-100 rounded-2xl text-red-700 border border-red-200 flex items-start gap-3">
                            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="block mb-1">Terjadi kesalahan:</strong>
                                <ul class="list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('jadwal.store') }}">
                        @csrf

                        <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Nama Kegiatan</label>
                            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                        </div>

                       <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" maxlength="255" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all">{{ old('deskripsi') }}</textarea>
                            <div class="flex justify-between items-center mt-2">
                                <small class="text-gray-500 text-sm italic">Maksimal 255 karakter (sekitar 20 kata).</small>
                                <span id="deskripsi-counter" class="text-sm text-gray-500">0/255</span>
                            </div>
                            @error('deskripsi')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                            </div>
                            <div>
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Tempat</label>
                                <input type="text" name="tempat" value="{{ old('tempat') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div>
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Waktu Mulai</label>
                                <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                            </div>
                            <div>
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="group px-8 py-4 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300 flex items-center gap-2">
                                <i data-lucide="calendar-plus" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                Simpan Jadwal
                            </button>
                            <a href="{{ route('jadwal.index') }}" class="px-8 py-4 bg-slate-200 rounded-2xl text-slate-700 font-bold hover:bg-slate-300 transition-all">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const textarea = document.getElementById('deskripsi');
        const counter = document.getElementById('deskripsi-counter');
        if (textarea && counter) {
            counter.textContent = textarea.value.length + '/255';
            textarea.addEventListener('input', function() {
                const length = this.value.length;
                counter.textContent = length + '/255';
                if (length > 255) {
                    counter.classList.add('text-red-500');
                    counter.classList.remove('text-gray-500');
                } else {
                    counter.classList.remove('text-red-500');
                    counter.classList.add('text-gray-500');
                }
            });
        }
    });
    </script>
</x-app-layout>