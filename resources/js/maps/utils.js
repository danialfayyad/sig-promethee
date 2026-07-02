export async function fetchGeoJSON(url){

    const response = await fetch(url);

    if(!response.ok){

        throw new Error("Data gagal dimuat.");

    }

    return await response.json();

}