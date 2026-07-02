     <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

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

        <div class="flex items-center gap-4">
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-xl text-sm font-black uppercase tracking-wider shadow-lg hover:from-emerald-700 hover:to-violet-600 transition-all">Simpan</button>

            @if (session('status') === 'password-updated')
                <p class="text-sm text-green-600">Kata sandi berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>