<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto" x-data="{ 
        modalOpen: false, 
        modalAction: '', 
        modalTitle: '', 
        itemRoute: '', 
        itemTitle: '',
        openModal(route, action, title, name) {
            this.itemRoute = route;
            this.modalAction = action;
            this.modalTitle = title;
            this.itemTitle = name;
            this.modalOpen = true;
        }
    }">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-on-surface-variant hover:text-primary font-label-medium flex items-center gap-1 transition-colors mb-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Dashboard
                </a>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Manajemen Komplain Presensi</h2>
                <p class="text-on-surface-variant mt-1 text-body-lg">Kelola seluruh tiket komplain presensi mahasiswa dengan verifikasi cepat.</p>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-amber-50/80 border border-amber-200/70 rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-2xl">hourglass_top</span>
                </div>
                <div>
                    <p class="text-xs text-amber-600 font-bold uppercase tracking-wider">Menunggu Verifikasi</p>
                    <p class="text-2xl font-black text-amber-800 mt-0.5">{{ $komplain->where('status', 'PENDING')->count() }} Tiket</p>
                </div>
            </div>
            <div class="bg-emerald-50/80 border border-emerald-200/70 rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-2xl">task_alt</span>
                </div>
                <div>
                    <p class="text-xs text-emerald-600 font-bold uppercase tracking-wider">Telah Diselesaikan</p>
                    <p class="text-2xl font-black text-emerald-800 mt-0.5">{{ $komplain->where('status', 'RESOLVED')->count() }} Tiket</p>
                </div>
            </div>
            <div class="bg-red-50/80 border border-red-200/70 rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-2xl">cancel</span>
                </div>
                <div>
                    <p class="text-xs text-red-600 font-bold uppercase tracking-wider">Komplain Ditolak</p>
                    <p class="text-2xl font-black text-red-800 mt-0.5">{{ $komplain->where('status', 'REJECTED')->count() }} Tiket</p>
                </div>
            </div>
        </div>

        {{-- Table Container --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Tanggal & Mahasiswa</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Mata Kuliah / Sesi</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Alasan Komplain</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Bukti</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Status</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Aksi / Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($komplain as $k)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900 text-sm">{{ $k->mahasiswa->nama ?? 'Mahasiswa N/A' }}</div>
                                <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                    {{ $k->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-slate-800">{{ $k->sesiPresensi->jadwal->mataKuliah->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">Pertemuan Ke-{{ $k->sesiPresensi->pertemuan_ke ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-xs text-slate-600 leading-relaxed max-w-xs line-clamp-2" title="{{ $k->alasan }}">{{ $k->alasan }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($k->bukti)
                                    <a href="{{ asset('storage/' . $k->bukti) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-lg text-xs font-bold transition-all shadow-xs" title="Lihat Bukti Foto">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span> Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-slate-300 font-medium">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                    @if($k->status == 'PENDING') bg-amber-100 text-amber-800 border border-amber-200
                                    @elseif($k->status == 'RESOLVED') bg-emerald-100 text-emerald-800 border border-emerald-200
                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                    <span class="w-1.5 h-1.5 rounded-full 
                                        @if($k->status == 'PENDING') bg-amber-500
                                        @elseif($k->status == 'RESOLVED') bg-emerald-500
                                        @else bg-red-500 @endif"></span>
                                    {{ $k->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($k->status === 'PENDING')
                                    <div class="inline-flex items-center justify-center gap-2">
                                         <button type="button" @click="openModal('{{ route('komplain.resolve', $k) }}', 'RESOLVED', 'Selesaikan Komplain', @js($k->mahasiswa->nama ?? 'Mahasiswa'))" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 rounded-xl text-xs font-bold shadow-xs hover:shadow transition-all whitespace-nowrap">
                                            <span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span> Selesai
                                        </button>
                                        <button type="button" @click="openModal('{{ route('komplain.reject', $k) }}', 'REJECTED', 'Tolak Komplain', @js($k->mahasiswa->nama ?? 'Mahasiswa'))" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-xl text-xs font-bold transition-all whitespace-nowrap">
                                            <span class="material-symbols-outlined text-[16px]">cancel</span> Tolak
                                        </button>
                                    </div>
                                @else
                                    <div class="text-xs text-slate-500 italic max-w-xs truncate mx-auto" title="{{ $k->tanggapan }}">
                                        "{{ $k->tanggapan ?? 'Tidak ada catatan' }}"
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                                    <span class="material-symbols-outlined text-3xl">inbox</span>
                                </div>
                                <p class="text-slate-600 font-bold">Belum Ada Komplain Presensi</p>
                                <p class="text-xs text-slate-400 mt-1">Seluruh tiket komplain presensi dari mahasiswa akan muncul di sini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Action Modal Dialog --}}
        <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" x-cloak>
            <div @click.away="modalOpen = false" x-transition.scale.85 class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-lg w-full overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between" :class="modalAction === 'RESOLVED' ? 'bg-emerald-50/50' : 'bg-red-50/50'">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" :class="modalAction === 'RESOLVED' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'">
                            <span class="material-symbols-outlined text-2xl" x-text="modalAction === 'RESOLVED' ? 'task_alt' : 'do_not_disturb_on'"></span>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-lg" x-text="modalTitle"></h3>
                            <p class="text-xs text-slate-500" x-text="'Respon untuk komplain mahasiswa: ' + itemTitle"></p>
                        </div>
                    </div>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form :action="itemRoute" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Tanggapan & Catatan Verifikasi <span class="text-red-500">*</span></label>
                        <textarea name="tanggapan" rows="3" required :placeholder="modalAction === 'RESOLVED' ? 'Tuliskan catatan penyelesaian (contoh: Presensi telah diubah menjadi Hadir...)' : 'Tuliskan alasan penolakan komplain...'" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <button type="button" @click="modalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl text-white font-bold text-xs shadow-md transition-all flex items-center gap-1.5" :class="modalAction === 'RESOLVED' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-red-600 hover:bg-red-700'">
                            <span class="material-symbols-outlined text-[18px]">send</span> Simpan & Kirim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
