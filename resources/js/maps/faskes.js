import L from "leaflet";
import "leaflet.markercluster";
import { fetchGeoJSON } from "./utils";
import { getMarkerColor } from "./style";

let faskesLayer;
let markerClusterGroup;
let allMarkers = [];
let activeFilter = "all";

export function getMarkerClusterGroup() {
  return markerClusterGroup;
}

export function getFaskesLayer() {
  return faskesLayer;
}

function escapeHtml(str) {
  return String(str ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

export async function loadFaskes(map) {
  const data = await fetchGeoJSON("/api/faskes-data");

  allMarkers = [];
  markerClusterGroup = L.markerClusterGroup({
    showCoverageOnHover: false,
    maxClusterRadius: 50,
    spiderfyOnMaxZoom: true,
  });

  data.features.forEach((feature) => {
    const coords = feature.geometry?.coordinates;
    if (!coords || coords.length < 2) return;
    const latlng = L.latLng(coords[1], coords[0]);
    const jenis = feature.properties?.jenis ?? "-";
    const nama = feature.properties?.nama ?? "-";
    const id = feature.properties?.id;

    const marker = L.circleMarker(latlng, {
      radius: 8,
      fillColor: getMarkerColor(jenis),
      color: "#ffffff",
      weight: 2,
      opacity: 1,
      fillOpacity: 0.92,
    });

    const safeNama = escapeHtml(nama);
    const safeJenis = escapeHtml(jenis);
    const kecSlotId = id ? `faskes-kec-${id}` : "";

    marker.bindPopup(`
      <div style="min-width:210px;font-family:Inter,sans-serif;color:#0F2C2C">
        <h3 style="font-size:14px;font-weight:700;color:#076358;margin:0">${safeNama}</h3>
        <hr style="margin:8px 0;border:none;border-top:1px solid #E1EEEB">
        <table style="font-size:12px;width:100%;border-collapse:collapse">
          <tr>
            <td style="font-weight:600;padding:2px 8px 2px 0;color:#3F5F5B">Jenis</td>
            <td style="text-align:right">${safeJenis}</td>
          </tr>
          ${id ? `<tr>
            <td style="font-weight:600;padding:2px 8px 2px 0;color:#3F5F5B">Kecamatan</td>
            <td id="${kecSlotId}" style="text-align:right">Memuat...</td>
          </tr>` : ""}
        </table>
      </div>
    `);
    marker.bindTooltip(nama, { direction: "top", offset: [0, -10] });

    marker.on("popupopen", async () => {
      if (!id) return;
      const target = document.getElementById(kecSlotId);
      if (!target || target.dataset.loaded === "1") return;
      try {
        const res = await fetch(`/api/faskes/${id}`);
        if (!res.ok) throw new Error("Gagal");
        const detail = await res.json();
        target.textContent = detail.kecamatan ?? "-";
        target.dataset.loaded = "1";
      } catch {
        target.textContent = "-";
      }
    });

    marker.on("click", () => {
      map.flyTo(latlng, Math.max(map.getZoom(), 13));
    });

    allMarkers.push({ marker, jenis, nama, latlng });
    markerClusterGroup.addLayer(marker);
  });

  faskesLayer = markerClusterGroup;
  map.addLayer(markerClusterGroup);

  window.__faskesMarkers = allMarkers;
  window.__markerCluster = markerClusterGroup;

  return markerClusterGroup;
}

export function setFaskesFilter(jenis) {
  activeFilter = jenis || "all";
  if (!markerClusterGroup) return;

  markerClusterGroup.clearLayers();
  allMarkers.forEach(({ marker, jenis: j }) => {
    if (activeFilter === "all" || j === activeFilter) {
      markerClusterGroup.addLayer(marker);
    }
  });

  document.querySelectorAll("[data-filter-jenis]").forEach((btn) => {
    const v = btn.getAttribute("data-filter-jenis");
    const active = v === activeFilter;
    btn.setAttribute("aria-pressed", active ? "true" : "false");
    btn.classList.toggle("bg-teal-dark", active);
    btn.classList.toggle("text-white", active);
    btn.classList.toggle("bg-paper", !active);
    btn.classList.toggle("text-ink-soft", !active);
  });

  const countEl = document.getElementById("faskesCount");
  if (countEl) {
    const visible =
      activeFilter === "all"
        ? allMarkers.length
        : allMarkers.filter((m) => m.jenis === activeFilter).length;
    countEl.textContent = `(${visible} faskes)`;
  }
}

export function getActiveFilter() {
  return activeFilter;
}
