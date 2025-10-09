<template>
    <div id="app">
        <nav
            class="navbar navbar-expand-lg navbar-light bg-success bg-opacity-75 px-3"
        >
            <a class="navbar-brand fw-bold text-white" href="#">EmergenPOS</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <router-link
                            class="nav-link text-white"
                            to="/welcome/dashboard"
                            >Dashboard</router-link
                        >
                    </li>
                    <li class="nav-item">
                        <router-link
                            class="nav-link text-white"
                            to="/welcome/landing"
                            >Landing</router-link
                        >
                    </li>
                    <li class="nav-item">
                        <router-link
                            class="nav-link text-white"
                            to="/welcome/hybrid"
                            >Hybrid</router-link
                        >
                    </li>
                </ul>
            </div>
        </nav>

        <main class="container py-4">
            <router-view />
        </main>
    </div>
</template>

<script setup></script>

<style scoped>
.navbar-brand {
    letter-spacing: 1px;
}
</style>
