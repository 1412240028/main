<x-app-layout>
    <div class="p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        {{-- Header --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-headline-xl text-headline-xl font-bold text-on-surface">Manajemen Pengguna</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelola data akun pengguna, hak akses, dan peranan sistem SIABSEN.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="bg-primary hover:bg-primary-container text-white font-label-medium px-5 py-2.5 rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                <span class="material-symbols-outlined text-[20px]">person_add</span> Tambah User Baru
            </a>
        </div>

        {{-- Main Content Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-soft overflow-hidden">
            {{-- Toolbar: Search & Role Filter --}}
            <div class="p-4 md:p-6 border-b border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                    <input id="user-search" type="text" placeholder="Cari nama atau email..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-body-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors" />
                </div>
                <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                    <button class="role-filter-btn px-4 py-2 rounded-xl text-xs font-bold uppercase transition-colors bg-primary text-white" data-role="ALL">Semua</button>
                    <button class="role-filter-btn px-4 py-2 rounded-xl text-xs font-bold uppercase transition-colors bg-slate-100 text-slate-600 hover:bg-slate-200" data-role="ADMIN">Admin</button>
                    <button class="role-filter-btn px-4 py-2 rounded-xl text-xs font-bold uppercase transition-colors bg-slate-100 text-slate-600 hover:bg-slate-200" data-role="DOSEN">Dosen</button>
                    <button class="role-filter-btn px-4 py-2 rounded-xl text-xs font-bold uppercase transition-colors bg-slate-100 text-slate-600 hover:bg-slate-200" data-role="MAHASISWA">Mahasiswa</button>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="users-table">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-label-xs text-label-xs text-slate-500 uppercase tracking-wider">
                            <th class="px-6 py-4 font-medium">Pengguna</th>
                            <th class="px-6 py-4 font-medium">Email</th>
                            <th class="px-6 py-4 font-medium">Peran (Role)</th>
                            <th class="px-6 py-4 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-body-sm text-body-sm text-on-surface">
                        @forelse($users as $user)
                            @php
                                $initials = collect(explode(' ', $user->name))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('');
                                $roleClasses = match(strtoupper($user->role)) {
                                    'ADMIN' => 'bg-purple-100 text-purple-700 border-purple-200',
                                    'DOSEN' => 'bg-teal-100 text-teal-800 border-teal-200',
                                    'MAHASISWA' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="user-row hover:bg-slate-50/80 transition-colors" data-role="{{ strtoupper($user->role) }}" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($user->avatar)
                                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0" />
                                        @else
                                            <div class="w-9 h-9 rounded-full bg-primary/10 text-primary font-bold text-xs flex items-center justify-center shrink-0 border border-primary/20">
                                                {{ $initials }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-on-surface leading-snug">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-400 sm:hidden mt-0.5">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600 font-numeric-token">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase border {{ $roleClasses }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 text-slate-400 hover:text-primary hover:bg-slate-100 rounded-lg transition-colors" title="Edit User">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-400 hover:text-error hover:bg-red-50 rounded-lg transition-colors" title="Hapus User">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                    <span class="material-symbols-outlined text-4xl mb-2 text-slate-300">group_off</span>
                                    <p class="font-body-sm">Belum ada data akun pengguna.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($users, 'hasPages') && $users->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('user-search');
            const rows = document.querySelectorAll('.user-row');
            const filterBtns = document.querySelectorAll('.role-filter-btn');
            let currentRole = 'ALL';

            function filterUsers() {
                const query = searchInput.value.toLowerCase().trim();
                rows.forEach(row => {
                    const role = row.getAttribute('data-role');
                    const name = row.getAttribute('data-name');
                    const email = row.getAttribute('data-email');

                    const matchesRole = currentRole === 'ALL' || role === currentRole;
                    const matchesQuery = !query || name.includes(query) || email.includes(query);

                    if (matchesRole && matchesQuery) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterUsers);
            }

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-primary', 'text-white');
                        b.classList.add('bg-slate-100', 'text-slate-600');
                    });
                    btn.classList.remove('bg-slate-100', 'text-slate-600');
                    btn.classList.add('bg-primary', 'text-white');

                    currentRole = btn.getAttribute('data-role');
                    filterUsers();
                });
            });
        });
    </script>
</x-app-layout>
