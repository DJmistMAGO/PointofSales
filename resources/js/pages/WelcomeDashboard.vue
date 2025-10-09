<template>
    <div class="container py-5">
        <h2 class="fw-bold text-success mb-4">Dashboard Overview</h2>

        <div class="row g-3">
            <div v-for="(card, i) in cards" :key="i" class="col-md-3 col-6">
                <div class="card shadow-sm border-0 text-center p-3">
                    <h6 class="text-muted">{{ card.title }}</h6>
                    <h3 class="fw-bold text-success">
                        {{ card.value }}
                    </h3>
                </div>
            </div>
        </div>

        <p class="text-muted mt-3 small">Auto-refreshing every 10 seconds ⏱️</p>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";

// Reactive dashboard data
const cards = ref([
    { title: "Today’s Sales", value: "₱0" },
    { title: "Total Products", value: "0" },
    { title: "Branches", value: "0" },
    { title: "Reports", value: "0" },
]);

// Fetch function
const fetchDashboardData = async () => {
    try {
        const response = await fetch("/api/dashboard-stats");
        const data = await response.json();

        cards.value = [
            {
                title: "Today’s Sales",
                value: `₱${(data.today_sales ?? 0).toLocaleString()}`,
            },
            {
                title: "Total Products",
                value: (data.total_products ?? 0).toLocaleString(),
            },
            {
                title: "Branches",
                value: (data.branches ?? 0).toLocaleString(),
            },
            {
                title: "Reports",
                value: (data.reports ?? 0).toLocaleString(),
            },
        ];
    } catch (error) {
        console.error("Failed to load dashboard data:", error);
    }
};

// Auto-refresh every 10 seconds
let interval;
onMounted(() => {
    fetchDashboardData();
    interval = setInterval(fetchDashboardData, 10000);
});

onUnmounted(() => {
    clearInterval(interval);
});
</script>

<style scoped>
.card:hover {
    transform: translateY(-3px);
    transition: 0.2s ease;
}
</style>
