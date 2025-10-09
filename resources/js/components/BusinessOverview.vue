<template>
    <div>
        <h2 class="mb-3">📈 Business Overview</h2>

        <div class="row g-3 mb-4">
            <div class="col-md-3" v-for="(card, i) in cards" :key="i">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <h6>{{ card.label }}</h6>
                        <h4 class="fw-bold text-success">{{ card.value }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5>Sales by Branch</h5>
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from "vue";
import Chart from "chart.js/auto";

const cards = [
    { label: "Total Sales (Month)", value: "₱230,000" },
    { label: "New Customers", value: "125" },
    { label: "Avg. Order Value", value: "₱185.00" },
    { label: "Active Branches", value: "4" },
];

onMounted(() => {
    const ctx = document.getElementById("salesChart");
    new Chart(ctx, {
        type: "bar",
        data: {
            labels: ["Branch 1", "Branch 2", "Branch 3", "Branch 4"],
            datasets: [
                {
                    label: "Sales (₱)",
                    data: [50000, 60000, 45000, 75000],
                    backgroundColor: "#80AF81",
                },
            ],
        },
    });
});
</script>
