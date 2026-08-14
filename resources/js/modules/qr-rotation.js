/**
 * QR Rotation & Attendee Realtime Polling Module for SIABSEN
 * Manages automatic QR token rotation, manual token refresh, and realtime attendance stats sync
 */
export function initQrRotation(sesiId) {
    if (!sesiId) return;

    const tokenDisplay = document.getElementById('token-display');
    const projTokenDisplay = document.getElementById('projector-token-display');
    const qrContainer = document.getElementById('qr-code-container');
    const projQrContainer = document.getElementById('projector-qr-container');
    const btnRotate = document.getElementById('btn-rotate-token');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    async function fetchQr() {
        try {
            const response = await fetch(`/dosen/sesi_presensi/${sesiId}/qr`);
            if (!response.ok) return;
            const data = await response.json();

            if (data.token) {
                if (tokenDisplay) tokenDisplay.textContent = data.token;
                if (projTokenDisplay) projTokenDisplay.textContent = data.token;
            }
            if (data.qrCode) {
                if (qrContainer) qrContainer.innerHTML = data.qrCode;
                if (projQrContainer) projQrContainer.innerHTML = data.qrCode;
            }
            if (data.counts) {
                Object.keys(data.counts).forEach(status => {
                    const el = document.getElementById(`count-stat-${status}`);
                    if (el) el.textContent = data.counts[status];
                    if (status === 'HADIR') {
                        const projHadirEl = document.getElementById('proj-hadir');
                        if (projHadirEl) projHadirEl.textContent = data.counts[status];
                    }
                    if (status === 'TERLAMBAT') {
                        const projTerlambatEl = document.getElementById('proj-terlambat');
                        if (projTerlambatEl) projTerlambatEl.textContent = data.counts[status];
                    }
                });
            }
        } catch (e) {
            console.error('Failed to fetch QR & live attendance data:', e);
        }
    }

    if (btnRotate) {
        btnRotate.addEventListener('click', async function () {
            btnRotate.disabled = true;
            btnRotate.classList.add('opacity-50');
            try {
                const response = await fetch(`/dosen/sesi_presensi/${sesiId}/rotate-token`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    if (tokenDisplay) tokenDisplay.textContent = data.token;
                    if (projTokenDisplay) projTokenDisplay.textContent = data.token;
                    if (qrContainer) qrContainer.innerHTML = data.qrCode;
                    if (projQrContainer) projQrContainer.innerHTML = data.qrCode;
                }
            } catch (e) {
                console.error('Failed to rotate token:', e);
            } finally {
                btnRotate.disabled = false;
                btnRotate.classList.remove('opacity-50');
            }
        });
    }

    // Auto realtime refresh QR token & attendance stats every 4 seconds
    setInterval(fetchQr, 4000);
}
