<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIABSEN') }}</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        <style>
            .material-symbols-outlined {
                font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            }
            .material-symbols-outlined[data-weight="fill"] {
                font-variation-settings: 'FILL' 1;
            }
            
            /* Subtle scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            ::-webkit-scrollbar-track {
                background: transparent;
            }
            ::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 text-on-surface font-body-base overflow-x-hidden antialiased">
        <div x-data="{ sidebarOpen: false }" class="flex min-h-screen w-full">
            
            {{-- Mobile Sidebar Overlay --}}
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/50 z-40 md:hidden backdrop-blur-sm" 
                 @click="sidebarOpen = false" 
                 style="display: none;"></div>
            
            {{-- SideNavBar --}}
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="h-screen w-sidebar-expanded fixed left-0 top-0 bg-slate-900 border-r border-slate-800 z-50 flex flex-col p-4 transition-transform duration-300 ease-in-out md:translate-x-0">
                {{-- Header/Brand --}}
                <div class="flex items-center gap-3 mb-8 px-2 mt-2">
                    <div class="w-10 h-10 rounded-xl overflow-hidden shrink-0 border border-slate-700 shadow-sm">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo SIABSEN" class="w-full h-full object-cover" />
                    </div>
                    <div>
                        <h1 class="font-headline-2xl text-headline-2xl font-bold text-white tracking-tight">SIABSEN</h1>
                        <p class="font-label-xs text-label-xs text-slate-400">Portal Akademik</p>
                    </div>
                </div>

                {{-- Navigation Links --}}
                <nav class="flex-1 space-y-1 overflow-y-auto pr-1">
                    @php
                        $role = auth()->user()->role;
                        $dashboardRoute = route('dashboard');
                    @endphp

                    {{-- Dashboard --}}
                    <a href="{{ $dashboardRoute }}" class="{{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('dosen.dashboard') || request()->routeIs('mahasiswa.dashboard') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                        <span class="material-symbols-outlined" data-weight="fill">dashboard</span>
                        Dashboard
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">manage_accounts</span>
                            Manajemen Users
                        </a>
                        <a href="{{ route('prodi.index') }}" class="{{ request()->routeIs('prodi.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">domain</span>
                            Program Studi
                        </a>
                        <a href="{{ route('kelas.index') }}" class="{{ request()->routeIs('kelas.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">school</span>
                            Manajemen Kelas
                        </a>
                        <a href="{{ route('mata_kuliah.index') }}" class="{{ request()->routeIs('mata_kuliah.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">menu_book</span>
                            Mata Kuliah
                        </a>
                        <a href="{{ route('dosen.index') }}" class="{{ request()->routeIs('dosen.*') && !request()->routeIs('dosen.dashboard') && !request()->routeIs('dosen.sesi_presensi.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">person_4</span>
                            Dosen
                        </a>
                        <a href="{{ route('mahasiswa.index') }}" class="{{ request()->routeIs('mahasiswa.*') && !request()->routeIs('mahasiswa.dashboard') && !request()->routeIs('mahasiswa.presensi.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">group</span>
                            Mahasiswa
                        </a>
                        <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">event</span>
                            Jadwal Kuliah
                        </a>
                    @elseif (auth()->user()->isDosen())
                        <a href="{{ route('kelas.index') }}" class="{{ request()->routeIs('kelas.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">school</span>
                            Manajemen Kelas
                        </a>
                        <a href="{{ route('dosen.sesi_presensi.index') }}" class="{{ request()->routeIs('dosen.sesi_presensi.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">co_present</span>
                            Sesi Presensi
                        </a>
                    @endif

                    {{-- Laporan Riwayat --}}
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.presensi.rekap') }}" class="{{ request()->routeIs('admin.presensi.rekap') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">history_edu</span>
                            Laporan Riwayat
                        </a>
                    @elseif (auth()->user()->isDosen())
                        <a href="{{ route('dosen.sesi_presensi.index') }}" class="text-slate-400 hover:text-white hover:bg-slate-800 transition-colors flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">history_edu</span>
                            Laporan Riwayat
                        </a>
                    @elseif (auth()->user()->isMahasiswa())
                        <a href="{{ route('mahasiswa.presensi.history') }}" class="{{ request()->routeIs('mahasiswa.presensi.history') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">history_edu</span>
                            Laporan Riwayat
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        {{-- Kalender Akademik (dummy) --}}
                        <a href="{{ route('admin.kalender.index') }}" class="{{ request()->routeIs('admin.kalender.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg transition-colors font-label-medium text-label-medium">
                            <span class="material-symbols-outlined">calendar_month</span>
                            Kalender Akademik
                        </a>
                    @endif
                    
                    {{-- Pengaturan --}}
                    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'bg-primary text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800 transition-colors' }} flex items-center gap-3 px-4 py-3 rounded-lg font-label-medium text-label-medium">
                        <span class="material-symbols-outlined">settings</span>
                        Pengaturan
                    </a>
                </nav>

                {{-- User Profile (Bottom of Sidebar) --}}
                <div class="mt-auto pt-4 border-t border-slate-800">
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <div onclick="document.getElementById('logout-form').submit();" class="flex items-center gap-3 px-2 py-2 hover:bg-slate-800 rounded-lg cursor-pointer transition-colors group relative">
                            @if (auth()->user()->avatar)
                                <img class="w-8 h-8 rounded-full object-cover" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" />
                            @else
                                <div class="w-8 h-8 rounded-full bg-primary text-white font-bold flex items-center justify-center text-xs flex-shrink-0">
                                    {{ substr(auth()->user()->name, 0, 2) }}
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="font-label-medium text-label-medium text-white truncate">{{ auth()->user()->name }}</p>
                                <p class="font-label-xs text-label-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <span class="material-symbols-outlined text-slate-500 group-hover:text-error transition-colors absolute right-2 opacity-0 group-hover:opacity-100">logout</span>
                        </div>
                    </form>
                </div>
            </aside>

            {{-- Main Content Canvas --}}
            <main class="flex-1 flex flex-col md:ml-sidebar-expanded min-h-screen pt-navbar-height bg-background">
                
                {{-- TopNavBar --}}
                <header class="bg-surface dark:bg-on-background border-b border-outline-variant shadow-soft h-navbar-height flex items-center justify-between px-4 md:px-8 z-30 fixed top-0 left-0 right-0 md:left-sidebar-expanded">
                    {{-- Mobile Menu Trigger --}}
                    <button @click="sidebarOpen = true" class="md:hidden p-2 -ml-2 text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:opacity-80">
                        <span class="material-symbols-outlined">menu</span>
                    </button>

                    <div class="hidden md:block">
                        <!-- Left side of header (Empty for now) -->
                    </div>

                    {{-- Right Actions --}}
                    <div class="flex items-center gap-3" x-data="{ notifyOpen: false, helpOpen: false, readNotifications: false }">
                        <div class="relative hidden sm:block">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
                            <input class="pl-10 pr-4 py-2 border border-outline-variant rounded-lg text-body-sm font-body-sm focus:outline-none focus:ring-2 focus:ring-primary-container focus:border-transparent w-64 bg-transparent" placeholder="Cari data..." type="text" />
                        </div>

                        {{-- 1. NOTIFICATIONS DROPDOWN --}}
                        <div class="relative">
                            <button @click="notifyOpen = !notifyOpen" class="p-2 text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:opacity-80 relative rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800" title="Pemberitahuan">
                                <span class="material-symbols-outlined">notifications</span>
                                @if (isset($globalNotifications) && $globalNotifications->count() > 0)
                                    <span x-show="!readNotifications" class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-error rounded-full ring-2 ring-white"></span>
                                @endif
                            </button>

                            {{-- Notification Panel --}}
                            <div x-show="notifyOpen" 
                                 @click.away="notifyOpen = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200 z-50 overflow-hidden"
                                 style="display: none;">
                                
                                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/80 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-headline-sm font-bold text-on-surface">Pemberitahuan</h3>
                                        @if (isset($globalNotifications) && $globalNotifications->count() > 0)
                                            <span x-show="!readNotifications" class="px-2 py-0.5 text-xs font-bold bg-primary/10 text-primary rounded-full">
                                                {{ $globalNotifications->count() }} Baru
                                            </span>
                                        @endif
                                    </div>
                                    <button @click="readNotifications = true" class="text-xs font-label-medium text-primary hover:underline">
                                        Tandai dibaca
                                    </button>
                                </div>

                                <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                                    @forelse ($globalNotifications ?? [] as $notify)
                                        <a href="{{ $notify['url'] }}" @click="notifyOpen = false" class="p-4 flex gap-3 hover:bg-slate-50 transition-colors group block">
                                            <div class="w-10 h-10 rounded-xl {{ $notify['color'] }} flex items-center justify-center shrink-0">
                                                <span class="material-symbols-outlined text-[20px]">{{ $notify['icon'] }}</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between mb-0.5">
                                                    <p class="font-label-medium text-xs font-bold text-on-surface group-hover:text-primary transition-colors truncate">{{ $notify['title'] }}</p>
                                                    <span class="text-[11px] text-slate-400 font-label-xs shrink-0 ml-2">{{ $notify['time'] }}</span>
                                                </div>
                                                <p class="text-xs text-on-surface-variant line-clamp-2 leading-relaxed">{{ $notify['message'] }}</p>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="py-10 px-4 text-center">
                                            <span class="material-symbols-outlined text-slate-300 text-4xl mb-2">notifications_off</span>
                                            <p class="text-xs text-slate-500 font-medium">Tidak ada pemberitahuan baru.</p>
                                        </div>
                                    @endforelse
                                </div>

                                <div class="p-3 border-t border-slate-100 bg-slate-50 text-center">
                                    <span class="text-xs text-slate-400 font-label-xs">Sistem Presensi Digital SIABSEN UNIROW</span>
                                </div>
                            </div>
                        </div>

                        {{-- 2. HELP / PANDUAN BUTTON & MODAL --}}
                        <div>
                            <button @click="helpOpen = true" class="p-2 text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:opacity-80 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 hidden sm:block" title="Pusat Bantuan & Panduan">
                                <span class="material-symbols-outlined">help</span>
                            </button>

                            {{-- Help Modal --}}
                            <div x-show="helpOpen" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
                                 style="display: none;">
                                
                                <div @click.away="helpOpen = false" 
                                     class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[85vh]">
                                    
                                    {{-- Modal Header --}}
                                    <div class="px-6 py-5 bg-gradient-to-r from-primary to-primary-container text-white flex items-center justify-between shrink-0">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur flex items-center justify-center">
                                                <span class="material-symbols-outlined text-[24px]">help_center</span>
                                            </div>
                                            <div>
                                                <h3 class="font-headline-sm font-bold text-lg leading-tight">Pusat Bantuan SIABSEN</h3>
                                                <p class="text-xs text-white/80 font-body-sm mt-0.5">Panduan penggunaan & informasi layanan teknis</p>
                                            </div>
                                        </div>
                                        <button @click="helpOpen = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">close</span>
                                        </button>
                                    </div>

                                    {{-- Modal Content --}}
                                    <div class="p-6 overflow-y-auto space-y-6 flex-1 text-on-surface">
                                        
                                        {{-- Contact Support Banner --}}
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div class="p-4 rounded-xl bg-teal-50 border border-teal-100 flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                                    <span class="material-symbols-outlined text-[20px]">support_agent</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-slate-800">Helpdesk IT UNIROW</p>
                                                    <p class="text-xs text-slate-600">Gedung Rektorat Lt. 2</p>
                                                    <p class="text-[11px] text-primary font-bold mt-0.5">08:00 - 16:00 WIB</p>
                                                </div>
                                            </div>
                                            <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-blue-600/10 text-blue-600 flex items-center justify-center shrink-0">
                                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-slate-800">Email Support</p>
                                                    <p class="text-xs text-slate-600">it-support@unirow.ac.id</p>
                                                    <p class="text-[11px] text-blue-600 font-bold mt-0.5">Respon Max 1x24 Jam</p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- FAQ Accordion --}}
                                        <div>
                                            <h4 class="font-label-medium font-bold text-slate-900 mb-3 flex items-center gap-2 text-sm">
                                                <span class="material-symbols-outlined text-primary text-[18px]">quiz</span>
                                                Pertanyaan Sering Diajukan (FAQ)
                                            </h4>
                                            
                                            <div class="space-y-3" x-data="{ activeFaq: 1 }">
                                                {{-- FAQ 1 --}}
                                                <div class="border border-slate-200 rounded-xl overflow-hidden">
                                                    <button @click="activeFaq = activeFaq === 1 ? 0 : 1" class="w-full px-4 py-3 bg-slate-50 hover:bg-slate-100/80 text-left font-label-medium text-xs font-bold text-slate-800 flex justify-between items-center transition-colors">
                                                        <span>Bagaimana cara melakukan Scan QR Presensi Mahasiswa?</span>
                                                        <span class="material-symbols-outlined text-slate-400 text-[18px]" :class="{ 'rotate-180': activeFaq === 1 }">expand_more</span>
                                                    </button>
                                                    <div x-show="activeFaq === 1" class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                                                        Buka menu <strong>Scan QR</strong> pada dashboard mahasiswa, izinkan akses kamera HP Anda, lalu arahkan kamera ke layar proyektor dosen untuk memindai token QR. Jika kendala GPS terjadi, pastikan lokasi HP diaktifkan.
                                                    </div>
                                                </div>

                                                {{-- FAQ 2 --}}
                                                <div class="border border-slate-200 rounded-xl overflow-hidden">
                                                    <button @click="activeFaq = activeFaq === 2 ? 0 : 2" class="w-full px-4 py-3 bg-slate-50 hover:bg-slate-100/80 text-left font-label-medium text-xs font-bold text-slate-800 flex justify-between items-center transition-colors">
                                                        <span>Bagaimana cara mengajukan permohonan Izin atau Sakit?</span>
                                                        <span class="material-symbols-outlined text-slate-400 text-[18px]" :class="{ 'rotate-180': activeFaq === 2 }">expand_more</span>
                                                    </button>
                                                    <div x-show="activeFaq === 2" class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                                                        Masuk ke menu <strong>Layanan Izin</strong>, klik tombol <strong>Pengajuan Baru</strong>, pilih mata kuliah & tanggal perizinan, sertakan keterangan serta upload dokumen pendukung (seperti Surat Keterangan Dokter).
                                                    </div>
                                                </div>

                                                {{-- FAQ 3 --}}
                                                <div class="border border-slate-200 rounded-xl overflow-hidden">
                                                    <button @click="activeFaq = activeFaq === 3 ? 0 : 3" class="w-full px-4 py-3 bg-slate-50 hover:bg-slate-100/80 text-left font-label-medium text-xs font-bold text-slate-800 flex justify-between items-center transition-colors">
                                                        <span>Apa yang harus dilakukan jika presensi saya tercatat Alpha padahal hadir?</span>
                                                        <span class="material-symbols-outlined text-slate-400 text-[18px]" :class="{ 'rotate-180': activeFaq === 3 }">expand_more</span>
                                                    </button>
                                                    <div x-show="activeFaq === 3" class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                                                        Anda dapat mengajukan tiket pada menu <strong>Komplain Presensi</strong>. Sertakan bukti kehadiran (seperti foto suasana kelas atau catatan dosen) agar divalidasi oleh dosen pengampu / admin.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Footer --}}
                                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end shrink-0">
                                        <button @click="helpOpen = false" class="px-5 py-2 bg-primary text-white font-label-medium text-xs rounded-lg hover:bg-primary-container transition-colors shadow-sm">
                                            Tutup Panduan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                {{-- Dashboard Content Area --}}
                <div class="flex-1 flex flex-col">
                    {{-- Flash Messages --}}
                    <div class="p-4 md:p-8 md:pb-0 pb-0 space-y-2">
                        @if (session('success'))
                            <div class="bg-green-50 border border-green-200 text-status-hadir px-4 py-3 rounded-lg relative flex items-center gap-2 shadow-sm" role="alert">
                                <span class="material-symbols-outlined">check_circle</span>
                                <span class="font-medium text-sm">{{ session('success') }}</span>
                            </div>
                        @endif
                        @if (session('info'))
                            <div class="bg-blue-50 border border-blue-200 text-status-izin px-4 py-3 rounded-lg relative flex items-center gap-2 shadow-sm" role="alert">
                                <span class="material-symbols-outlined">info</span>
                                <span class="font-medium text-sm">{{ session('info') }}</span>
                            </div>
                        @endif
                        @if (session('error') || session('danger'))
                            <div class="bg-red-50 border border-red-200 text-error px-4 py-3 rounded-lg relative flex items-center gap-2 shadow-sm" role="alert">
                                <span class="material-symbols-outlined">error</span>
                                <span class="font-medium text-sm">{{ session('error') ?: session('danger') }}</span>
                            </div>
                        @endif
                    </div>

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
