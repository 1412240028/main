import Alpine from 'alpinejs';
import { initUserFilter } from './modules/user-filter';
import { initQrScanner } from './modules/qr-scanner';
import { initQrRotation } from './modules/qr-rotation';
import { initRealtimeFilter } from './modules/realtime-filter';

window.Alpine = Alpine;
window.initUserFilter = initUserFilter;
window.initQrScanner = initQrScanner;
window.initQrRotation = initQrRotation;
window.initRealtimeFilter = initRealtimeFilter;

document.addEventListener('DOMContentLoaded', () => {
    initUserFilter();
    initQrScanner();
    initRealtimeFilter();
});

Alpine.start();
