/**
 * QR Scanner Module for SIABSEN
 * Integrates HTML5 Camera QR Scanning & Geolocation capture
 */
export function initQrScanner() {
    const startButton = document.getElementById('start-camera');
    const stopButton = document.getElementById('stop-camera');
    const videoOverlay = document.getElementById('video-overlay');
    const scannerGuide = document.getElementById('scanner-guide');
    const statusBox = document.getElementById('scanner-status');
    const tokenInput = document.getElementById('token');
    const form = document.getElementById('scan-form');

    if (!startButton || !tokenInput || !form) return;

    let html5QrCode = null;
    let scanning = false;

    const setStatus = (message, type = 'neutral') => {
        const classes = {
            neutral: 'border-slate-200 bg-slate-50 text-slate-600',
            success: 'border-green-200 bg-green-50 text-green-700',
            warning: 'border-amber-200 bg-amber-50 text-amber-700',
            danger: 'border-error/20 bg-error-container/30 text-error',
        };
        const iconMap = {
            neutral: 'info',
            success: 'check_circle',
            warning: 'warning',
            danger: 'error'
        };

        if (statusBox) {
            statusBox.className = `mt-4 rounded-lg border px-4 py-3 text-sm font-label-medium flex items-center gap-2 transition-colors duration-300 ${classes[type]}`;
            statusBox.innerHTML = `<span class="material-symbols-outlined text-[18px]">${iconMap[type]}</span><span id="status-text">${message}</span>`;
        }
    };

    const stopCamera = async () => {
        if (html5QrCode && scanning) {
            try {
                await html5QrCode.stop();
            } catch (err) {
                console.error("Failed to stop scanner", err);
            }
        }
        scanning = false;

        if (startButton) startButton.classList.remove('hidden');
        if (stopButton) {
            stopButton.classList.add('hidden');
            stopButton.classList.remove('flex');
        }
        if (videoOverlay) {
            videoOverlay.classList.remove('hidden');
            videoOverlay.classList.add('flex');
        }
        if (scannerGuide) scannerGuide.classList.add('hidden');
    };

    const onScanSuccess = (decodedText) => {
        if (!scanning) return;

        tokenInput.value = decodedText.trim();
        setStatus('QR berhasil terbaca! Mengirim presensi...', 'success');
        stopCamera();
        form.submit();
    };

    startButton.addEventListener('click', async () => {
        try {
            setStatus('Meminta izin akses kamera...', 'neutral');

            if (typeof Html5Qrcode === 'undefined') {
                setStatus('Library pemindai QR belum siap. Silakan muat ulang halaman.', 'danger');
                return;
            }

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("qr-video");
            }

            await html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 },
                    aspectRatio: 1.333334,
                    disableFlip: false
                },
                onScanSuccess,
                () => {}
            );

            scanning = true;

            startButton.classList.add('hidden');
            if (stopButton) {
                stopButton.classList.remove('hidden');
                stopButton.classList.add('flex');
            }
            if (videoOverlay) {
                videoOverlay.classList.add('hidden');
                videoOverlay.classList.remove('flex');
            }
            if (scannerGuide) scannerGuide.classList.remove('hidden');

            setStatus('Kamera aktif. Posisikan QR Code di dalam bingkai layar.', 'success');
        } catch (error) {
            stopCamera();
            setStatus('Gagal membuka kamera. Pastikan izin kamera aktif (Allow) dan akses via HTTPS atau localhost.', 'danger');
            console.error(error);
        }
    });

    if (stopButton) {
        stopButton.addEventListener('click', () => {
            stopCamera();
            setStatus('Kamera dihentikan. Silakan klik "Mulai Kamera" untuk memindai.', 'neutral');
        });
    }

    // Geolocation capture
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                if (latInput) latInput.value = pos.coords.latitude;
                if (lngInput) lngInput.value = pos.coords.longitude;
            },
            (err) => {
                console.warn('Geolocation disabled or denied:', err.message);
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }

    // Token uppercase format
    tokenInput.addEventListener('input', (e) => {
        e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });

    window.addEventListener('beforeunload', () => {
        if (scanning && html5QrCode) {
            html5QrCode.stop().catch(err => console.error(err));
        }
    });
}
