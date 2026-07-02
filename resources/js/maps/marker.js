import L from "leaflet";

let currentMarker = null;

export function enableMarkerPicker(map) {

    map.on("click", function (e) {

        const lat = Number(e.latlng.lat.toFixed(6));
        const lng = Number(e.latlng.lng.toFixed(6));

        // isi form
        const latitude = document.getElementById("latitude");
        const longitude = document.getElementById("longitude");

        if (latitude) latitude.value = lat;
        if (longitude) longitude.value = lng;

        // hapus marker lama
        if (currentMarker) {
            map.removeLayer(currentMarker);
        }

        // buat marker baru
        currentMarker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);

        currentMarker.bindPopup(`
            <div class="text-center">
                <strong>Lokasi Dipilih</strong>
                <br><br>

                <b>Latitude</b><br>
                ${lat}

                <br><br>

                <b>Longitude</b><br>
                ${lng}
            </div>
        `).openPopup();

        // ketika marker digeser
        currentMarker.on("dragend", function (event) {

            const position = event.target.getLatLng();

            const newLat = Number(position.lat.toFixed(6));
            const newLng = Number(position.lng.toFixed(6));

            if (latitude) latitude.value = newLat;
            if (longitude) longitude.value = newLng;

            currentMarker.setPopupContent(`
                <div class="text-center">

                    <strong>Lokasi Dipilih</strong>

                    <br><br>

                    <b>Latitude</b><br>

                    ${newLat}

                    <br><br>

                    <b>Longitude</b><br>

                    ${newLng}

                </div>
            `);

            currentMarker.openPopup();

        });

    });

}

export function resetMarker(map) {

    if (currentMarker) {

        map.removeLayer(currentMarker);

        currentMarker = null;

    }

    const latitude = document.getElementById("latitude");
    const longitude = document.getElementById("longitude");

    if (latitude) latitude.value = "";
    if (longitude) longitude.value = "";

}

export function flyToLocation(map, lat, lng) {

    map.flyTo(
        [lat, lng],
        15,
        {
            animate: true,
            duration: 1.5
        }
    );

}

export function locateUser(map) {

    if (!navigator.geolocation) {

        alert("Browser tidak mendukung Geolocation.");

        return;

    }

    navigator.geolocation.getCurrentPosition(

        function(position){

            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            flyToLocation(map, lat, lng);

        },

        function(){

            alert("Lokasi tidak dapat diakses.");

        }

    );

}