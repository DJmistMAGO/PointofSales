<template>
    <div class="text-center">
        <section class="py-5">
            <div class="container">
                <h1 class="fw-bold text-success mb-3">
                    Centralized POS for Multi-Branch Stores
                </h1>
                <p class="lead text-muted mb-4">
                    Manage sales, stocks, and reports — all in one dashboard.
                </p>
                <button class="btn btn-success rounded-pill px-4 me-2">
                    Login
                </button>
                <button class="btn btn-outline-success rounded-pill px-4">
                    Learn More
                </button>
            </div>
        </section>

        <section class="container py-5">
            <div class="row g-4">
                <div class="col-md-3" v-for="f in features" :key="f.title">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <h5 class="fw-bold text-success">{{ f.title }}</h5>
                        <p class="text-muted small">{{ f.desc }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
const features = [
    {
        title: "Real-Time Inventory",
        desc: "Instant stock updates across branches.",
    },
    {
        title: "Offline Mode",
        desc: "Keep selling without internet (PWA support).",
    },
    { title: "Thermal Receipts", desc: "Supports PDF and paper printing." },
    { title: "Analytics", desc: "Track performance easily." },
];
</script>
