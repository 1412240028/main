<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#e6eeff] text-[#005e57] mb-3 shadow-sm">
            <span class="material-symbols-outlined text-[24px]">key</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Lupa Password?</h2>
        <p class="text-xs text-slate-500 mt-1.5 font-medium leading-relaxed">
            Masukkan email terdaftar Anda. Kami akan mengirimkan tautan untuk menyetel ulang password Anda.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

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
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       placeholder="nama@unirow.ac.id" 
                       class="custom-input @error('email') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="btn-submit">
                <span class="material-symbols-outlined">send</span>
                <span>Kirim Link Reset Password</span>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#005e57] hover:underline">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Kembali ke Halaman Login
        </a>
    </div>
</x-guest-layout>
