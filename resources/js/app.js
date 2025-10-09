import "./bootstrap";
import { createApp } from "vue";
import { createRouter, createWebHistory } from "vue-router";
import App from "./App.vue";

import WelcomeDashboard from "./pages/WelcomeDashboard.vue";
import WelcomeLanding from "./pages/WelcomeLanding.vue";
import WelcomeHybrid from "./pages/WelcomeHybrid.vue";
import BusinessOverview from "./components/BusinessOverview.vue";
import HybridDashboard from "./components/HybridDashboard.vue";
import POSDashboard from "./components/POSDashboard.vue";

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: "/", redirect: "/welcome/dashboard" },
        { path: "/welcome/dashboard", component: WelcomeDashboard },
        { path: "/welcome/landing", component: WelcomeLanding },
        { path: "/welcome/hybrid", component: WelcomeHybrid },
        { path: "/business", component: BusinessOverview },
        { path: "/hybrid", component: HybridDashboard },
        { path: "/pos", component: POSDashboard },
    ],
});

createApp(App).use(router).mount("#app");
