<x-app-layout>
    <div x-data="{ viewMode: 'list' }" class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Data & Jadwal Perkuliahan</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelola jadwal perkuliahan, alokasi dosen pengampu, dan pemetaan ruang kelas.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                {{-- View Switcher --}}
                <div class="bg-slate-200/80 p-1 rounded-xl flex items-center gap-1">
                    <button type="button" @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-white text-primary shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs flex items-center gap-1.5 transition-all">
                        <span class="material-symbols-outlined text-[18px]">format_list_bulleted</span> Tabel
                    </button>
                    <button type="button" @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-white text-primary shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg text-xs flex items-center gap-1.5 transition-all">
                        <span class="material-symbols-outlined text-[18px]">calendar_view_week</span> Timetable (Mingguan)
                    </button>
                </div>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.jadwal.create') }}" class="bg-primary hover:bg-primary-container text-white font-label-medium text-label-medium px-5 py-2.5 rounded-xl flex items-center gap-2 shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                        <span class="material-symbols-outlined text-[20px]">add</span>
                        Tambah Jadwal
                    </a>
                @endif
            </div>
        </div>

        <!-- LIST VIEW -->
        <div x-show="viewMode === 'list'" class="bg-white rounded-2xl border border-slate-200 shadow-soft flex flex-col">
            <!-- Toolbar (Search & Filter) -->
            <div class="p-4 md:p-5 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <form method="GET" action="{{ route('admin.jadwal.index') }}" class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">
                    <div class="relative w-full sm:w-72">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mata kuliah, dosen, kelas..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 bg-white transition-colors">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-body-sm font-label-medium hover:bg-slate-50 transition-colors shadow-sm">Cari</button>
                        @if (request('search'))
                            <a href="{{ route('admin.jadwal.index') }}" class="px-4 py-2 text-error hover:bg-red-50 rounded-xl text-body-sm font-label-medium transition-colors">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-label-xs text-label-xs text-slate-500 uppercase tracking-wider">
                            <th class="px-6 py-4 font-medium">Mata Kuliah</th>
                            <th class="px-6 py-4 font-medium">Dosen Pengampu</th>
                            <th class="px-6 py-4 font-medium">Kelas</th>
                            <th class="px-6 py-4 font-medium">Hari & Jam</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-body-sm text-body-sm text-on-surface">
                        @forelse ($jadwal as $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-on-surface">{{ $item->mataKuliah->nama }}</div>
                                    <div class="text-xs text-slate-500 font-numeric-token mt-0.5">{{ $item->mataKuliah->kode }} • {{ $item->mataKuliah->sks }} SKS</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        @php
                                            $initials = collect(explode(' ', $item->dosen->nama))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('');
                                        @endphp
                                        <div class="w-7 h-7 rounded-full bg-primary/10 text-primary font-bold text-[10px] flex items-center justify-center shrink-0 border border-primary/20">
                                            {{ $initials }}
                                        </div>
                                        <span class="font-medium">{{ $item->dosen->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-label-xs text-label-xs font-bold border border-slate-200">
                                        {{ $item->kelas->nama_kelas }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-label-medium text-label-medium font-bold text-primary">
                                        {{ $item->hari }}
                                    </div>
                                    <div class="font-numeric-token text-xs text-slate-500 mt-0.5">
                                        {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }} • R. {{ $item->ruangan ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->status)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-label-xs text-label-xs font-bold border border-emerald-200">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 font-label-xs text-label-xs font-bold border border-slate-200">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-1">
                                    <a href="{{ route('admin.jadwal.show', $item) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-primary hover:bg-primary/10 transition-colors" title="Lihat">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('admin.jadwal.edit', $item) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Edit">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-jadwal-deletion-{{ $item->id }}')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-error hover:bg-red-50 transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>

                                        <!-- Delete Confirmation Modal -->
                                        <x-modal name="confirm-jadwal-deletion-{{ $item->id }}" focusable>
                                            <form method="POST" action="{{ route('admin.jadwal.destroy', $item) }}" class="p-6 text-left">
                                                @csrf
                                                @method('DELETE')
                                                <div class="flex items-center gap-4 mb-4">
                                                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center text-error shrink-0">
                                                        <span class="material-symbols-outlined text-[24px]">warning</span>
                                                    </div>
                                                    <div>
                                                        <h2 class="text-lg font-headline-lg font-bold text-on-surface">Yakin mau hapus jadwal ini?</h2>
                                                        <p class="mt-1 text-sm font-body-sm text-on-surface-variant">Jadwal mata kuliah {{ $item->mataKuliah->nama }} akan dihapus secara permanen.</p>
                                                    </div>
                                                </div>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 border border-slate-200 text-on-surface-variant font-label-medium rounded-xl hover:bg-slate-50 transition-colors">
                                                        Batal
                                                    </button>
                                                    <button type="submit" class="px-4 py-2 bg-error text-white font-label-medium rounded-xl hover:bg-red-700 transition-colors shadow-sm">
                                                        Hapus Jadwal
                                                    </button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    <span class="material-symbols-outlined text-4xl mb-2 text-slate-300">event_busy</span>
                                    <p class="font-body-sm">Belum ada data jadwal yang terdaftar.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if ($jadwal->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $jadwal->links() }}
                </div>
            @endif
        </div>

        <!-- WEEKLY TIMETABLE GRID VIEW -->
        <div x-show="viewMode === 'grid'" style="display: none;" class="space-y-6">
            @php
                $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                $jadwalGrouped = $jadwal->groupBy('hari');
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($hariList as $hari)
                    @php $itemsHari = $jadwalGrouped->get($hari, collect()); @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-soft overflow-hidden flex flex-col">
                        <div class="px-5 py-4 bg-primary text-white flex items-center justify-between font-bold">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>{{ $hari }}</span>
                            </div>
                            <span class="text-xs bg-white/20 px-2.5 py-0.5 rounded-full font-normal">{{ $itemsHari->count() }} Kelas</span>
                        </div>
                        <div class="p-4 flex-1 space-y-3 bg-slate-50/50">
                            @forelse($itemsHari as $j)
                                <div class="p-4 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-primary/50 transition-all">
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="text-xs font-bold px-2 py-0.5 rounded bg-teal-100 text-teal-800 font-numeric-token">
                                            {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                                        </span>
                                        <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">R. {{ $j->ruangan ?? '-' }}</span>
                                    </div>
                                    <h4 class="font-bold text-on-surface leading-snug">{{ $j->mataKuliah->nama }}</h4>
                                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">school</span> {{ $j->kelas->nama_kelas }} • {{ $j->mataKuliah->sks }} SKS
                                    </p>
                                    <p class="text-xs text-slate-600 mt-2 font-medium flex items-center gap-1 border-t border-slate-100 pt-2">
                                        <span class="material-symbols-outlined text-[14px] text-slate-400">person</span> {{ $j->dosen->nama }}
                                    </p>
                                </div>
                            @empty
                                <div class="p-6 text-center text-slate-400">
                                    <p class="text-xs">Tidak ada perkuliahan</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
