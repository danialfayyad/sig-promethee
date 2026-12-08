import L from "leaflet";
import { fetchGeoJSON } from "./utils";
import { polygonStyleFn, highlightStyle } from "./style";

let geojsonLayer;
let kecamatanIndex = {};
let metaRange = null;

export function getKecamatanIndex() {
  return kecamatanIndex;
}

export function getGeojsonLayer() {
  return geojsonLayer;
}

export function getMetaRange() {
  return metaRange;
}

function buildMeta(data) {
  const vals = data.features
    .map((f) => f.properties?.net_flow)
    .filter((v) => v != null)
    .map(Number);
  if (!vals.length) return null;
  return { min: Math.min(...vals), max: Math.max(...vals) };
}

function getStatusLabel(phi) {
  if (phi == null) return "Belum dinilai";
  return Number(phi) > 0 ? "Perlu Peningkatan" : "Cukup Terlayani";
}

function escapeHtml(str) {
  return String(str ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

export async function loadKecamatan(map) {
  const data = await fetchGeoJSON("/api/geojson-probolinggo");
  metaRange = buildMeta(data);
  kecamatanIndex = {};

  window.__prometheeMeta = metaRange;

  geojsonLayer = L.geoJSON(data, {
    style: (feature) => polygonStyleFn(feature, metaRange),
    onEachFeature(feature, layer) {
      const nama = feature.properties?.nama ?? feature.properties?.WADMKC ?? "-";
      const phi = feature.properties?.net_flow;
      const rank = feature.properties?.peringkat;
      const statusTxt = getStatusLabel(phi);
      const rankTxt = rank ? `Ke-${rank}` : "-";
      const safeNama = escapeHtml(nama);

      layer.bindPopup(`
        <div style="min-width:210px;font-family:Inter,sans-serif;color:#0F2C2C">
          <h3 style="font-weight:700;font-size:15px;color:#0F2C2C;margin:0">${safeNama}</h3>
          <p style="font-size:11px;color:#3F5F5B;margin:2px 0 0">Kecamatan</p>
          <hr style="margin:10px 0;border:none;border-top:1px solid #E1EEEB">
          <div style="display:flex;justify-content:space-between;font-size:13px;gap:12px">
            <span style="color:#3F5F5B">Status</span>
            <strong style="color:${phi != null && Number(phi) > 0 ? "#C43B27" : "#076358"}">${statusTxt}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:13px;margin-top:4px;gap:12px">
            <span style="color:#3F5F5B">Urutan Prioritas</span>
            <strong style="font-family:JetBrains Mono,monospace">${rankTxt}</strong>
          </div>
          <a href="/kecamatan/${feature.properties.id}" style="display:block;margin-top:10px;text-align:center;padding:8px 12px;border-radius:8px;background:#076358;color:#fff;font-size:13px;font-weight:600;text-decoration:none">Lihat Informasi Lengkap</a>
        </div>
      `);

      layer.on({
        mouseover(e) {
          e.target.setStyle(highlightStyle);
        },
        mouseout(e) {
          geojsonLayer.resetStyle(e.target);
        },
        click: async function () {
          map.fitBounds(layer.getBounds(), { padding: [30, 30] });
          const kecId = feature.properties.id;
          try {
            const res = await fetch(`/api/kecamatan/${kecId}`);
            const d = await res.json();
            const nameEl = document.getElementById("infoNama");
            if (nameEl) nameEl.textContent = d.nama ?? nama;
            const statusEl = document.getElementById("infoNetFlow");
            if (statusEl) {
              const latestStatus = getStatusLabel(d.net_flow ?? phi);
              statusEl.textContent = latestStatus;
            }
            const rankEl = document.getElementById("infoRank");
            if (rankEl) rankEl.textContent = d.peringkat ? `Ke-${d.peringkat}` : rankTxt;
          } catch {}

          const btn = document.getElementById("btnDetailKecamatan");
          if (btn) {
            btn.href = `/kecamatan/${kecId}`;
            btn.classList.remove("hidden");
            btn.classList.add("inline-flex");
          }
          document.getElementById("hintBelumPilih")?.classList.add("hidden");

          geojsonLayer.eachLayer((l) => geojsonLayer.resetStyle(l));
          layer.setStyle(highlightStyle);
          window.__selectedKecId = kecId;
        },
      });

      const key = String(nama).toLowerCase();
      kecamatanIndex[key] = { feature, layer };
      const short = key.replace(/^kecamatan\s+/, "");
      if (short !== key) kecamatanIndex[short] = { feature, layer };
    },
  });

  geojsonLayer.addTo(map);
  window.__kecamatanLayer = geojsonLayer;
  window.__kecamatanIndex = kecamatanIndex;
  return geojsonLayer;
}

export function focusKecamatanByName(name) {
  if (!name) return false;
  const key = String(name).toLowerCase().trim();
  let hit = kecamatanIndex[key] || kecamatanIndex[key.replace(/^kecamatan\s+/, "")];
  if (!hit) {
    const entry = Object.entries(kecamatanIndex).find(([k]) => k.includes(key) || key.includes(k));
    if (entry) hit = entry[1];
  }
  if (!hit) return false;
  hit.layer.fire("click");
  return true;
}
