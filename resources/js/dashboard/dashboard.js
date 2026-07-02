export async function loadDashboard() {

    const response = await fetch('/api/dashboard');

    const data = await response.json();

    document.getElementById('totalKecamatan').textContent =
        data.total_kecamatan;

    document.getElementById('totalFaskes').textContent =
        data.total_faskes;

    document.getElementById('rumahSakit').textContent =
        data.rumah_sakit;

    document.getElementById('puskesmas').textContent =
        data.puskesmas;

    document.getElementById('klinik').textContent =
        data.klinik_utama + data.klinik_pratama;

}