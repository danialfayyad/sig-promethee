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
                        padding: [30,30]
                    });

                    const response = await fetch(
                        `/api/kecamatan/${feature.properties.id}`
                    );

                    const data = await response.json();

                    document.getElementById("infoNama").textContent =
                        data.nama;

                    document.getElementById("infoPenduduk").textContent =
                        data.penduduk;

                    document.getElementById("infoKepadatan").textContent =
                        data.kepadatan;

                    document.getElementById("infoFaskes").textContent =
                        data.jumlah_faskes;

                    document.getElementById("infoTenaga").textContent =
                        data.tenaga_medis;

                }

            });

        }

    });

    geojsonLayer.addTo(map);

    return geojsonLayer;

}