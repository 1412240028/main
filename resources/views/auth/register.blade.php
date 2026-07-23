<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#e6eeff] text-[#005e57] mb-3 shadow-sm">
            <span class="material-symbols-outlined text-[24px]">person_add</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Akun Mahasiswa</h2>
        <p class="text-xs text-slate-500 mt-1.5 font-medium">Buat akun untuk melakukan presensi perkuliahan digital.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Nama Lengkap
            </label>
            <div class="input-group">
                <span class="material-symbols-outlined input-icon">badge</span>
                <input id="name" 
                       type="text" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       autofocus 
                       autocomplete="name" 
                       placeholder="Masukkan nama lengkap Anda" 
                       class="custom-input @error('name') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-red-600" />
        </div>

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
                       autocomplete="username" 
                       placeholder="mahasiswa@unirow.ac.id" 
                       class="custom-input @error('email') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Password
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
                Konfirmasi Password
            </label>
            <div class="input-group">
                <span class="material-symbols-outlined input-icon">lock_reset</span>
                <input id="password_confirmation" 
                       type="password" 
                       name="password_confirmation" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Ulangi password di atas" 
                       class="custom-input @error('password_confirmation') border-red-500 @enderror" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="btn-submit">
                <span class="material-symbols-outlined">how_to_reg</span>
                <span>Buat Akun Sekarang</span>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-500 font-medium">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="font-bold text-[#005e57] hover:underline">
                Masuk di Sini
            </a>
        </p>
    </div>
</x-guest-layout>
