<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="relative overflow-hidden mb-10 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Edit Pengumuman</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Perbarui informasi pengumuman</p>
                </div>
            </div>

            <!-- Form Edit -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Form Edit Pengumuman</h3>
                    </div>
                </div>
                
                <div class="p-8">
                    <form method="POST" action="{{ route('pengumuman.update', $pengumuman->id) }}">
                        @csrf
                        @method('PUT')

                        <!-- JUDUL -->
                        <div class="mb-6">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Judul <span class="text-red-500">*</span></label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul', $pengumuman->judul) }}" 
                                   class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all @error('judul') border-red-500 @enderror" 
                                   required maxlength="255">
                            @error('judul')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i> 
                                    Upss! {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- ISI -->
                        <div class="mb-8">
                            <label class="block text-emerald-800 font-bold mb-3 uppercase tracking-wider text-sm">Isi Pengumuman <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <textarea name="isi" id="isi" rows="8" 
                                          class="w-full p-4 rounded-2xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all @error('isi') border-red-500 @enderror" 
                                          required maxlength="2000">{{ old('isi', $pengumuman->isi) }}</textarea>
                                <!-- Karakter Counter -->
                                <div class="absolute bottom-4 right-4 text-sm text-gray-400 bg-white/80 px-2 py-1 rounded-lg border border-gray-200" id="charCount">
                                    0 / 2000
                                </div>
                            </div>
                            @error('isi')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i> 
                                    Upss! {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="group px-8 py-4 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300 flex items-center gap-2">
                                <i data-lucide="save" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                Update Pengumuman
                            </button>
                            <a href="{{ route('pengumuman.index') }}" class="px-8 py-4 bg-slate-200 rounded-2xl text-slate-700 font-bold hover:bg-slate-300 transition-all">Batal</a>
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

        // ===== KARAKTER COUNTER (LIVE) =====
        document.addEventListener('DOMContentLoaded', function() {
            const isiTextarea = document.getElementById('isi');
            const charCount = document.getElementById('charCount');

            if (isiTextarea && charCount) {
                const maxLength = 2000;
                
                function updateCounter() {
                    const currentLength = isiTextarea.value.length;
                    charCount.textContent = `${currentLength} / ${maxLength}`;
                    
                    if (currentLength > maxLength * 0.9) {
                        charCount.classList.add('text-red-500');
                        charCount.classList.remove('text-gray-400');
                    } else {
                        charCount.classList.remove('text-red-500');
                        charCount.classList.add('text-gray-400');
                    }
                }

                isiTextarea.addEventListener('input', updateCounter);
                updateCounter();
            }
        });
    </script>
</x-app-layout>