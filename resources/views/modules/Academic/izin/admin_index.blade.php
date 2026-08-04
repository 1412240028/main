<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-on-surface-variant hover:text-primary font-label-medium flex items-center gap-1 transition-colors mb-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Dashboard
                </a>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Manajemen Pengajuan Izin / Sakit</h2>
                <p class="text-on-surface-variant mt-1 text-body-lg">Kelola dan verifikasi surat izin atau sakit dari mahasiswa.</p>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-amber-50/80 border border-amber-200/70 rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-2xl">hourglass_top</span>
                </div>
                <div>
                    <p class="text-xs text-amber-600 font-bold uppercase tracking-wider">Menunggu Persetujuan</p>
                    <p class="text-2xl font-black text-amber-800 mt-0.5">{{ $izin->where('status', 'PENDING')->count() }} Pengajuan</p>
                </div>
            </div>
            <div class="bg-emerald-50/80 border border-emerald-200/70 rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-2xl">verified</span>
                </div>
                <div>
                    <p class="text-xs text-emerald-600 font-bold uppercase tracking-wider">Disetujui</p>
                    <p class="text-2xl font-black text-emerald-800 mt-0.5">{{ $izin->where('status', 'APPROVED')->count() }} Pengajuan</p>
                </div>
            </div>
            <div class="bg-red-50/80 border border-red-200/70 rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-2xl">block</span>
                </div>
                <div>
                    <p class="text-xs text-red-600 font-bold uppercase tracking-wider">Ditolak</p>
                    <p class="text-2xl font-black text-red-800 mt-0.5">{{ $izin->where('status', 'REJECTED')->count() }} Pengajuan</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Tanggal & Pemohon</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Kategori Izin</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Alasan & Keterangan</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Lampiran</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Status</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Aksi / Persetujuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($izin as $i)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900 text-sm">{{ $i->user->name ?? 'Mahasiswa N/A' }}</div>
                                <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                    {{ \Carbon\Carbon::parse($i->tanggal)->format('d M Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold {{ $i->jenis == 'SAKIT' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                                    <span class="material-symbols-outlined text-[14px]">{{ $i->jenis == 'SAKIT' ? 'medical_services' : 'assignment' }}</span>
                                    {{ $i->jenis }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-xs text-slate-600 leading-relaxed max-w-xs line-clamp-2" title="{{ $i->keterangan }}">{{ $i->keterangan }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($i->file_bukti)
                                    <a href="{{ asset('storage/' . $i->file_bukti) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-lg text-xs font-bold transition-all shadow-xs" title="Lihat Lampiran Bukti">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span> Lihat
                                    </a>
                                @else
                                    <span class="text-xs text-slate-300 font-medium">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                    @if($i->status == 'PENDING') bg-amber-100 text-amber-800 border border-amber-200
                                    @elseif($i->status == 'APPROVED') bg-emerald-100 text-emerald-800 border border-emerald-200
                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                    <span class="w-1.5 h-1.5 rounded-full 
                                        @if($i->status == 'PENDING') bg-amber-500
                                        @elseif($i->status == 'APPROVED') bg-emerald-500
                                        @else bg-red-500 @endif"></span>
                                    {{ $i->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($i->status === 'PENDING')
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <form action="{{ route('izin.approve', $i) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 rounded-xl text-xs font-bold shadow-xs hover:shadow transition-all whitespace-nowrap transform hover:-translate-y-0.5 active:translate-y-0">
                                                <span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span> Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('izin.reject', $i) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-xl text-xs font-bold transition-all whitespace-nowrap transform hover:-translate-y-0.5 active:translate-y-0">
                                                <span class="material-symbols-outlined text-[16px]">cancel</span> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 font-medium">Selesai Diverifikasi</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                                    <span class="material-symbols-outlined text-3xl">event_busy</span>
                                </div>
                                <p class="text-slate-600 font-bold">Belum Ada Pengajuan Izin</p>
                                <p class="text-xs text-slate-400 mt-1">Seluruh pengajuan izin & sakit dari mahasiswa akan muncul di sini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
