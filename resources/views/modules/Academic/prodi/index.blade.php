<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Data Program Studi</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelola data program studi yang tersedia di kampus.</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('prodi.create') }}" class="bg-primary hover:bg-primary-container text-white font-label-medium text-label-medium px-5 py-2.5 rounded-lg flex items-center gap-2 shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    Tambah Prodi
                </a>
            @endif
        </div>

        <!-- Main Content Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-soft flex flex-col">
            
            <!-- Toolbar -->
            <div class="p-4 md:p-5 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <form method="GET" action="{{ route('prodi.index') }}" class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">
                    <div class="relative w-full sm:w-72">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama prodi..." class="w-full pl-9 pr-4 py-2 border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-colors">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-white border border-outline-variant rounded-lg text-body-sm font-label-medium hover:bg-slate-50 transition-colors shadow-sm">Cari</button>
                        @if (request('search'))
                            <a href="{{ route('prodi.index') }}" class="px-4 py-2 text-error hover:bg-error-container/50 rounded-lg text-body-sm font-label-medium transition-colors">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-200">
                            <th class="py-4 px-5 font-label-small text-label-small text-on-surface-variant font-semibold uppercase tracking-wider w-16 text-center">No</th>
                            <th class="py-4 px-5 font-label-small text-label-small text-on-surface-variant font-semibold uppercase tracking-wider">Kode Prodi</th>
                            <th class="py-4 px-5 font-label-small text-label-small text-on-surface-variant font-semibold uppercase tracking-wider">Nama Program Studi</th>
                            <th class="py-4 px-5 font-label-small text-label-small text-on-surface-variant font-semibold uppercase tracking-wider text-center">Jenjang</th>
                            <th class="py-4 px-5 font-label-small text-label-small text-on-surface-variant font-semibold uppercase tracking-wider text-center">Jumlah Kelas</th>
                            <th class="py-4 px-5 font-label-small text-label-small text-on-surface-variant font-semibold uppercase tracking-wider text-center">Status</th>
                            @if (auth()->user()->isAdmin())
                                <th class="py-4 px-5 font-label-small text-label-small text-on-surface-variant font-semibold uppercase tracking-wider text-right w-28">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white" x-data>
                        @forelse ($prodi as $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-5 font-body-sm text-body-sm text-on-surface text-center">{{ $prodi->firstItem() + $loop->index }}</td>
                                <td class="py-4 px-5">
                                    <span class="font-numeric-token font-medium text-on-surface">{{ $item->kode_prodi }}</span>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-body-md font-semibold text-on-surface">{{ $item->nama_prodi }}</div>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <span class="font-body-sm text-on-surface">{{ $item->jenjang }}</span>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-primary/10 text-primary font-label-xs text-label-xs font-bold">
                                        <span class="material-symbols-outlined text-[14px]">school</span> {{ $item->kelas_count }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if($item->status)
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
                                </td>
                                @if (auth()->user()->isAdmin())
                                    <td class="py-4 px-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('prodi.show', $item) }}" class="p-2 text-primary hover:bg-primary-container/50 rounded-lg transition-colors" title="Detail">
                                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                                            </a>
                                            <a href="{{ route('prodi.edit', $item) }}" class="p-2 text-warning hover:bg-warning-container/50 rounded-lg transition-colors" title="Edit">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                            <button type="button" @click="$dispatch('open-modal', 'delete-prodi-{{ $item->id }}')" class="p-2 text-error hover:bg-error-container/50 rounded-lg transition-colors" title="Hapus">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </div>

                                        <!-- Delete Modal -->
                                        <x-modal name="delete-prodi-{{ $item->id }}" :show="false" maxWidth="sm">
                                            <div class="p-6">
                                                <div class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center mb-4 mx-auto">
                                                    <span class="material-symbols-outlined text-error text-2xl">warning</span>
                                                </div>
                                                <h2 class="text-title-large font-bold text-on-surface text-center mb-2">Hapus Program Studi</h2>
                                                <p class="text-body-medium text-on-surface-variant text-center mb-6">
                                                    Apakah Anda yakin ingin menghapus program studi <span class="font-bold text-on-surface">{{ $item->nama_prodi }}</span>? Tindakan ini tidak dapat dibatalkan.
                                                </p>
                                                <div class="flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="flex-1 px-4 py-2 border border-outline rounded-lg text-label-large font-bold text-on-surface hover:bg-surface-variant transition-colors">
                                                        Batal
                                                    </button>
                                                    <form method="POST" action="{{ route('prodi.destroy', $item) }}" class="flex-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-full px-4 py-2 bg-error hover:bg-error/90 rounded-lg text-label-large font-bold text-white transition-colors">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </x-modal>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? '7' : '6' }}" class="py-12 px-5 text-center">
                                    <div class="flex flex-col items-center justify-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[48px] mb-3 opacity-50">domain</span>
                                        <p class="font-body-lg text-body-lg">Belum ada data program studi yang terdaftar.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($prodi->hasPages())
                <div class="p-4 md:p-5 border-t border-slate-200">
                    {{ $prodi->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
