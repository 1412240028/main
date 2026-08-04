<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('dashboard') }}" class="text-on-surface-variant hover:text-primary font-label-medium flex items-center gap-1 transition-colors mb-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Dashboard
                </a>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Riwayat Komplain Saya</h2>
                <p class="text-on-surface-variant mt-1 text-body-lg">Pantau status tiket komplain presensi Anda.</p>
            </div>
            <a href="{{ route('komplain.create') }}" class="bg-primary hover:bg-primary-container text-white font-label-medium px-5 py-2.5 rounded-lg flex items-center gap-2 shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span> Ajukan Komplain
            </a>
        </div>

        <div class="space-y-4">
            @forelse($komplain as $k)
            <div class="bg-white rounded-xl border border-outline-variant shadow-soft p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                @if($k->status == 'PENDING') bg-amber-100 text-amber-700
                                @elseif($k->status == 'RESOLVED') bg-emerald-100 text-emerald-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ $k->status }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $k->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-body-sm text-on-surface mb-1">{{ $k->alasan }}</p>
                        @if($k->sesiPresensi && $k->sesiPresensi->jadwal)
                        <p class="text-xs text-slate-400">
                            <span class="material-symbols-outlined text-[14px] align-middle">school</span>
                            {{ $k->sesiPresensi->jadwal->mataKuliah->nama ?? '-' }} — Pertemuan {{ $k->sesiPresensi->pertemuan_ke }}
                        </p>
                        @endif
                    </div>
                    @if($k->bukti)
                    <a href="{{ asset('storage/' . $k->bukti) }}" target="_blank" class="shrink-0 p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors" title="Lihat Bukti">
                        <span class="material-symbols-outlined">image</span>
                    </a>
                    @endif
                </div>
                @if($k->tanggapan)
                <div class="mt-3 pt-3 border-t border-slate-100">
                    <p class="text-xs font-label-medium text-slate-500 mb-1">Tanggapan Dosen/Admin:</p>
                    <p class="text-body-sm text-on-surface">{{ $k->tanggapan }}</p>
                </div>
                @endif
            </div>
            @empty
            <div class="bg-white rounded-xl border border-outline-variant shadow-soft p-8 text-center">
                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-3xl text-slate-400">fact_check</span>
                </div>
                <p class="text-on-surface-variant font-medium">Anda belum memiliki riwayat komplain.</p>
                <p class="text-xs text-slate-400 mt-1">Ajukan komplain jika ada kesalahan pada data presensi Anda.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
