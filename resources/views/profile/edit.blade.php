<x-app-layout>
    <div class="py-10 bg-gradient-to-br from-emerald-50 via-slate-50 to-violet-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Header -->
            <div class="relative overflow-hidden mb-6 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-violet-900 p-8 shadow-2xl border border-emerald-500/20">
                <div class="absolute top-0 right-0 -mr-24 -mt-24 w-72 h-72 bg-emerald-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-violet-400 opacity-20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl font-black text-white tracking-tight">Profil Saya</h1>
                    <p class="text-emerald-100/80 mt-1 font-medium">Kelola informasi akun dan kata sandi Anda</p>
                </div>
            </div>

            <!-- CARD 1: INFORMASI PROFIL -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Informasi Profil</h3>
                    </div>
                </div>
                <div class="p-8">
                    @include('profile.partials.update-profile-information-form')
                    <!-- Tombol Hapus Foto (langsung di edit.blade.php) -->
@if(Auth::user()->foto)
    <div class="mt-4">
        <form method="POST" action="{{ route('profile.foto.destroy') }}">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-2xl text-sm font-black uppercase tracking-wider shadow-lg hover:shadow-red-500/30 transition-all duration-300 flex items-center gap-2 border-2 border-red-400">
                <i data-lucide="trash-2" class="w-5 h-5"></i>
                Hapus Foto Profil
            </button>
        </form>
    </div>
@endif
                </div>
            </div>

            <!-- CARD 2: KEAMANAN AKUN (Tombol sejajar) -->
            <div class="bg-white/90 backdrop-blur-sm rounded-4xl shadow-2xl border border-emerald-200/50 overflow-hidden">
                <div class="p-6 border-b border-emerald-100/50 bg-gradient-to-r from-emerald-500/10 to-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-8 bg-gradient-to-b from-emerald-600 to-emerald-400 rounded-full"></div>
                        <h3 class="text-xl font-black bg-gradient-to-r from-emerald-800 to-slate-800 bg-clip-text text-transparent">Keamanan Akun</h3>
                    </div>
                </div>
                <div class="p-8">
                    <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                        @csrf
                        @method('put')

                        <!-- Field Password -->
                        <div>
                            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="current_password">Kata Sandi Saat Ini</label>
                            <input id="current_password" name="current_password" type="password" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" autocomplete="current-password" />
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="password">Kata Sandi Baru</label>
                            <input id="password" name="password" type="password" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-emerald-800 font-bold mb-2 text-sm uppercase tracking-wider" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="w-full p-3 rounded-xl border-2 border-emerald-200 bg-white/80 focus:border-emerald-500 focus:outline-none transition-all" autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>

                        <!-- TOMBOL SIMPAN & HAPUS AKUN (SEJAJAR SEMPURNA) -->
                        <div class="flex items-center justify-between pt-4 border-t border-emerald-200/50">
                            <div class="flex items-center gap-4">
                                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all">
                                    Simpan
                                </button>
                                @if (session('status') === 'password-updated')
                                    <p class="text-sm text-green-600">Kata sandi berhasil diperbarui.</p>
                                @endif
                            </div>
                            <div>
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</x-app-layout>