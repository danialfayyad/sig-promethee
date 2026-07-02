import { initMap } from "../maps/map";
import { loadKecamatan } from "../maps/kecamatan";
import { loadFaskes } from "../maps/faskes";

export async function loadAdminMap() {

    if (!document.getElementById("dashboardMap")) return;

    const { map } = initMap("dashboardMap");

    await loadKecamatan(map);
    await loadFaskes(map);

    map.invalidateSize();
}