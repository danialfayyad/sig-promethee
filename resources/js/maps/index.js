import { initMap } from "./map";
import { loadKecamatan, focusKecamatanByName } from "./kecamatan";
import { loadFaskes, setFaskesFilter } from "./faskes";
import { addControls } from "./controls";

let activeMap = null;

function bindMapUiEvents() {
  document.querySelectorAll("[data-filter-jenis]").forEach((btn) => {
    if (btn.dataset.bound === "1") return;
    btn.dataset.bound = "1";
    btn.addEventListener("click", () => {
      const jenis = btn.getAttribute("data-filter-jenis");
      setFaskesFilter(jenis);
    });
  });

  const input = document.getElementById("searchKecamatan");
  const form = input?.closest("form");
  const suggestBox = document.getElementById("searchSuggest");

  if (!input || input.dataset.bound === "1") return;
  input.dataset.bound = "1";

  function doSearch() {
    const q = input.value.trim();
    if (!q) return;
    const ok = focusKecamatanByName(q);
    if (!ok) {
      input.classList.add("ring-2", "ring-[#C43B27]/40");
      setTimeout(() => input.classList.remove("ring-2", "ring-[#C43B27]/40"), 900);
    } else {
      document.getElementById("map-section")?.scrollIntoView({ behavior: "smooth" });
    }
    if (suggestBox) suggestBox.classList.add("hidden");
  }

  if (form) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      doSearch();
    });
  }

  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter") {
      e.preventDefault();
      doSearch();
    }
  });

  input.addEventListener("input", () => {
    if (!suggestBox) return;
    const q = input.value.trim().toLowerCase();
    if (!q) {
      suggestBox.classList.add("hidden");
      return;
    }

    const idx = window.__kecamatanIndex || {};
    const seen = new Set();
    const matches = [];
    for (const k of Object.keys(idx)) {
      const lyr = idx[k]?.layer;
      const fid = lyr?._leaflet_id;
      if (fid && seen.has(fid)) continue;
      if (k.includes(q) || q.includes(k)) {
        const nama = idx[k].feature?.properties?.nama ?? k;
        matches.push(nama);
        if (fid) seen.add(fid);
      }
      if (matches.length >= 6) break;
    }

    const uniq = [...new Set(matches)];
    if (!uniq.length) {
      suggestBox.classList.add("hidden");
      return;
    }

    suggestBox.innerHTML = "";
    uniq.forEach((nama) => {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "w-full text-left px-3.5 py-2.5 text-sm text-ink hover:bg-mint transition-colors";
      btn.textContent = nama;
      btn.addEventListener("click", () => {
        input.value = nama;
        doSearch();
      });
      suggestBox.appendChild(btn);
    });
    suggestBox.classList.remove("hidden");
  });

  document.addEventListener("click", (e) => {
    if (!suggestBox || suggestBox.classList.contains("hidden")) return;
    if (!input.contains(e.target) && !suggestBox.contains(e.target)) {
      suggestBox.classList.add("hidden");
    }
  });
}

function setOverlayVisible(el, visible) {
  if (!el) return;
  el.classList.toggle("hidden", !visible);
  el.classList.toggle("flex", visible);
}

export async function initSIG() {
  const loadingEl = document.getElementById("loadingMap");
  const errorEl = document.getElementById("mapErrorState");
  const retryBtn = document.getElementById("retryMapLoad");

  if (retryBtn && retryBtn.dataset.bound !== "1") {
    retryBtn.dataset.bound = "1";
    retryBtn.addEventListener("click", () => {
      if (activeMap) {
        activeMap.remove();
        activeMap = null;
      }
      setOverlayVisible(errorEl, false);
      setOverlayVisible(loadingEl, true);
      initSIG();
    });
  }

  try {
    setOverlayVisible(errorEl, false);
    setOverlayVisible(loadingEl, true);

    const { map, baseMaps } = initMap("map");
    activeMap = map;
    window.map = map;

    const kecamatanLayer = await loadKecamatan(map);
    const faskesLayer = await loadFaskes(map);

    addControls(map, baseMaps, {
      Kecamatan: kecamatanLayer,
      "Fasilitas Kesehatan": faskesLayer,
    });

    setTimeout(() => {
      map.invalidateSize();
      try {
        map.fitBounds(kecamatanLayer.getBounds());
      } catch {}
    }, 250);

    setOverlayVisible(loadingEl, false);

    bindMapUiEvents();
    setFaskesFilter("all");
  } catch (e) {
    console.error(e);
    setOverlayVisible(loadingEl, false);
    setOverlayVisible(errorEl, true);
  }
}
