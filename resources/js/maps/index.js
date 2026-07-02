import { initMap } from "./map";
import { loadKecamatan } from "./kecamatan";
import { loadFaskes } from "./faskes";
import { addControls } from "./controls";

export async function initSIG() {

    try {

        const { map, baseMaps } = initMap("map");

        // supaya bisa dicek dari console
        window.map = map;

        const kecamatanLayer = await loadKecamatan(map);
        const faskesLayer = await loadFaskes(map);

        addControls(map, baseMaps, {
            Kecamatan: kecamatanLayer,
            "Fasilitas Kesehatan": faskesLayer
        });

        // PAKSA leaflet menghitung ulang ukuran
        setTimeout(() => {
            map.invalidateSize();
            map.fitBounds(kecamatanLayer.getBounds());
        }, 300);

        document.getElementById("loadingMap")?.remove();

    } catch (e) {
        console.error(e);
    }
}