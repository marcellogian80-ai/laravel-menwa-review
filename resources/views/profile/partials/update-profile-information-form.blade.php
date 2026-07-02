<form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
    @csrf
    @method('patch')

    <!-- ========================================== -->
    <!-- BAGIAN 1: FOTO PROFIL (Khusus)              -->
    <!-- ========================================== -->
    <div class="flex flex-col items-center sm:flex-row sm:items-start gap-6">
        <!-- Preview Foto -->
        <div class="flex-shrink-0">
            @if($user->foto)
                <img src="{{ asset('storage/' . $user->foto) }}" 
                     alt="Foto Profil" 
                     id="fotoPreview"
                     class="w-24 h-24 rounded-full object-cover border-4 border-emerald-400 shadow-lg">
            @else
                <div id="fotoPreview" class="w-24 h-24 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 border-4 border-emerald-400 shadow-lg">
                    <i data-lucide="user" class="w-10 h-10"></i>
                </div>
            @endif
        </div>
        <!-- Upload Foto -->
        <div class="flex-1">
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="foto">Foto Profil</label>
            <input type="file" name="foto" id="foto" accept="image/*" 
                   class="w-full p-2 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            <p class="text-xs text-gray-400 mt-1">Maksimal 5MB. Format: JPG, PNG, GIF, JPEG</p>
            @error('foto')
                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
            @enderror

            <!-- Tombol Hapus Foto (muncul jika ada foto) -->
            @if($user->foto)
                <div class="mt-3">
                    <form method="POST" action="{{ route('profile.foto.destroy') }}" id="deleteFotoForm">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-bold shadow-md transition-all duration-300 flex items-center gap-2">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                            Hapus Foto Profil
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <hr class="border-emerald-200/50">

    <!-- ========================================== -->
    <!-- BAGIAN 2: DATA DIRI (Nama, Email, No HP)   -->
    <!-- ========================================== -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="name">Nama Lengkap</label>
            <input id="name" name="name" type="text" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                   value="{{ old('name', $user->name) }}" required autofocus />
            @error('name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="email">Alamat Email</label>
            <input id="email" name="email" type="email" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                   value="{{ old('email', $user->email) }}" required />
            @error('email')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="no_hp">Nomor HP</label>
            <input id="no_hp" name="no_hp" type="text" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                   value="{{ old('no_hp', $user->no_hp) }}" placeholder="08123456789" />
            @error('no_hp')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="tanggal_lahir">Tanggal Lahir</label>
            <input id="tanggal_lahir" name="tanggal_lahir" type="date" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                   value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" />
            @error('tanggal_lahir')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN 3: ASAL DAERAH, JENIS KELAMIN       -->
    <!-- ========================================== -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="asal_daerah">Asal Daerah</label>
            <input id="asal_daerah" name="asal_daerah" type="text" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                   value="{{ old('asal_daerah', $user->asal_daerah) }}" placeholder="Contoh: Yogyakarta" />
            @error('asal_daerah')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all">
                <option value="">-- Pilih --</option>
                <option value="L" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN 4: JABATAN & MEDSOS                 -->
    <!-- ========================================== -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="jabatan_menwa">Jabatan di MENWA</label>
            <input id="jabatan_menwa" name="jabatan_menwa" type="text" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                   value="{{ old('jabatan_menwa', $user->jabatan_menwa) }}" placeholder="Contoh: Danpokma" />
            @error('jabatan_menwa')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="media_sosial_ig">Instagram</label>
            <div class="flex items-center">
                <span class="bg-emerald-100 text-emerald-700 p-3 rounded-l-xl border border-r-0 border-emerald-200">@</span>
                <input id="media_sosial_ig" name="media_sosial_ig" type="text" class="w-full p-3 rounded-r-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                       value="{{ old('media_sosial_ig', $user->media_sosial_ig) }}" placeholder="username_ig" />
            </div>
            @error('media_sosial_ig')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN 5: HOBI, ALAMAT, BIO                -->
    <!-- ========================================== -->
    <div>
        <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="hobi">Hobi</label>
        <input id="hobi" name="hobi" type="text" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
               value="{{ old('hobi', $user->hobi) }}" placeholder="Memasak, Membaca, Olahraga" />
        @error('hobi')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                  placeholder="Jl. Contoh No. 123, Yogyakarta">{{ old('alamat', $user->alamat) }}</textarea>
        @error('alamat')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="bio">Bio / Deskripsi Diri</label>
        <textarea id="bio" name="bio" rows="3" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" 
                  placeholder="Ceritakan sedikit tentang diri Anda...">{{ old('bio', $user->bio) }}</textarea>
        @error('bio')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN 6: TOMBOL SIMPAN                    -->
    <!-- ========================================== -->
    <div class="flex items-center gap-4">
        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all duration-300">
            <i data-lucide="save" class="w-4 h-4 inline mr-2"></i>
            Simpan Perubahan
        </button>

        @if (session('status') === 'profile-updated')
            <p class="text-sm text-green-600 font-semibold">✅ Profil berhasil diperbarui.</p>
        @endif
    </div>
</form>

<!-- SCRIPT PREVIEW FOTO -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fotoInput = document.getElementById('foto');
        const previewElement = document.getElementById('fotoPreview');

        if (fotoInput && previewElement) {
            fotoInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (previewElement.tagName === 'IMG') {
                            previewElement.src = e.target.result;
                        } else {
                            const newImg = document.createElement('img');
                            newImg.id = 'fotoPreview';
                            newImg.src = e.target.result;
                            newImg.className = 'w-24 h-24 rounded-full object-cover border-4 border-emerald-400 shadow-lg';
                            previewElement.parentNode.replaceChild(newImg, previewElement);
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>