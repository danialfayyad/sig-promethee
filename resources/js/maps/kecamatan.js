import L from "leaflet";
import { fetchGeoJSON } from "./utils";
import { polygonStyleFn, highlightStyle } from "./style";

let geojsonLayer;
let kecamatanIndex = {}; // nama lower -> { feature, layer }
let metaRange = null;

export function getKecamatanIndex() { return kecamatanIndex; }
export function getGeojsonLayer() { return geojsonLayer; }
export function getMetaRange() { return metaRange; }

function buildMeta(data) {
  const vals = data.features
    .map(f => f.properties?.net_flow)
    .filter(v => v != null)
    .map(Number);
  if (!vals.length) return null;
  return { min: Math.min(...vals), max: Math.max(...vals) };
}

export async function loadKecamatan(map) {
  const data = await fetchGeoJSON("/api/geojson-probolinggo");
  metaRange = buildMeta(data);

  // Expose for legend
  window.__prometheeMeta = metaRange;

  geojsonLayer = L.geoJSON(data, {
    style: (feature) => polygonStyleFn(feature, metaRange),
    onEachFeature(feature, layer) {
      const nama = feature.properties?.nama ?? feature.properties?.WADMKC ?? "-";
      const phi = feature.properties?.net_flow;
      const rank = feature.properties?.peringkat;
      const phiTxt = phi != null ? Number(phi).toFixed(4) : "-";
      const rankTxt = rank ? `#${rank}` : "-";

      layer.bindPopup(`
        <div style="min-width:210px;font-family:Inter,sans-serif">
          <h3 style="font-weight:700;font-size:15px;color:#0F2C2C;margin:0">${nama}</h3>
          <p style="font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6b7c7a;margin:4px 0 0">Kecamatan</p>
          <hr style="margin:10px 0;border:none;border-top:1px solid #E1EEEB">
          <div style="display:flex;justify-content:space-between;font-size:13px">
            <span style="color:#6b7c7a">Net Flow (Phi)</span>
            <strong style="font-family:JetBrains Mono,monospace;color:#0D8C7E">${phiTxt}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:13px;margin-top:4px">
            <span style="color:#6b7c7a">Peringkat</span>
            <strong style="font-family:JetBrains Mono,monospace">${rankTxt}</strong>
          </div>
          <a href="/kecamatan/${feature.properties.id}" style="display:block;margin-top:10px;text-align:center;padding:8px 12px;border-radius:999px;background:#0D8C7E;color:#fff;font-size:13px;font-weight:600;text-decoration:none">Lihat Detail</a>
        </div>
      `);

      layer.on({
        mouseover(e) { e.target.setStyle(highlightStyle); },
        mouseout(e) { geojsonLayer.resetStyle(e.target); },
        click: async function () {
          map.fitBounds(layer.getBounds(), { padding: [30, 30] });
          const kecId = feature.properties.id;
          try {
            const res = await fetch(`/api/kecamatan/${kecId}`);
            const d = await res.json();
            const nameEl = document.getElementById("infoNama");
            if (nameEl) nameEl.textContent = d.nama ?? nama;
            const phiEl = document.getElementById("infoNetFlow");
            if (phiEl) phiEl.textContent = d.net_flow != null ? Number(d.net_flow).toFixed(4) : phiTxt;
            const rankEl = document.getElementById("infoRank");
            if (rankEl) rankEl.textContent = d.peringkat ? `#${d.peringkat}` : rankTxt;
          } catch {}
          const btn = document.getElementById("btnDetailKecamatan");
          if (btn) {
            btn.href = `/kecamatan/${kecId}`;
            btn.classList.remove("hidden");
            btn.classList.add("flex");
          }
          document.getElementById("hintBelumPilih")?.classList.add("hidden");
          // highlight persist
          geojsonLayer.eachLayer(l => geojsonLayer.resetStyle(l));
          layer.setStyle(highlightStyle);
          // remember for search
          window.__selectedKecId = kecId;
        }
      });

      // index for search
      const key = String(nama).toLowerCase();
      kecamatanIndex[key] = { feature, layer };
      // also index without "kecamatan" prefix
      const short = key.replace(/^kecamatan\s+/, "");
      if (short !== key) kecamatanIndex[short] = { feature, layer };
    }
  });

  geojsonLayer.addTo(map);
  window.__kecamatanLayer = geojsonLayer;
  window.__kecamatanIndex = kecamatanIndex;
  return geojsonLayer;
}

export function focusKecamatanByName(name) {
  if (!name) return false;
  const key = String(name).toLowerCase().trim();
  // exact, then short, then includes
  let hit = kecamatanIndex[key] || kecamatanIndex[key.replace(/^kecamatan\s+/, "")];
  if (!hit) {
    // fuzzy includes
    const entry = Object.entries(kecamatanIndex).find(([k]) => k.includes(key) || key.includes(k));
    if (entry) hit = entry[1];
  }
  if (!hit) return false;
  hit.layer.fire("click");
  return true;
}
