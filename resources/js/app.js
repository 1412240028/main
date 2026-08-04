import Alpine from 'alpinejs';
import { initUserFilter } from './modules/user-filter';
import { initQrScanner } from './modules/qr-scanner';
import { initQrRotation } from './modules/qr-rotation';

window.Alpine = Alpine;
window.initUserFilter = initUserFilter;
window.initQrScanner = initQrScanner;
window.initQrRotation = initQrRotation;

document.addEventListener('DOMContentLoaded', () => {
    initUserFilter();
    initQrScanner();
});

Alpine.start();
