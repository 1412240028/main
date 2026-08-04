<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('dashboard') }}" class="text-on-surface-variant hover:text-primary font-label-medium flex items-center gap-1 transition-colors mb-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Dashboard
                </a>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Riwayat Pengajuan Izin / Sakit</h2>
                <p class="text-on-surface-variant mt-1 text-body-lg">Daftar permohonan izin ketidakhadiran Anda.</p>
            </div>
            <a href="{{ route('izin.create') }}" class="bg-primary hover:bg-primary-container text-white font-label-medium px-5 py-2.5 rounded-lg flex items-center gap-2 shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span> Buat Pengajuan
            </a>
        </div>

        <div class="space-y-4">
            @forelse($izin as $i)
            <div class="bg-white rounded-xl border border-outline-variant shadow-soft p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $i->jenis == 'SAKIT' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $i->jenis }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                @if($i->status == 'PENDING') bg-amber-100 text-amber-700
                                @elseif($i->status == 'APPROVED') bg-emerald-100 text-emerald-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ $i->status }}
                            </span>
                            <span class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($i->tanggal)->format('d M Y') }}</span>
                        </div>
                        <p class="text-body-sm text-on-surface mb-1">{{ $i->keterangan }}</p>
                    </div>
                    @if($i->file_bukti)
                    <a href="{{ asset('storage/' . $i->file_bukti) }}" target="_blank" class="shrink-0 p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors" title="Lihat Lampiran">
                        <span class="material-symbols-outlined">description</span>
                    </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="bg-white rounded-xl border border-outline-variant shadow-soft p-8 text-center">
                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-3xl text-slate-400">event_busy</span>
                </div>
                <p class="text-on-surface-variant font-medium">Anda belum memiliki riwayat pengajuan izin.</p>
                <p class="text-xs text-slate-400 mt-1">Klik tombol di atas untuk membuat pengajuan izin/sakit baru.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
