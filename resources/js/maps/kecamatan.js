import L from "leaflet";
import { fetchGeoJSON } from "./utils";
import { polygonStyle, highlightStyle } from "./style";

let geojsonLayer;

export async function loadKecamatan(map) {

    console.log("Mulai load kecamatan");
    const data = await fetchGeoJSON("/api/geojson-probolinggo");
    console.log("GeoJSON:", data);
    geojsonLayer = L.geoJSON(data, {

        style: polygonStyle,

        onEachFeature(feature, layer) {

            layer.bindPopup(`
                <div class="text-center">
                    <h3 class="font-bold text-lg">
                        ${feature.properties.nama}
                    </h3>
                    <p class="text-gray-500">
                        Kecamatan
                    </p>
                </div>
            `);

            layer.on({
                mouseover(e){
                    e.target.setStyle(highlightStyle);
                },

                mouseout(e){
                    geojsonLayer.resetStyle(e.target);
                },

                click: async function () {
                    map.fitBounds(layer.getBounds(), {
                        padding: [30, 30]
                    });

                    const response = await fetch(
                        `/api/kecamatan/${feature.properties.id}`
                    );

                    const data = await response.json();

                    // Sidebar ringkasan (landing page)
                    document.getElementById("infoNama").textContent =
                        data.nama ?? "-";

                    document.getElementById("infoNetFlow").textContent =
                        data.net_flow != null ? Number(data.net_flow).toFixed(4) : "-";

                    document.getElementById("infoRank").textContent =
                        data.rank ? `#${data.rank}` : "-";

                    // Munculkan tombol menuju halaman detail
                    const btn = document.getElementById("btnDetailKecamatan");
                    if (btn) {
                        btn.href = `/kecamatan/${feature.properties.id}`;
                        btn.classList.remove("hidden");
                        btn.classList.add("flex");
                    }

                    // Sembunyikan hint "klik salah satu wilayah..."
                    document.getElementById("hintBelumPilih")?.classList.add("hidden");

                }

            });

        }

    });

    geojsonLayer.addTo(map);
    return geojsonLayer;
}