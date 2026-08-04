<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('dashboard') }}" class="text-on-surface-variant hover:text-primary font-label-medium flex items-center gap-1 transition-colors mb-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Dashboard
                </a>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Persetujuan Izin Mahasiswa</h2>
                <p class="text-on-surface-variant mt-1 text-body-lg">Kelola pengajuan izin/sakit mahasiswa untuk mata kuliah yang Anda ampu.</p>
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
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Status Verifikasi</th>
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
                            <td class="px-6 py-4 text-center">
                                @if($i->status === 'PENDING')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-amber-50 text-amber-700 rounded-full text-xs font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">hourglass_empty</span> Menunggu Admin
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500 font-medium">Selesai Diverifikasi Admin</span>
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
                                <p class="text-xs text-slate-400 mt-1">Seluruh pengajuan izin & sakit dari mahasiswa Anda akan muncul di sini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
