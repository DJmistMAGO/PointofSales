import { createRouter, createWebHistory } from "vue-router";
import POSView from "../views/POSView.vue";
import InventoryView from "../views/InventoryView.vue";
import ReportsView from "../views/ReportsView.vue";

const routes = [
    { path: "/", name: "pos", component: POSView },
    { path: "/inventory", name: "inventory", component: InventoryView },
    { path: "/reports", name: "reports", component: ReportsView },
];

export default createRouter({
    history: createWebHistory(),
    routes,
});
