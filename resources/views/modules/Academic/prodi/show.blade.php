<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        
        <!-- Back Button & Header -->
        <div class="mb-8">
            <a href="{{ route('prodi.index') }}" class="inline-flex items-center gap-2 text-primary font-label-medium hover:bg-primary-container/50 px-3 py-1.5 rounded-lg transition-colors -ml-3 mb-4 w-fit">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                Kembali
            </a>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Detail Program Studi</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Informasi lengkap tentang program studi {{ $prodi->nama_prodi }}.</p>
                </div>
                @if (auth()->user()->isAdmin())
                    <div class="flex gap-2">
                        <a href="{{ route('prodi.edit', $prodi) }}" class="bg-warning hover:bg-warning/90 text-white font-label-medium text-label-medium px-5 py-2.5 rounded-lg flex items-center gap-2 shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                            Edit Prodi
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Info Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-slate-200 shadow-soft overflow-hidden">
                    <div class="p-6 border-b border-slate-200 bg-slate-50/50 flex flex-col items-center text-center">
                        <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-primary text-[40px]">domain</span>
                        </div>
                        <h3 class="font-title-large text-title-large font-bold text-on-surface">{{ $prodi->nama_prodi }}</h3>
                        <p class="font-numeric-token text-body-md text-on-surface-variant mt-1">{{ $prodi->kode_prodi }}</p>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="font-label-small text-label-small text-on-surface-variant uppercase tracking-wider mb-1">Jenjang</p>
                            <p class="font-body-md text-on-surface font-medium">{{ $prodi->jenjang }}</p>
                        </div>
                        <div>
                            <p class="font-label-small text-label-small text-on-surface-variant uppercase tracking-wider mb-1">Status</p>
                            @if($prodi->status)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success font-label-xs text-label-xs font-bold border border-success/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error/10 text-error font-label-xs text-label-xs font-bold border border-error/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                        <div>
                            <p class="font-label-small text-label-small text-on-surface-variant uppercase tracking-wider mb-1">Dibuat Pada</p>
                            <p class="font-body-md text-on-surface">{{ $prodi->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="font-label-small text-label-small text-on-surface-variant uppercase tracking-wider mb-1">Terakhir Diperbarui</p>
                            <p class="font-body-md text-on-surface">{{ $prodi->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Kelas -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-slate-200 shadow-soft flex flex-col h-full">
                    <div class="p-5 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
                        <h3 class="font-title-medium text-title-medium font-bold text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px] text-primary">school</span>
                            Daftar Kelas
                        </h3>
                        <span class="inline-flex items-center justify-center bg-primary/10 text-primary font-label-small text-label-small font-bold px-3 py-1 rounded-full">
                            {{ $prodi->kelas->count() }} Kelas
                        </span>
                    </div>

                    <div class="p-5 flex-1">
                        @if($prodi->kelas->isEmpty())
                            <div class="h-full flex flex-col items-center justify-center text-center py-12">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                                    <span class="material-symbols-outlined text-[32px] text-slate-400">school</span>
                                </div>
                                <h4 class="font-title-medium font-bold text-on-surface mb-2">Belum Ada Kelas</h4>
                                <p class="font-body-md text-on-surface-variant max-w-sm">Program studi ini belum memiliki kelas yang terdaftar.</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($prodi->kelas as $kelas)
                                    <div class="border border-slate-200 rounded-lg p-4 hover:border-primary/30 hover:bg-slate-50 transition-colors">
                                        <div class="flex justify-between items-start mb-2">
                                            <h4 class="font-title-small font-bold text-on-surface">{{ $kelas->nama_kelas }}</h4>
                                            @if($kelas->status)
                                                <span class="w-2 h-2 rounded-full bg-success mt-1.5" title="Aktif"></span>
                                            @else
                                                <span class="w-2 h-2 rounded-full bg-error mt-1.5" title="Nonaktif"></span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-4 text-on-surface-variant text-body-sm mt-3">
                                            <div class="flex items-center gap-1.5" title="Angkatan">
                                                <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                                <span>{{ $kelas->angkatan }}</span>
                                            </div>
                                            <div class="flex items-center gap-1.5" title="Jumlah Mahasiswa / Kapasitas">
                                                <span class="material-symbols-outlined text-[16px]">group</span>
                                                <span>{{ $kelas->mahasiswa_count }} / {{ $kelas->kapasitas }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
