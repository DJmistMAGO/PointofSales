import { createRouter, createWebHistory } from "vue-router";
import POSDashboard from "../components/POSDashboard.vue";
import BusinessOverview from "../components/BusinessOverview.vue";
import HybridDashboard from "../components/HybridDashboard.vue";

const routes = [
    { path: "/", redirect: "/dashboard" },
    { path: "/dashboard", name: "HybridDashboard", component: HybridDashboard },
    {
        path: "/overview",
        name: "BusinessOverview",
        component: BusinessOverview,
    },
    { path: "/pos", name: "POSDashboard", component: POSDashboard },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
