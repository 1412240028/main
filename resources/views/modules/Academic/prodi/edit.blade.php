<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('prodi.index') }}" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-xl transition-colors">
                    <span class="material-symbols-outlined text-[24px]">arrow_back</span>
                </a>
                <div>
                    <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Edit Program Studi</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Perbarui data program studi {{ $prodi->nama_prodi }}.</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-soft">
                <form method="POST" action="{{ route('prodi.update', $prodi) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kode Prodi -->
                        <div>
                            <label for="kode_prodi" class="block font-label-medium text-sm text-on-surface mb-2">Kode Prodi <span class="text-error">*</span></label>
                            <input type="text" name="kode_prodi" id="kode_prodi" value="{{ old('kode_prodi', $prodi->kode_prodi) }}" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all @error('kode_prodi') border-error @enderror" placeholder="Contoh: TIF" required>
                            @error('kode_prodi')
                                <p class="text-error text-xs font-medium mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenjang -->
                        <div>
                            <label for="jenjang" class="block font-label-medium text-sm text-on-surface mb-2">Jenjang <span class="text-error">*</span></label>
                            <select name="jenjang" id="jenjang" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all @error('jenjang') border-error @enderror" required>
                                <option value="">Pilih Jenjang...</option>
                                <option value="S1" {{ old('jenjang', $prodi->jenjang) == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                                <option value="S2" {{ old('jenjang', $prodi->jenjang) == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                                <option value="S3" {{ old('jenjang', $prodi->jenjang) == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                                <option value="D3" {{ old('jenjang', $prodi->jenjang) == 'D3' ? 'selected' : '' }}>D3 (Diploma III)</option>
                                <option value="D4" {{ old('jenjang', $prodi->jenjang) == 'D4' ? 'selected' : '' }}>D4 (Sarjana Terapan)</option>
                            </select>
                            @error('jenjang')
                                <p class="text-error text-xs font-medium mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Prodi -->
                        <div class="md:col-span-2">
                            <label for="nama_prodi" class="block font-label-medium text-sm text-on-surface mb-2">Nama Program Studi <span class="text-error">*</span></label>
                            <input type="text" name="nama_prodi" id="nama_prodi" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all @error('nama_prodi') border-error @enderror" placeholder="Contoh: Teknik Informatika" required>
                            @error('nama_prodi')
                                <p class="text-error text-xs font-medium mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block font-label-medium text-sm text-on-surface mb-2">Status <span class="text-error">*</span></label>
                            <select name="status" id="status" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-all @error('status') border-error @enderror" required>
                                <option value="1" {{ old('status', $prodi->status) == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status', $prodi->status) == '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <p class="text-error text-xs font-medium mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                        <a href="{{ route('prodi.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-label-medium text-sm hover:bg-slate-50 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-white font-label-medium text-sm flex items-center gap-2 shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                            <span class="material-symbols-outlined text-[18px]">check</span> Perbarui Prodi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
