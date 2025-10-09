<template>
    <div class="container text-center py-5">
        <h1 class="fw-bold text-success mb-3">EmergenPOS</h1>
        <p class="text-muted mb-4">
            Efficient sales. Real-time insights. Anywhere.
        </p>
        <div class="mb-5">
            <router-link
                to="/pos"
                class="btn btn-success rounded-pill px-4 me-2"
            >
                Login to POS
            </router-link>
            <router-link
                to="/reports"
                class="btn btn-outline-success rounded-pill px-4"
            >
                View Reports
            </router-link>
        </div>
        <div class="row g-3 justify-content-center">
            <div v-for="f in features" :key="f.title" class="col-md-3 col-6">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <h5 class="fw-bold text-success">{{ f.title }}</h5>
                    <p class="text-muted small">{{ f.desc }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
const features = [
    { title: "Centralized System", desc: "All branches in one dashboard." },
    { title: "Smart Reports", desc: "Sales and inventory analytics." },
    { title: "Thermal Printing", desc: "Quick POS receipts." },
    { title: "Offline PWA", desc: "Works even without internet." },
];
</script>
