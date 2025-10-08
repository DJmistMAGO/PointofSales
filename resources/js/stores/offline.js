import { openDB } from "idb";

export async function saveOfflineSale(data) {
    const db = await openDB("pos-offline", 1, {
        upgrade(db) {
            db.createObjectStore("sales", {
                keyPath: "id",
                autoIncrement: true,
            });
        },
    });
    await db.add("sales", data);
}

export async function syncSales() {
    const db = await openDB("pos-offline", 1);
    const allSales = await db.getAll("sales");
    for (const sale of allSales) {
        await axios.post("/api/sales", sale);
        await db.delete("sales", sale.id);
    }
}
