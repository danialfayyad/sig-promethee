import L from "leaflet";
import "leaflet.markercluster";
import { fetchGeoJSON } from "./utils";
import { getMarkerColor } from "./style";

let faskesLayer;
let markerClusterGroup;
let allMarkers = []; // { marker, jenis, nama }
let activeFilter = "all";

export function getMarkerClusterGroup() { return markerClusterGroup; }
export function getFaskesLayer() { return faskesLayer; }

export async function loadFaskes(map) {
  const data = await fetchGeoJSON("/api/faskes-data");

  markerClusterGroup = L.markerClusterGroup({
    showCoverageOnHover: false,
    maxClusterRadius: 50,
    spiderfyOnMaxZoom: true,
  });

  // Build markers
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

    marker.bindPopup(`
      <div style="min-width:220px;font-family:Inter,sans-serif">
        <h3 style="font-size:14px;font-weight:700;color:#0D8C7E">${nama}</h3>
        <hr style="margin:8px 0;border:none;border-top:1px solid #E1EEEB">
        <table style="font-size:13px;width:100%">
          <tr><td style="font-weight:600;padding-right:8px;color:#6b7c7a">Jenis</td><td>${jenis}</td></tr>
        </table>
        ${id ? `<a href="#" onclick="event.preventDefault(); fetch('/api/faskes/${id}').then(r=>r.json()).then(d=>{ const el=document.getElementById('fNama'); if(el) el.textContent=d.nama; });" style="display:block;margin-top:8px;font-size:12px;color:#0D8C7E">Lihat detail</a>` : ""}
      </div>
    `);
    marker.bindTooltip(nama, { direction: "top", offset: [0, -10] });

    marker.on("click", () => {
      map.flyTo(latlng, 14);
    });

    allMarkers.push({ marker, jenis, nama, latlng });
    markerClusterGroup.addLayer(marker);
  });

  // Keep a GeoJSON layer reference for legacy callers (controls overlay expects a layer)
  faskesLayer = markerClusterGroup;
  map.addLayer(markerClusterGroup);

  // Also expose raw count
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
  // Update UI buttons if present
  document.querySelectorAll("[data-filter-jenis]").forEach((btn) => {
    const v = btn.getAttribute("data-filter-jenis");
    const active = v === activeFilter;
    btn.classList.toggle("bg-[var(--teal)]", active);
    btn.classList.toggle("text-white", active);
    btn.classList.toggle("bg-white", !active);
    btn.classList.toggle("text-slate-600", !active);
  });
  const countEl = document.getElementById("faskesCount");
  if (countEl) {
    const visible = activeFilter === "all" ? allMarkers.length : allMarkers.filter(m => m.jenis === activeFilter).length;
    countEl.textContent = `${visible} faskes`;
  }
}

export function getActiveFilter() { return activeFilter; }
