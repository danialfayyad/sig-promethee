import L from 'leaflet';
import { initSIG } from './maps';
import './maps';
import { loadDashboard } from './dashboard/dashboard';
import { loadAdminMap } from './dashboard/adminMap';
import Alpine from 'alpinejs';

window.L = L;
window.Alpine = Alpine;

Alpine.start();

// ── Bootstrap ──
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('dashboardMap')) {
        loadAdminMap();
    }

    const sigMapEl = document.getElementById('map');
    if (sigMapEl && sigMapEl.offsetParent !== null) {
        initSIG();
    }

    if (document.getElementById('totalKecamatan')) {
        loadDashboard();
    }
});
