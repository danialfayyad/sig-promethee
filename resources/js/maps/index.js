import { initMap } from "./map";
import { loadKecamatan } from "./kecamatan";
import { loadFaskes } from "./faskes";
import { addControls } from "./controls";

export async function initSIG() {

    try {

        // Inisialisasi map
        const { map, baseMaps } = initMap("map");

        // Load semua layer
        const kecamatanLayer = await loadKecamatan(map);
        const faskesLayer = await loadFaskes(map);

        // Layer control + legend + scale
        addControls(
            map,
            baseMaps,
            {
                "Kecamatan": kecamatanLayer,
                "Fasilitas Kesehatan": faskesLayer
            }
        );

        // Hilangkan loading
        const loading = document.getElementById("loadingMap");

        if (loading) {

            loading.style.display = "none";

        }

    } catch (error) {

        console.error(error);

        const loading = document.getElementById("loadingMap");

        if (loading) {

            loading.innerHTML = `
                <div class="text-center">

                    <h3 class="text-red-600 font-bold">

                        Gagal memuat peta

                    </h3>

                    <p class="text-gray-500 mt-2">

                        ${error.message}

                    </p>

                </div>
            `;

        }

    }

}