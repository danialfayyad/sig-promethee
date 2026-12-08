import L from "leaflet";

export function addControls(map, baseMaps = {}, overlays = {}) {
  L.control.layers(baseMaps, overlays, {
    collapsed: true,
    position: "topright",
  }).addTo(map);

  L.control.scale({ imperial: false, position: "bottomleft" }).addTo(map);

  const legend = L.control({ position: "bottomright" });
  legend.onAdd = function () {
    const div = L.DomUtil.create("div", "info legend");
    const meta = window.__prometheeMeta;
    const hasData = meta && meta.min != null && meta.max != null && meta.min !== meta.max;

    div.innerHTML = `
      <div style="background:rgba(255,255,255,0.96);padding:10px 12px;border-radius:10px;box-shadow:0 6px 18px rgba(15,44,44,0.14);font-size:11px;line-height:1.45;max-width:195px;border:1px solid #E1EEEB;color:#0F2C2C">
        <strong style="font-family:Space Grotesk,sans-serif;font-size:12px;display:block">Prioritas Peningkatan</strong>
        <div style="height:6px;border-radius:999px;margin:6px 0;background:linear-gradient(90deg,#0D8C7E,#2FAE66,#E8A23D,#E8604A)"></div>
        <div style="display:flex;justify-content:space-between;font-size:10px;color:#3F5F5B">
          <span>Memadai</span><span>Prioritas Tinggi</span>
        </div>
        ${!hasData ? `<p style="margin:6px 0 0;color:#3F5F5B;font-size:10px">Data prioritas wilayah belum tersedia.</p>` : ""}
        <hr style="margin:8px 0;border:none;border-top:1px solid #E1EEEB">
        <strong style="font-family:Space Grotesk,sans-serif;font-size:12px;display:block;margin-bottom:4px">Jenis Fasilitas</strong>
        <div><span style="display:inline-block;width:10px;height:10px;background:#E8604A;border-radius:50%;margin-right:6px;vertical-align:middle"></span>Rumah Sakit</div>
        <div><span style="display:inline-block;width:10px;height:10px;background:#2FAE66;border-radius:50%;margin-right:6px;vertical-align:middle"></span>Puskesmas</div>
        <div><span style="display:inline-block;width:10px;height:10px;background:#4E8FD1;border-radius:50%;margin-right:6px;vertical-align:middle"></span>Klinik Utama</div>
        <div><span style="display:inline-block;width:10px;height:10px;background:#E8A23D;border-radius:50%;margin-right:6px;vertical-align:middle"></span>Klinik Pratama</div>
      </div>
    `;
    return div;
  };
  legend.addTo(map);
}
