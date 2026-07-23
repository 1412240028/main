<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIABSEN') }} — Auth</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary: #005e57;
                --primary-container: #157870;
                --on-primary-container: #a7fdf2;
                --primary-fixed-dim: #80d5cb;
                --secondary: #815600;
                --secondary-container: #ffb229;
                --background: #f8f9ff;
                --surface-container: #e6eeff;
                --surface-container-high: #dde9ff;
                --on-surface: #0d1c2f;
                --on-surface-variant: #3e4947;
                --outline-variant: #bdc9c6;
                --hadir: #16a34a;
            }

            body {
                font-family: 'Figtree', sans-serif;
                background-color: var(--background);
                color: var(--on-surface);
            }
            .mono { font-family: 'JetBrains Mono', monospace; }
            .material-symbols-outlined { font-size: 20px; line-height: 1; }

            .auth-grid {
                display: grid;
                grid-template-columns: 1fr;
                min-height: 100vh;
            }
            @media (min-width: 1024px) {
                .auth-grid {
                    grid-template-columns: 1.1fr 0.9fr;
                }
            }

            .brand-panel {
                background: linear-gradient(135deg, #0d1c2f 0%, #005e57 100%);
                position: relative;
                overflow: hidden;
            }
            .brand-panel::before {
                content: "";
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at 20% 30%, rgba(167,253,242, 0.15), transparent 50%),
                    radial-gradient(circle at 80% 70%, rgba(255,178,41, 0.12), transparent 45%);
            }

            .auth-card {
                background: #ffffff;
                border: 1px solid var(--outline-variant);
                border-radius: 1.5rem;
                box-shadow: 0 10px 30px -10px rgba(13,28,47,0.08);
            }

            .input-group {
                position: relative;
            }
            .input-icon {
                position: absolute;
                left: 14px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--on-surface-variant);
                pointer-events: none;
            }
            .custom-input {
                width: 100%;
                padding: 12px 14px 12px 44px;
                border-radius: 12px;
                border: 1px solid var(--outline-variant);
                background-color: #ffffff;
                color: var(--on-surface);
                font-size: 14px;
                font-family: 'Figtree', sans-serif;
                transition: all 0.2s ease;
            }
            .custom-input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(0, 94, 87, 0.12);
            }

            .btn-submit {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                width: 100%;
                padding: 13px 20px;
                background-color: var(--primary);
                color: var(--on-primary-container);
                font-weight: 700;
                font-size: 14px;
                border-radius: 12px;
                border: none;
                cursor: pointer;
                box-shadow: 0 4px 12px -2px rgba(0,94,87,0.25);
                transition: all 0.2s ease;
            }
            .btn-submit:hover {
                background-color: var(--primary-container);
                transform: translateY(-1px);
                box-shadow: 0 6px 16px -2px rgba(0,94,87,0.35);
            }
            .btn-submit:active {
                transform: translateY(0);
            }
        </style>
    </head>
    <body class="h-full antialiased selection:bg-[#005e57] selection:text-white">
        <div class="auth-grid">
            
            <!-- Left Branding Showcase Panel (Desktop) -->
            <div class="brand-panel hidden lg:flex flex-col justify-between p-12 text-white relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl overflow-hidden shrink-0 border border-white/20 shadow-md">
                        <img src="{{ asset('images/logo.jpg') }}" alt="SIABSEN Logo" class="w-full h-full object-cover" />
                    </div>
                    <div>
                        <span class="font-extrabold text-xl tracking-tight block leading-tight text-white">SIABSEN</span>
                        <span class="text-xs text-[#a7fdf2]/80 font-medium">UNIROW Tuban</span>
                    </div>
                </div>

                <div class="my-auto max-w-lg">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur border border-white/15 text-[#a7fdf2] text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-[#16a34a] animate-pulse"></span>
                        Sistem Presensi Digital Kampus
                    </div>

                    <h1 class="text-4xl font-extrabold tracking-tight leading-tight text-white">
                        Sistem Informasi Presensi Perkuliahan Terpadu.
                    </h1>

                    <p class="mt-4 text-base text-slate-200/80 leading-relaxed">
                        Kelola kehadiran perkuliahan secara akurat dan transparan. Dilengkapi pemindaian QR Code dinamis, verifikasi lokasi ruang kuliah, serta rekapitulasi data kehadiran otomatis.
                    </p>

                    <div class="mt-8 grid grid-cols-2 gap-4 border-t border-white/10 pt-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center text-[#ffddb1]">
                                <span class="material-symbols-outlined">qr_code_scanner</span>
                            </div>
                            <div>
                                <b class="block text-sm font-bold text-white">Rotasi Token</b>
                                <span class="text-xs text-slate-300">Kehadiran Terverifikasi</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center text-[#a7fdf2]">
                                <span class="material-symbols-outlined">my_location</span>
                            </div>
                            <div>
                                <b class="block text-sm font-bold text-white">Radius 500m</b>
                                <span class="text-xs text-slate-300">Validasi GPS Campus</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-xs text-slate-300/70 flex items-center justify-between border-t border-white/10 pt-4">
                    <span>&copy; {{ date('Y') }} SIABSEN UNIROW</span>
                    <span class="mono text-[#ffba49]">NIM: 1412240028</span>
                </div>
            </div>

            <!-- Right Form Section -->
            <div class="flex flex-col justify-between p-6 sm:p-10 lg:p-12 overflow-y-auto">
                
                <!-- Header / Back Link -->
                <div class="flex items-center justify-between mb-8">
                    <a href="/" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#005e57] transition-colors group">
                        <span class="material-symbols-outlined group-hover:-translate-x-1 transition-transform">arrow_back</span>
                        Kembali ke Beranda
                    </a>

                    <!-- Mobile Brand Logo -->
                    <div class="flex lg:hidden items-center gap-2">
                        <div class="w-8 h-8 rounded-lg overflow-hidden shrink-0 border border-slate-200 shadow-sm">
                            <img src="{{ asset('images/logo.jpg') }}" alt="SIABSEN Logo" class="w-full h-full object-cover" />
                        </div>
                        <span class="font-extrabold text-sm text-slate-900 tracking-tight">SIABSEN</span>
                    </div>
                </div>

                <!-- Form Card Wrapper -->
                <div class="w-full max-w-md mx-auto my-auto">
                    <div class="auth-card p-6 sm:p-8">
                        {{ $slot }}
                    </div>
                </div>

                <!-- Footer text -->
                <div class="mt-8 text-center text-xs text-slate-400">
                    Sistem Informasi Presensi Mahasiswa — Universitas PGRI Ronggolawe Tuban
                </div>

            </div>

        </div>
    </body>
</html>
