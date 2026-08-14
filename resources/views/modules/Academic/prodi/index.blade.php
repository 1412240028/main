<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Data Program Studi</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelola data program studi yang tersedia di kampus.</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('prodi.create') }}" class="bg-primary hover:bg-primary-container text-white font-label-medium px-5 py-2.5 rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    Tambah Prodi Baru
                </a>
            @endif
        </div>

        <!-- Main Content Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-soft overflow-hidden flex flex-col">
            
            <!-- Toolbar -->
            <div class="p-4 md:p-5 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <form method="GET" action="{{ route('prodi.index') }}" class="w-full sm:w-auto flex flex-col sm:flex-row gap-3 items-center">
                    <div class="relative w-full sm:w-72">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                        <input type="text" name="search" value="{{ request('search') }}" data-realtime-search="prodi-table" placeholder="Cari kode atau nama prodi..." class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-xl text-body-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-body-sm font-label-medium hover:bg-slate-50 transition-colors shadow-sm">Cari</button>
                        @if (request('search'))
                            <a href="{{ route('prodi.index') }}" class="px-4 py-2 text-error hover:bg-red-50 rounded-xl text-body-sm font-label-medium transition-colors">Reset</a>
                        @endif
                        <span data-realtime-count="prodi-table" class="hidden font-label-xs text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full animate-pulse"></span>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse" id="prodi-table">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-label-xs text-label-xs text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-5 font-medium w-16 text-center">No</th>
                            <th class="py-4 px-5 font-medium">Kode Prodi</th>
                            <th class="py-4 px-5 font-medium">Nama Program Studi</th>
                            <th class="py-4 px-5 font-medium text-center">Jenjang</th>
                            <th class="py-4 px-5 font-medium text-center">Jumlah Kelas</th>
                            <th class="py-4 px-5 font-medium text-center">Status</th>
                            @if (auth()->user()->isAdmin())
                                <th class="py-4 px-5 font-medium text-right w-28">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-body-sm text-body-sm text-on-surface" x-data>
                        @forelse ($prodi as $item)
                            <tr class="hover:bg-slate-50/80 transition-colors" data-search-text="{{ strtolower($item->kode_prodi . ' ' . $item->nama_prodi . ' ' . $item->jenjang) }}" data-status="{{ $item->status ? '1' : '0' }}">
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
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-100 text-teal-800 border border-teal-200 font-label-xs text-label-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-700 border border-red-200 font-label-xs text-label-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                @if (auth()->user()->isAdmin())
                                    <td class="py-4 px-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('prodi.show', $item) }}" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-lg transition-colors" title="Detail Prodi">
                                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                                            </a>
                                            <a href="{{ route('prodi.edit', $item) }}" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-lg transition-colors" title="Edit Prodi">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                            <button type="button" @click="$dispatch('open-modal', 'delete-prodi-{{ $item->id }}')" class="p-2 text-slate-400 hover:text-error hover:bg-red-50 rounded-lg transition-colors" title="Hapus Prodi">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </div>

                                        <!-- Delete Modal -->
                                        <x-modal name="delete-prodi-{{ $item->id }}" :show="false" maxWidth="sm">
                                            <div class="p-6">
                                                <div class="w-12 h-12 rounded-full bg-red-50 text-error flex items-center justify-center mb-4 mx-auto">
                                                    <span class="material-symbols-outlined text-2xl">warning</span>
                                                </div>
                                                <h2 class="text-headline-xl font-bold text-on-surface text-center mb-2">Hapus Program Studi</h2>
                                                <p class="text-body-sm text-on-surface-variant text-center mb-6">
                                                    Apakah Anda yakin ingin menghapus program studi <span class="font-bold text-on-surface">{{ $item->nama_prodi }}</span>? Tindakan ini tidak dapat dibatalkan.
                                                </p>
                                                <div class="flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-label-medium text-sm hover:bg-slate-50 transition-colors">
                                                        Batal
                                                    </button>
                                                    <form method="POST" action="{{ route('prodi.destroy', $item) }}" class="flex-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-error hover:bg-red-700 text-white font-label-medium text-sm flex items-center justify-center gap-2 shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0">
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
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <span class="material-symbols-outlined text-[48px] mb-3 text-slate-300">domain_disabled</span>
                                        <p class="font-body-sm">Belum ada data program studi yang terdaftar.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($prodi->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $prodi->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
