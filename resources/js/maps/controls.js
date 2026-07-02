import L from "leaflet";

export function addControls(map, baseMaps = {}, overlays = {}) {

    // Layer Control
    L.control.layers(baseMaps, overlays, {
        collapsed: false,
        position: "topright"
    }).addTo(map);

    // Scale
    L.control.scale({
        imperial: false,
        position: "bottomleft"
    }).addTo(map);

    // Legend
    const legend = L.control({
        position: "bottomright"
    });

    legend.onAdd = function () {

        const div = L.DomUtil.create("div", "info legend");

        div.innerHTML = `

            <div style="
                background:white;
                padding:12px;
                border-radius:10px;
                box-shadow:0 2px 10px rgba(0,0,0,.2);
                font-size:14px;
                line-height:24px;
            ">

                <strong>Legenda</strong>

                <hr style="margin:8px 0;">

                <div>
                    <span style="
                        display:inline-block;
                        width:14px;
                        height:14px;
                        background:#ef4444;
                        border-radius:50%;
                        margin-right:8px;
                    "></span>

                    Rumah Sakit
                </div>

                <div>
                    <span style="
                        display:inline-block;
                        width:14px;
                        height:14px;
                        background:#22c55e;
                        border-radius:50%;
                        margin-right:8px;
                    "></span>

                    Puskesmas
                </div>

                <div>
                    <span style="
                        display:inline-block;
                        width:14px;
                        height:14px;
                        background:#2563eb;
                        border-radius:50%;
                        margin-right:8px;
                    "></span>

                    Klinik Utama
                </div>

                <div>
                    <span style="
                        display:inline-block;
                        width:14px;
                        height:14px;
                        background:#f59e0b;
                        border-radius:50%;
                        margin-right:8px;
                    "></span>

                    Klinik Pratama
                </div>

                <div style="margin-top:8px">

                    <span style="
                        display:inline-block;
                        width:18px;
                        height:12px;
                        background:#2563eb;
                        opacity:.5;
                        border:1px solid #fff;
                        margin-right:8px;
                    "></span>

                    Batas Kecamatan

                </div>

            </div>

        `;

        return div;

    };

    legend.addTo(map);

}