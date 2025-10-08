<template>
    <div class="p-4">
        <h2 class="text-xl font-bold mb-3">Point of Sale</h2>
        <input
            type="text"
            v-model="barcode"
            placeholder="Scan or enter barcode"
            @keyup.enter="addItem"
            class="border p-2 w-full rounded mb-2"
        />

        <ul>
            <li v-for="item in cart" :key="item.id">
                {{ item.name }} - ₱{{ item.price }} x {{ item.qty }}
            </li>
        </ul>

        <p class="mt-3 font-semibold">Total: ₱{{ total }}</p>
        <button
            @click="checkout"
            class="bg-green-600 text-white px-4 py-2 rounded mt-2"
        >
            Checkout
        </button>
    </div>
</template>

<script setup>
import { ref, computed } from "vue";
const barcode = ref("");
const cart = ref([]);

const addItem = () => {
    if (!barcode.value) return;
    // TODO: Replace with API lookup for product by barcode
    cart.value.push({ id: Date.now(), name: "Sample Item", price: 50, qty: 1 });
    barcode.value = "";
};

const total = computed(() =>
    cart.value.reduce((t, i) => t + i.price * i.qty, 0)
);

const checkout = () => {
    alert("Sale completed!");
    cart.value = [];
};
</script>
