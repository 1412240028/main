<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#e2f4ea] text-[#16a34a] mb-3 shadow-sm">
            <span class="material-symbols-outlined text-[24px]">mark_email_read</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Verifikasi Email Anda</h2>
        <p class="text-xs text-slate-500 mt-1.5 font-medium leading-relaxed">
            Terima kasih telah mendaftar! Kami telah mengirimkan tautan verifikasi ke email Anda. Silakan periksa kotak masuk atau folder spam Anda.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-emerald-600">check_circle</span>
            Tautan verifikasi baru telah berhasil dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="space-y-3 pt-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-submit">
                <span class="material-symbols-outlined">forward_to_inbox</span>
                <span>Kirim Ulang Email Verifikasi</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1 text-xs font-bold text-slate-500 hover:text-red-600 transition-colors pt-2">
                <span class="material-symbols-outlined text-[16px]">logout</span>
                Keluar dari Akun (Logout)
            </button>
        </form>
    </div>
</x-guest-layout>
