import L from "leaflet";

export function initMap(elementId = "map") {
    const map = L.map(elementId, {
        center: [-7.7770, 113.3155],
        zoom: 10,
        minZoom: 10,
        maxZoom: 18,
        maxBounds: [
            [-8.15, 113.15],
            [-7.50, 113.65],
        ],
        maxBoundsViscosity: 1,
    });

    const osm = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors",
        maxZoom: 19,
    });

    const satellite = L.tileLayer(
        "https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}",
        {
            attribution: "Tiles &copy; Esri",
            maxZoom: 18,
        }
    );

    osm.addTo(map);

    return {
        map,
        baseMaps: {
            OpenStreetMap: osm,
            Satelit: satellite,
        },
    };
}
