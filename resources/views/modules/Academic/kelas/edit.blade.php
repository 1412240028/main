<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('kelas.index') }}" class="text-slate-400 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                </a>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Edit Kelas</h2>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant ml-7">Perbarui data kelas {{ $kelas->nama_kelas }}.</p>
        </div>

        <div class="max-w-3xl">
            <div class="bg-white rounded-xl border border-slate-200 shadow-soft overflow-hidden">
                <form method="POST" action="{{ route('kelas.update', $kelas) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="p-6 space-y-6">
                        <!-- Nama Kelas -->
                        <div>
                            <label for="nama_kelas" class="block font-label-medium text-label-medium text-on-surface mb-2">Nama Kelas <span class="text-error">*</span></label>
                            <input id="nama_kelas" name="nama_kelas" type="text" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" placeholder="Contoh: TI24A" required autofocus />
                            <x-input-error :messages="$errors->get('nama_kelas')" class="mt-2 text-error text-xs" />
                        </div>
                        <!-- Program Studi -->
                        <div>
                            <label for="prodi_id" class="block font-label-medium text-label-medium text-on-surface mb-2">Program Studi</label>
                            <select id="prodi_id" name="prodi_id" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors">
                                <option value="">-- Pilih Program Studi --</option>
                                @foreach($prodiList as $prodi)
                                    <option value="{{ $prodi->id }}" {{ old('prodi_id', $kelas->prodi_id) == $prodi->id ? 'selected' : '' }}>
                                        [{{ $prodi->kode_prodi }}] {{ $prodi->nama_prodi }} ({{ $prodi->jenjang }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('prodi_id')" class="mt-2 text-error text-xs" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Angkatan -->
                            <div>
                                <label for="angkatan" class="block font-label-medium text-label-medium text-on-surface mb-2">Angkatan <span class="text-error">*</span></label>
                                <input id="angkatan" name="angkatan" type="number" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors" value="{{ old('angkatan', $kelas->angkatan) }}" required />
                                <x-input-error :messages="$errors->get('angkatan')" class="mt-2 text-error text-xs" />
                            </div>
                            
                            <!-- Kapasitas -->
                            <div>
                                <label for="kapasitas" class="block font-label-medium text-label-medium text-on-surface mb-2">Kapasitas Mahasiswa <span class="text-error">*</span></label>
                                <input id="kapasitas" name="kapasitas" type="number" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors" value="{{ old('kapasitas', $kelas->kapasitas) }}" required />
                                <x-input-error :messages="$errors->get('kapasitas')" class="mt-2 text-error text-xs" />
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block font-label-medium text-label-medium text-on-surface mb-2">Status Kelas <span class="text-error">*</span></label>
                            <select id="status" name="status" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors">
                                <option value="1" {{ old('status', $kelas->status) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status', $kelas->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2 text-error text-xs" />
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3">
                        <a href="{{ route('kelas.index') }}" class="px-5 py-2.5 border border-outline-variant text-on-surface-variant font-label-medium rounded-lg hover:bg-slate-100 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-primary text-white font-label-medium rounded-lg hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">save</span>
                            Perbarui Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

