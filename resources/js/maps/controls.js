import L from "leaflet";
export function addControls(map, baseMaps = {}, overlays = {}) {
  L.control.layers(baseMaps, overlays, {
    collapsed: true,
    position: "topright"
  }).addTo(map);

  L.control.scale({ imperial: false, position: "bottomleft" }).addTo(map);

  // Choropleth legend — reads window.__prometheeMeta
  const choroLegend = L.control({ position: "bottomright" });
  choroLegend.onAdd = function () {
    const div = L.DomUtil.create("div", "info legend");
    const meta = window.__prometheeMeta;
    const hasData = meta && meta.min != null && meta.max != null && meta.min !== meta.max;
    const minTxt = hasData ? Number(meta.min).toFixed(3) : "-";
    const maxTxt = hasData ? Number(meta.max).toFixed(3) : "-";
    div.innerHTML = `
      <div style="background:rgba(255,255,255,.96);padding:12px 14px;border-radius:14px;box-shadow:0 8px 24px rgba(15,44,44,.14);font-size:12px;line-height:1.5;min-width:210px;border:1px solid #E1EEEB">
        <strong style="font-family:Space Grotesk,sans-serif;color:#0F2C2C">Prioritas (Net Flow Φ)</strong>
        <div style="height:8px;border-radius:999px;margin:8px 0;background:linear-gradient(90deg,#0D8C7E,#2FAE66,#E8A23D,#E8604A)"></div>
        <div style="display:flex;justify-content:space-between;font-family:JetBrains Mono,monospace;font-size:11px;color:#6b7c7a">
          <span>${minTxt} (rendah)</span><span>${maxTxt} (tinggi)</span>
        </div>
        ${!hasData ? `<p style="margin:8px 0 0;color:#94a3b8;font-size:11px">Belum ada hasil PROMETHEE — jalankan Hitung Ulang di Admin.</p>` : `<p style="margin:8px 0 0;color:#6b7c7a;font-size:11px">Merah = prioritas tertinggi</p>`}
      </div>
    `;
    return div;
  };
  choroLegend.addTo(map);

  // Marker type legend
  const legend = L.control({ position: "bottomright" });
  // place second legend offset via CSS margin — stack with choroLegend by using same corner
  // Leaflet will stack them vertically.
  legend.onAdd = function () {
    const div = L.DomUtil.create("div", "info legend");
    div.innerHTML = `
      <div style="background:rgba(255,255,255,.96);padding:10px 12px;border-radius:14px;box-shadow:0 8px 24px rgba(15,44,44,.14);font-size:12px;line-height:22px;border:1px solid #E1EEEB">
        <strong style="font-family:Space Grotesk,sans-serif;color:#0F2C2C">Jenis Faskes</strong>
        <hr style="margin:6px 0;border:none;border-top:1px solid #E1EEEB">
        <div><span style="display:inline-block;width:12px;height:12px;background:#E8604A;border-radius:50%;margin-right:8px;vertical-align:middle"></span>Rumah Sakit</div>
        <div><span style="display:inline-block;width:12px;height:12px;background:#2FAE66;border-radius:50%;margin-right:8px;vertical-align:middle"></span>Puskesmas</div>
        <div><span style="display:inline-block;width:12px;height:12px;background:#4E8FD1;border-radius:50%;margin-right:8px;vertical-align:middle"></span>Klinik Utama</div>
        <div><span style="display:inline-block;width:12px;height:12px;background:#E8A23D;border-radius:50%;margin-right:8px;vertical-align:middle"></span>Klinik Pratama</div>
      </div>
    `;
    return div;
  };
  legend.addTo(map);
}
