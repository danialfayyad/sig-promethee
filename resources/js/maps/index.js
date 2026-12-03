import { initMap } from "./map";
import { loadKecamatan, focusKecamatanByName } from "./kecamatan";
import { loadFaskes, setFaskesFilter } from "./faskes";
import { addControls } from "./controls";

export async function initSIG() {
  try {
    const { map, baseMaps } = initMap("map");
    window.map = map;

    const kecamatanLayer = await loadKecamatan(map);
    const faskesLayer = await loadFaskes(map);

    addControls(map, baseMaps, {
      Kecamatan: kecamatanLayer,
      "Fasilitas Kesehatan": faskesLayer
    });

    setTimeout(() => {
      map.invalidateSize();
      try { map.fitBounds(kecamatanLayer.getBounds()); } catch {}
    }, 300);

    document.getElementById("loadingMap")?.remove();

    // --- Filter jenis faskes (chips di atas peta) ---
    document.querySelectorAll("[data-filter-jenis]").forEach(btn => {
      btn.addEventListener("click", () => {
        const jenis = btn.getAttribute("data-filter-jenis");
        setFaskesFilter(jenis);
      });
    });
    // default all active
    setFaskesFilter("all");

    // --- Search kecamatan ---
    const input = document.getElementById("searchKecamatan");
    const form = input?.closest("form");
    const suggestBox = document.getElementById("searchSuggest");
    function doSearch() {
      const q = input?.value?.trim();
      if (!q) return;
      const ok = focusKecamatanByName(q);
      if (!ok) {
        // shake
        input.classList.add("ring-2","ring-coral/40");
        setTimeout(()=> input.classList.remove("ring-2","ring-coral/40"), 900);
      } else {
        document.getElementById("map-section")?.scrollIntoView({ behavior: "smooth" });
      }
      if (suggestBox) suggestBox.classList.add("hidden");
    }
    if (form) form.addEventListener("submit", (e) => { e.preventDefault(); doSearch(); });
    if (input) {
      input.addEventListener("keydown", (e) => { if (e.key === "Enter") { e.preventDefault(); doSearch(); }});
      // autocomplete suggest
      input.addEventListener("input", () => {
        if (!suggestBox) return;
        const q = input.value.trim().toLowerCase();
        if (!q) { suggestBox.classList.add("hidden"); return; }
        const idx = window.__kecamatanIndex || {};
        const names = Object.keys(idx).slice(0, 40);
        // dedupe by layer id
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
        // unique display names
        const uniq = [...new Set(matches)];
        if (!uniq.length) { suggestBox.classList.add("hidden"); return; }
        suggestBox.innerHTML = uniq.map(n => `<button type="button" class="w-full text-left px-3 py-2 text-sm hover:bg-slate-50" data-suggest="${n}">${n}</button>`).join("");
        suggestBox.classList.remove("hidden");
        suggestBox.querySelectorAll("[data-suggest]").forEach(b=>{
          b.addEventListener("click", ()=>{ input.value = b.getAttribute("data-suggest"); doSearch(); });
        });
      });
      document.addEventListener("click", (e)=>{
        if (!suggestBox || suggestBox.classList.contains("hidden")) return;
        if (!input.contains(e.target) && !suggestBox.contains(e.target)) suggestBox.classList.add("hidden");
      });
    }

  } catch (e) {
    console.error(e);
  }
}
