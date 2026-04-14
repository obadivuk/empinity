<script setup>
import { ref } from 'vue';

const props = defineProps({
    categories: { type: Array, required: true },
    token: { type: String, required: true },
});

const emit = defineEmits(['product-created']);

const form = ref(emptyForm());
const errors = ref({});

function emptyForm() {
    return { name: '', category_id: '', price: '', stock: '' };
}

async function submit() {
    errors.value = {};

    const response = await fetch('/api/products', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + props.token,
        },
        body: JSON.stringify(form.value),
    });

    if (response.status === 422) {
        const json = await response.json();
        errors.value = json.errors || {};
        return;
    }

    if (response.ok || response.status === 201) {
        form.value = emptyForm();
        emit('product-created');
    }
}
</script>

<template>
    <div class="form-card">
        <h2>Add Product</h2>
        <form @submit.prevent="submit">
            <div class="field">
                <label>Name</label>
                <input v-model="form.name" type="text" />
                <small v-if="errors.name" class="error">{{ errors.name[0] }}</small>
            </div>

            <div class="field">
                <label>Category</label>
                <select v-model="form.category_id">
                    <option value="" disabled>Select a category</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                        {{ cat.name }}
                    </option>
                </select>
                <small v-if="errors.category_id" class="error">{{ errors.category_id[0] }}</small>
            </div>

            <div class="row">
                <div class="field">
                    <label>Price</label>
                    <input v-model="form.price" type="number" step="0.01" min="0" />
                    <small v-if="errors.price" class="error">{{ errors.price[0] }}</small>
                </div>
                <div class="field">
                    <label>Stock</label>
                    <input v-model="form.stock" type="number" min="0" />
                    <small v-if="errors.stock" class="error">{{ errors.stock[0] }}</small>
                </div>
            </div>

            <button type="submit" class="btn-submit">Add Product</button>
        </form>
    </div>
</template>

<style scoped>
.form-card {
    background: var(--bg-card);
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: var(--shadow-card);
    transition: background 0.3s;
}
.form-card h2 {
    margin: 0 0 1rem;
    color: var(--text-heading);
    font-size: 1.15rem;
}
form {
    display: grid;
    gap: 1rem;
}
.row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
.field label {
    display: block;
    margin-bottom: 0.3rem;
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.875rem;
}
.field input,
.field select {
    width: 100%;
    padding: 0.55rem 0.75rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.95rem;
    box-sizing: border-box;
    background: var(--bg-input);
    color: var(--text-primary);
    transition: border-color 0.2s, background 0.3s;
}
.field input:focus,
.field select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-ring);
}
.error {
    color: #dc2626;
    font-size: 0.8rem;
    display: block;
    margin-top: 0.2rem;
}
.btn-submit {
    padding: 0.7rem;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-submit:hover {
    background: var(--accent-hover);
}
</style>
