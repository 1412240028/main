<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        <div class="max-w-2xl mx-auto">
            {{-- Header --}}
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('dashboard') }}" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-xl transition-colors">
                    <span class="material-symbols-outlined text-[24px]">arrow_back</span>
                </a>
                <div>
                    <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Pengajuan Surat Izin / Sakit</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Kirimkan permohonan izin ketidakhadiran beserta dokumen pendukung.</p>
                </div>
            </div>

            {{-- Form Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-soft p-6 md:p-8">
                <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ fileName: '' }">
                    @csrf
                    
                    <div>
                        <label for="jadwal_id" class="block text-sm font-label-medium text-on-surface mb-2">Mata Kuliah / Sesi Terkait</label>
                        <select id="jadwal_id" name="jadwal_id" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all">
                            <option value="">-- Izin Seharian (Semua Kuliah Hari Ini) --</option>
                            @foreach($jadwal as $j)
                                <option value="{{ $j->id }}">{{ $j->mataKuliah->nama }} - {{ $j->hari }} ({{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal" class="block text-sm font-label-medium text-on-surface mb-2">Tanggal Izin</label>
                            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white font-numeric-token">
                        </div>
                        <div>
                            <label for="jenis" class="block text-sm font-label-medium text-on-surface mb-2">Kategori Izin</label>
                            <select id="jenis" name="jenis" required class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white">
                                <option value="SAKIT">Sakit (Dengan Surat Dokter)</option>
                                <option value="IZIN">Izin (Keperluan Keluarga/Akademik)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="keterangan" class="block text-sm font-label-medium text-on-surface mb-2">Alasan & Keterangan Lengkap</label>
                        <textarea id="keterangan" name="keterangan" rows="4" required class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white" placeholder="Jelaskan alasan ketidakhadiran secara singkat dan jelas..."></textarea>
                    </div>

                    {{-- Drag and Drop File Upload Zone --}}
                    <div>
                        <label class="block text-sm font-label-medium text-on-surface mb-2">Upload Lampiran Bukti (Foto / Surat Dokter / PDF)</label>
                        <div class="relative border-2 border-dashed border-slate-300 hover:border-primary rounded-2xl p-6 text-center bg-slate-50/50 hover:bg-primary/5 transition-all cursor-pointer group">
                            <input type="file" name="file_bukti" accept=".jpg,.jpeg,.png,.pdf" @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />
                            <div class="space-y-2 pointer-events-none">
                                <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-2xl">cloud_upload</span>
                                </div>
                                <div class="text-sm">
                                    <span class="font-bold text-primary">Pilih file</span> atau tarik & lepas dokumen ke sini
                                </div>
                                <p class="text-xs text-slate-400">Format yang didukung: JPG, PNG, PDF (Maksimal 5MB)</p>
                                <div x-show="fileName" class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-100 text-emerald-800 rounded-lg text-xs font-bold border border-emerald-200">
                                    <span class="material-symbols-outlined text-[16px]">description</span>
                                    <span x-text="fileName"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-label-medium text-sm hover:bg-slate-50 transition-colors">Batal</a>
                        <button type="submit" class="bg-primary hover:bg-primary-container text-white font-label-medium px-6 py-2.5 rounded-xl flex items-center gap-2 shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                            <span class="material-symbols-outlined text-[20px]">send</span> Ajukan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
