<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Tambah Anggota</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Rekrut personel baru untuk Resimen Mahasiswa</p>
                </div>
            </div>

            <!-- Form Create -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Form Pendaftaran Personel</h3>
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

                    <form method="POST" action="{{ route('anggota.store') }}">
                        @csrf

                        <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" required>
                            <p class="text-xs text-slate-500 mt-2">Minimal 8 karakter, contoh: <span class="font-mono bg-slate-100 px-1 rounded">Gunung123!</span></p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">NIM</label>
                                <input type="text" name="nim" value="{{ old('nim') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Program Studi</label>
                                <select name="prodi" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all">
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="Informatika">Informatika</option>
                                    <option value="Rekayasa Sistem Komputer">Rekayasa Sistem Komputer</option>
                                    <option value="Teknik Industri">Teknik Industri</option>
                                    <option value="Teknik Mesin">Teknik Mesin</option>
                                    <option value="Teknik Elektro">Teknik Elektro</option>
                                    <option value="Teknik Kimia">Teknik Kimia</option>
                                    <option value="Teknik Geologi">Teknik Geologi</option>
                                    <option value="Bisnis Digital">Bisnis Digital</option>
                                    <option value="Teknik Lingkungan">Teknik Lingkungan</option>
                                    <option value="Manajemen Ritel">Manajemen Ritel</option>
                                    <option value="Statistika">Statistika</option>
                                    <option value="Teknik Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">No. HP</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" placeholder="contoh: 08123456789">
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="group px-8 py-4 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300 flex items-center gap-2">
                                <i data-lucide="user-plus" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                Simpan Anggota
                            </button>
                            <a href="{{ route('anggota.index') }}" class="px-8 py-4 bg-slate-200 rounded-2xl text-slate-700 font-bold hover:bg-slate-300 transition-all">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => { lucide.createIcons(); });
    </script>
</x-app-layout>