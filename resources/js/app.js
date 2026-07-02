// import './bootstrap';
import { initSIG } from "./maps";
import './maps';
import { loadDashboard } from './dashboard/dashboard';
import { loadAdminMap } from "./dashboard/adminMap";
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// =============================
// Leaflet
// =============================


document.addEventListener('DOMContentLoaded', () => {

    if(document.getElementById("dashboardMap")){
        loadAdminMap();
    }
    
        if (document.getElementById("map")) {
        initSIG();
    }
    
    // Load statistik dashboard
    if (document.getElementById('totalKecamatan')) {
        loadDashboard();
    }
    
    if(document.getElementById("dashboardMap")){
        loadAdminMap();
    }


});