<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#fff2dc] text-[#815600] mb-3 shadow-sm">
            <span class="material-symbols-outlined text-[24px]">shield</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Konfirmasi Password</h2>
        <p class="text-xs text-slate-500 mt-1.5 font-medium leading-relaxed">
            Ini adalah area aman aplikasi. Harap masukkan password Anda untuk memverifikasi identitas sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Password Anda
            </label>
            <div class="input-group">
                <span class="material-symbols-outlined input-icon">lock</span>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password" 
                       placeholder="••••••••" 
                       class="custom-input @error('password') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="btn-submit">
                <span class="material-symbols-outlined">verified_user</span>
                <span>Konfirmasi & Lanjutkan</span>
            </button>
        </div>
    </form>
</x-guest-layout>
