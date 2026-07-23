<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#e6eeff] text-[#005e57] mb-3 shadow-sm">
            <span class="material-symbols-outlined text-[24px]">login</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang Kembali</h2>
        <p class="text-xs text-slate-500 mt-1.5 font-medium">Masuk menggunakan akun Admin, Dosen, atau Mahasiswa Anda.</p>
    </div>

    <!-- Session Status Alert -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Email / Username
            </label>
            <div class="input-group">
                <span class="material-symbols-outlined input-icon">mail</span>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       autocomplete="username" 
                       placeholder="nama@unirow.ac.id" 
                       class="custom-input @error('email') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Password
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-[#005e57] hover:underline" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>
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

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" 
                       type="checkbox" 
                       name="remember" 
                       class="w-4 h-4 rounded border-slate-300 text-[#005e57] focus:ring-[#005e57]/20 cursor-pointer">
                <span class="ms-2 text-xs font-medium text-slate-600">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="btn-submit">
                <span class="material-symbols-outlined">login</span>
                <span>Masuk ke Portal</span>
            </button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="mt-6 pt-5 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-500 font-medium">
                Belum memiliki akun mahasiswa? 
                <a href="{{ route('register') }}" class="font-bold text-[#005e57] hover:underline">
                    Daftar Sekarang
                </a>
            </p>
        </div>
    @endif
</x-guest-layout>
