<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    product: { type: Object, default: null },
    categories: { type: Array, required: true },
    token: { type: String, required: true },
});

const emit = defineEmits(['saved', 'close']);

const form = ref(emptyForm());
const errors = ref({});

function emptyForm() {
    return { name: '', category_id: '', price: '', stock: '' };
}

watch(() => props.product, (p) => {
    if (p) {
        form.value = {
            name: p.name,
            category_id: p.category_id,
            price: p.price,
            stock: p.stock,
        };
    } else {
        form.value = emptyForm();
    }
    errors.value = {};
}, { immediate: true });

async function submit() {
    errors.value = {};

    const response = await fetch(`/api/products/${props.product.id}`, {
        method: 'PUT',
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

    if (response.ok) {
        emit('saved');
    }
}
</script>

<template>
    <Transition name="modal">
        <div v-if="product" class="overlay" @click.self="emit('close')">
            <div class="modal">
                <div class="modal-header">
                    <h2>Edit Product</h2>
                    <button class="btn-close" @click="emit('close')">&times;</button>
                </div>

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

                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" @click="emit('close')">Cancel</button>
                        <button type="submit" class="btn-save">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.overlay {
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: var(--overlay-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(2px);
}
.modal {
    background: var(--bg-card);
    border-radius: 12px;
    width: 100%;
    max-width: 500px;
    padding: 1.75rem;
    box-shadow: var(--shadow-modal);
    animation: scaleIn 0.25s ease;
    transition: background 0.3s;
}
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
}
.modal-header h2 {
    margin: 0;
    color: var(--text-heading);
    font-size: 1.2rem;
}
.btn-close {
    background: none;
    border: none;
    font-size: 1.6rem;
    color: var(--text-muted);
    cursor: pointer;
    line-height: 1;
    padding: 0;
    transition: color 0.2s;
}
.btn-close:hover {
    color: var(--text-primary);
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
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 0.5rem;
}
.btn-cancel {
    padding: 0.55rem 1.1rem;
    background: var(--btn-cancel-bg);
    color: var(--btn-cancel-text);
    border: 1px solid var(--btn-cancel-border);
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 600;
    transition: background 0.2s;
}
.btn-cancel:hover {
    background: var(--btn-cancel-hover);
}
.btn-save {
    padding: 0.55rem 1.3rem;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-save:hover {
    background: var(--accent-hover);
}

@keyframes scaleIn {
    from { transform: scale(0.92); opacity: 0; }
    to   { transform: scale(1);    opacity: 1; }
}

.modal-enter-active {
    animation: fadeIn 0.2s ease;
}
.modal-leave-active {
    animation: fadeOut 0.2s ease;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}
@keyframes fadeOut {
    from { opacity: 1; }
    to   { opacity: 0; }
}
</style>
