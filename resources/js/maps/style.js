export const polygonStyle = {

    fillColor:"#2563eb",

    color:"#ffffff",

    weight:2,

    opacity:1,

    fillOpacity:0.45

};

export const highlightStyle={

    fillColor:"#1d4ed8",

    weight:3,

    fillOpacity:0.75

};

export function getMarkerColor(jenis){

    switch(jenis){

        case "Rumah Sakit Umum":
            return "#ef4444";

        case "Puskesmas":
            return "#22c55e";

        case "Klinik Utama":
            return "#2563eb";

        case "Klinik Pratama":
            return "#f59e0b";

        default:
            return "#6b7280";

    }

}