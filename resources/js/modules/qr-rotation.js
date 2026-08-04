/**
 * QR Rotation & Attendee Polling Module for SIABSEN
 * Manages automatic QR token rotation & manual token refresh in Dosen Session View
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
        } catch (e) {
            console.error('Failed to fetch QR:', e);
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

    // Auto refresh QR token every 15 seconds
    setInterval(fetchQr, 15000);
}
