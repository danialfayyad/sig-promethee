import L from "leaflet";

const map = L.map("map").setView([-7.777,113.315],10);

L.tileLayer(
'https://tile.openstreetmap.org/{z}/{x}/{y}.png'
).addTo(map);

let marker;

map.on("click",function(e){

    if(marker){

        map.removeLayer(marker);

    }

    marker=L.marker(e.latlng).addTo(map);

    document.getElementById("latitude").value=
        e.latlng.lat.toFixed(6);

    document.getElementById("longitude").value=
        e.latlng.lng.toFixed(6);

});