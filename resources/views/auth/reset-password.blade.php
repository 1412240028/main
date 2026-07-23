<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#e6eeff] text-[#005e57] mb-3 shadow-sm">
            <span class="material-symbols-outlined text-[24px]">lock_reset</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Setel Ulang Password</h2>
        <p class="text-xs text-slate-500 mt-1.5 font-medium">Buat password baru yang aman untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Alamat Email
            </label>
            <div class="input-group">
                <span class="material-symbols-outlined input-icon">mail</span>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $request->email) }}" 
                       required 
                       autofocus 
                       autocomplete="username" 
                       class="custom-input @error('email') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Password Baru
            </label>
            <div class="input-group">
                <span class="material-symbols-outlined input-icon">lock</span>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Minimal 8 karakter" 
                       class="custom-input @error('password') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Konfirmasi Password Baru
            </label>
            <div class="input-group">
                <span class="material-symbols-outlined input-icon">lock_reset</span>
                <input id="password_confirmation" 
                       type="password" 
                       name="password_confirmation" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Ulangi password baru" 
                       class="custom-input @error('password_confirmation') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="btn-submit">
                <span class="material-symbols-outlined">published_with_changes</span>
                <span>Simpan Password Baru</span>
            </button>
        </div>
    </form>
</x-guest-layout>
