import L from "leaflet";
import { fetchGeoJSON } from "./utils";
import { getMarkerColor } from "./style";

let faskesLayer;

export async function loadFaskes(map) {
    console.log("Mulai load faskes");
    const data = await fetchGeoJSON("/api/faskes-data");
    console.log("Faskes:", data);
    
    faskesLayer = L.geoJSON(data, {
        pointToLayer(feature, latlng) {
            return L.circleMarker(latlng, {
                radius: 8,
                fillColor: getMarkerColor(feature.properties.jenis),
                color: "#ffffff",
                weight: 2,
                opacity: 1,
                fillOpacity: 0.9
            });

        },

        onEachFeature(feature, layer) {

            layer.bindPopup(`
                <div class="min-w-[220px]">

                    <h3 class="text-lg font-bold text-blue-700">
                        ${feature.properties.nama}
                    </h3>

                    <hr class="my-2">

                    <table class="text-sm">
                        <tr>
                            <td class="font-semibold pr-2">Jenis</td>
                            <td>${feature.properties.jenis}</td>
                        </tr>
                    </table>

                </div>
            `);

            layer.bindTooltip(feature.properties.nama, {
                direction: "top",
                offset: [0, -10]
            });

            // Ketika marker diklik
            layer.on("click", async () => {

                const response = await fetch(
                    `/api/faskes/${feature.properties.id}`
                );

                const data = await response.json();

                document.getElementById("fNama").textContent = data.nama;
                document.getElementById("fJenis").textContent = data.jenis;
                document.getElementById("fKecamatan").textContent = data.kecamatan;
                document.getElementById("fLat").textContent = data.latitude;
                document.getElementById("fLng").textContent = data.longitude;

                // Zoom ke marker
                map.flyTo(layer.getLatLng(), 14);

            });

        }
    });

    faskesLayer.addTo(map);
    return faskesLayer;

}
