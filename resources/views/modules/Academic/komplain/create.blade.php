<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        <div class="max-w-2xl mx-auto">
            {{-- Header --}}
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('dashboard') }}" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-xl transition-colors">
                    <span class="material-symbols-outlined text-[24px]">arrow_back</span>
                </a>
                <div>
                    <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Form Komplain Presensi</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Ajukan sanggahan atau perbaikan status kehadiran untuk diverifikasi dosen/admin.</p>
                </div>
            </div>

            {{-- Form Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-soft p-6 md:p-8">
                <form action="{{ route('komplain.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ fileName: '' }">
                    @csrf
                    
                    <div>
                        <label for="sesi_presensi_id" class="block text-sm font-label-medium text-on-surface mb-2">Pilih Sesi Presensi Bermasalah</label>
                        <select id="sesi_presensi_id" name="sesi_presensi_id" required class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all">
                            <option value="">-- Pilih Sesi Presensi --</option>
                            @foreach($sesi as $s)
                                <option value="{{ $s->id }}">{{ $s->jadwal->mataKuliah->nama }} - Pertemuan {{ $s->pertemuan_ke }} ({{ \Carbon\Carbon::parse($s->tanggal)->format('d M Y') }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('sesi_presensi_id')" class="mt-1.5 text-xs text-error font-medium" />
                    </div>

                    <div>
                        <label for="alasan" class="block text-sm font-label-medium text-on-surface mb-2">Detail Alasan Komplain</label>
                        <textarea id="alasan" name="alasan" rows="4" required placeholder="Jelaskan kronologi kejadian (contoh: Hadir di ruangan kelas tetapi sistem mengalami error saat scan QR...)" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all"></textarea>
                        <x-input-error :messages="$errors->get('alasan')" class="mt-1.5 text-xs text-error font-medium" />
                    </div>

                    {{-- Drag and Drop File Upload Zone --}}
                    <div>
                        <label class="block text-sm font-label-medium text-on-surface mb-2">Upload Bukti Pendukung (Foto Ruangan / Screenshot Error)</label>
                        <div class="relative border-2 border-dashed border-slate-300 hover:border-primary rounded-2xl p-6 text-center bg-slate-50/50 hover:bg-primary/5 transition-all cursor-pointer group">
                            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />
                            <div class="space-y-2 pointer-events-none">
                                <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-2xl">photo_camera</span>
                                </div>
                                <div class="text-sm">
                                    <span class="font-bold text-primary">Pilih foto/file</span> atau tarik ke sini
                                </div>
                                <p class="text-xs text-slate-400">Lampirkan foto diri di kelas atau tangkapan layar (Maksimal 2MB)</p>
                                <div x-show="fileName" class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-100 text-emerald-800 rounded-lg text-xs font-bold border border-emerald-200">
                                    <span class="material-symbols-outlined text-[16px]">image</span>
                                    <span x-text="fileName"></span>
                                </div>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('bukti')" class="mt-1.5 text-xs text-error font-medium" />
                    </div>

                    <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-label-medium text-sm hover:bg-slate-50 transition-colors">Batal</a>
                        <button type="submit" class="bg-primary hover:bg-primary-container text-white font-label-medium px-6 py-2.5 rounded-xl flex items-center gap-2 shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                            <span class="material-symbols-outlined text-[20px]">confirmation_number</span> Kirim Tiket Komplain
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
