<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        
        <!-- Back Button & Header -->
        <div class="mb-8">
            <a href="{{ route('prodi.index') }}" class="inline-flex items-center gap-2 text-primary font-label-medium hover:bg-primary-container/50 px-3 py-1.5 rounded-lg transition-colors -ml-3 mb-4 w-fit">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                Kembali
            </a>
            <div>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Edit Program Studi</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Perbarui data program studi {{ $prodi->nama_prodi }}.</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-soft max-w-3xl">
            <form method="POST" action="{{ route('prodi.update', $prodi) }}" class="p-6 md:p-8">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Prodi -->
                    <div class="space-y-1.5">
                        <label for="kode_prodi" class="block font-label-medium text-label-medium text-on-surface">Kode Prodi <span class="text-error">*</span></label>
                        <input type="text" name="kode_prodi" id="kode_prodi" value="{{ old('kode_prodi', $prodi->kode_prodi) }}" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-colors @error('kode_prodi') border-error @enderror" placeholder="Contoh: TIF" required>
                        @error('kode_prodi')
                            <p class="text-error font-body-xs text-body-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenjang -->
                    <div class="space-y-1.5">
                        <label for="jenjang" class="block font-label-medium text-label-medium text-on-surface">Jenjang <span class="text-error">*</span></label>
                        <select name="jenjang" id="jenjang" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant text-body-md focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors @error('jenjang') border-error @enderror" required>
                            <option value="">Pilih Jenjang...</option>
                            <option value="S1" {{ old('jenjang', $prodi->jenjang) == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                            <option value="S2" {{ old('jenjang', $prodi->jenjang) == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                            <option value="S3" {{ old('jenjang', $prodi->jenjang) == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                            <option value="D3" {{ old('jenjang', $prodi->jenjang) == 'D3' ? 'selected' : '' }}>D3 (Diploma III)</option>
                            <option value="D4" {{ old('jenjang', $prodi->jenjang) == 'D4' ? 'selected' : '' }}>D4 (Sarjana Terapan)</option>
                        </select>
                        @error('jenjang')
                            <p class="text-error font-body-xs text-body-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Prodi -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label for="nama_prodi" class="block font-label-medium text-label-medium text-on-surface">Nama Program Studi <span class="text-error">*</span></label>
                        <input type="text" name="nama_prodi" id="nama_prodi" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-colors @error('nama_prodi') border-error @enderror" placeholder="Contoh: Teknik Informatika" required>
                        @error('nama_prodi')
                            <p class="text-error font-body-xs text-body-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="space-y-1.5">
                        <label for="status" class="block font-label-medium text-label-medium text-on-surface">Status <span class="text-error">*</span></label>
                        <select name="status" id="status" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant text-body-md focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors @error('status') border-error @enderror" required>
                            <option value="1" {{ old('status', $prodi->status) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status', $prodi->status) == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <p class="text-error font-body-xs text-body-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-slate-200">
                    <a href="{{ route('prodi.index') }}" class="px-5 py-2.5 font-label-medium text-label-medium text-on-surface-variant hover:bg-slate-100 rounded-lg transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary/90 text-white font-label-medium text-label-medium rounded-lg flex items-center gap-2 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[20px]">save</span>
                        Perbarui Prodi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
