import L from "leaflet";

export function initMap(elementId = "map") {

    const map = L.map(elementId, {
        center: [-7.7770, 113.3155],
        zoom: 10,
        minZoom: 10,
        maxZoom: 18,
        maxBounds: [
            [-8.15,113.15],
            [-7.50,113.65]
        ],
        maxBoundsViscosity:1
    });

    const carto = L.tileLayer(
        'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
        {
            attribution:'© CARTO'
        }
    );

    const osm = L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap'
        }
    );

    carto.addTo(map);

    return {
        map,
        baseMaps:{
            "CARTO":carto,
            "OpenStreetMap":osm
        }
    };

}