<template>
    <div>
        <h2 class="mb-3">🛒 POS Dashboard</h2>

        <div class="row g-3 mb-4">
            <div class="col-md-4" v-for="(stat, i) in stats" :key="i">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <h5 class="text-success">{{ stat.label }}</h5>
                        <h3 class="fw-bold">{{ stat.value }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <h5>Recent Sales</h5>
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(sale, index) in recentSales" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>{{ sale.item }}</td>
                        <td>{{ sale.qty }}</td>
                        <td>
                            ₱{{
                                parseFloat(sale.total).toLocaleString(
                                    undefined,
                                    { minimumFractionDigits: 2 }
                                )
                            }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Daily, Weekly, Stock Charts -->
        <div class="row mb-4">
            <div class="col-md-4">
                <h5>Daily Sales (Hourly)</h5>
                <canvas id="dailySalesChart"></canvas>
            </div>
            <div class="col-md-4">
                <h5>Weekly Sales</h5>
                <canvas id="weeklySalesChart"></canvas>
            </div>
            <div class="col-md-4">
                <h5>Stock per Branch</h5>
                <canvas id="stockChart"></canvas>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import Chart from "chart.js/auto";

const stats = ref([
    { label: "Total Sales Today", value: "₱0" },
    { label: "Items Sold", value: "0" },
    { label: "Branches Active", value: "0" },
]);

const recentSales = ref([]);
let weeklyChart = null;
let dailyChart = null;
let stockChart = null;

const fetchPOSStats = async () => {
    try {
        const res = await fetch("/api/pos-stats");
        const data = await res.json();
        stats.value = [
            {
                label: "Total Sales Today",
                value: `₱${parseFloat(data.today_sales ?? 0).toLocaleString()}`,
            },
            {
                label: "Items Sold",
                value: (data.items_sold ?? 0).toLocaleString(),
            },
            {
                label: "Branches Active",
                value: (data.branches_active ?? 0).toLocaleString(),
            },
        ];
    } catch (err) {
        console.error("Failed to load POS stats:", err);
    }
};

const fetchRecentSales = async () => {
    try {
        const res = await fetch("/api/recent-sales");
        recentSales.value = await res.json();
    } catch (err) {
        console.error("Failed to load recent sales:", err);
    }
};

const fetchWeeklySales = async () => {
    try {
        const res = await fetch("/api/weekly-sales");
        const data = await res.json();
        const labels = data.map((d) => d.date);
        const totals = data.map((d) => d.total);

        if (weeklyChart) weeklyChart.destroy();

        const ctx = document
            .getElementById("weeklySalesChart")
            .getContext("2d");
        weeklyChart = new Chart(ctx, {
            type: "bar",
            data: {
                labels,
                datasets: [
                    {
                        label: "Sales (₱)",
                        data: totals,
                        backgroundColor: "#1A5319",
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => `₱${value.toLocaleString()}`,
                        },
                    },
                },
            },
        });
    } catch (err) {
        console.error("Failed to load weekly sales:", err);
    }
};

const fetchDailySales = async () => {
    try {
        const res = await fetch("/api/daily-sales");
        const data = await res.json();
        const labels = data.map((d) => d.hour);
        const totals = data.map((d) => d.total);

        if (dailyChart) dailyChart.destroy();

        const ctx = document.getElementById("dailySalesChart").getContext("2d");
        dailyChart = new Chart(ctx, {
            type: "line",
            data: {
                labels,
                datasets: [
                    {
                        label: "Sales (₱)",
                        data: totals,
                        backgroundColor: "rgba(80,141,78,0.2)",
                        borderColor: "#508D4E",
                        tension: 0.3,
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => `₱${value.toLocaleString()}`,
                        },
                    },
                },
            },
        });
    } catch (err) {
        console.error("Failed to load daily sales:", err);
    }
};

const fetchStockChart = async () => {
    try {
        const res = await fetch("/api/stock-per-branch");
        const data = await res.json();

        // Collect all unique products
        const products = Array.from(
            new Set(
                data.flatMap((branch) => branch.products.map((p) => p.name))
            )
        );

        const labels = data.map((branch) => branch.branch);

        // Prepare datasets for each product
        const datasets = products.map((product, idx) => ({
            label: product,
            data: data.map(
                (branch) =>
                    branch.products.find((p) => p.name === product)?.stock || 0
            ),
            backgroundColor: `hsl(${(idx * 60) % 360}, 60%, 60%)`,
        }));

        if (stockChart) stockChart.destroy();

        const ctx = document.getElementById("stockChart").getContext("2d");
        stockChart = new Chart(ctx, {
            type: "bar",
            data: {
                labels,
                datasets,
            },
            options: {
                responsive: true,
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true } },
            },
        });
    } catch (err) {
        console.error("Failed to load stock chart:", err);
    }
};

let interval;
onMounted(() => {
    fetchPOSStats();
    fetchRecentSales();
    fetchWeeklySales();
    fetchDailySales();
    fetchStockChart();

    interval = setInterval(() => {
        fetchPOSStats();
        fetchRecentSales();
        fetchWeeklySales();
        fetchDailySales();
        fetchStockChart();
    }, 10000);
});

onUnmounted(() => {
    clearInterval(interval);
});
</script>
