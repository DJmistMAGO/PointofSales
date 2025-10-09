<template>
    <div>
        <h2 class="mb-3">⚡ Hybrid Dashboard</h2>

        <div class="row g-3 mb-3">
            <div class="col-md-4" v-for="(summary, i) in summaries" :key="i">
                <div class="card text-center shadow-sm border-0">
                    <div class="card-body">
                        <h6>{{ summary.label }}</h6>
                        <h4 class="text-success fw-bold">
                            {{ summary.value }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <router-link
                to="/pos"
                class="btn btn-success rounded-pill px-4 py-2"
                >Go to POS</router-link
            >
        </div>
    </div>
</template>

<script setup>
const summaries = [
    { label: "Today's Sales", value: "₱9,450" },
    { label: "Items Sold", value: "58" },
    { label: "Low Stock Items", value: "3" },
];
</script>
