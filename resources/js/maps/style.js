export const palette = {
  low: "#0D8C7E",
  midLow: "#2FAE66",
  mid: "#E8A23D",
  high: "#E8604A",
  noData: "#CBD5E1",
};
export function netFlowColor(value, min, max) {
  if (value == null || min == null || max == null || min === max) return palette.noData;
  const t = (value - min) / (max - min);
  if (t < 0.33) return t < 0.165 ? palette.low : palette.midLow;
  if (t < 0.66) return palette.mid;
  return palette.high;
}
export function polygonStyleFn(feature, meta) {
  const phi = feature.properties?.net_flow;
  const c = phi != null && meta ? netFlowColor(Number(phi), meta.min, meta.max) : palette.noData;
  return {
    fillColor: c,
    color: "#ffffff",
    weight: 1.6,
    opacity: 1,
    fillOpacity: phi != null ? 0.62 : 0.22,
  };
}
export const highlightStyle = {
  weight: 3,
  color: "#0F2C2C",
  fillOpacity: 0.78,
};
export function getMarkerColor(jenis) {
  switch (jenis) {
    case "Rumah Sakit Umum": return "#E8604A";
    case "Puskesmas": return "#2FAE66";
    case "Puskesmas Pembantu": return "#0D8C7E";
    case "Klinik Utama": return "#4E8FD1";
    case "Klinik Pratama": return "#E8A23D";
    default: return "#94a3b8";
  }
}
export const polygonStyle = {
  fillColor: "#0D8C7E",
  color: "#ffffff",
  weight: 1.6,
  opacity: 1,
  fillOpacity: 0.45,
};

