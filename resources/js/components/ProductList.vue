<script setup>
defineProps({
    products: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['edit', 'delete']);
</script>

<template>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="products.length === 0">
                    <td colspan="5" class="empty">No products found.</td>
                </tr>
                <tr v-for="product in products" :key="product.id">
                    <td>{{ product.name }}</td>
                    <td>
                        <span class="badge">{{ product.category?.name }}</span>
                    </td>
                    <td>${{ Number(product.price).toFixed(2) }}</td>
                    <td>{{ product.stock }}</td>
                    <td class="actions">
                        <button class="btn-edit" @click="emit('edit', product)">Edit</button>
                        <button class="btn-delete" @click="emit('delete', product)">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<style scoped>
.table-wrap {
    background: var(--bg-card);
    border-radius: 10px;
    box-shadow: var(--shadow-card);
    overflow: hidden;
    margin-bottom: 2rem;
    transition: background 0.3s;
}
table {
    width: 100%;
    border-collapse: collapse;
}
thead tr {
    background: var(--bg-table-head);
    color: #fff;
}
th {
    padding: 0.75rem 1rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--border-row);
    font-size: 0.95rem;
    color: var(--text-primary);
    transition: color 0.3s;
}
tbody tr:hover {
    background: var(--bg-row-hover);
}
.empty {
    text-align: center;
    color: var(--text-muted);
    padding: 2rem 1rem;
}
.badge {
    display: inline-block;
    background: var(--bg-badge);
    color: var(--text-badge);
    padding: 0.2rem 0.6rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    transition: background 0.3s, color 0.3s;
}
.actions {
    display: flex;
    gap: 0.4rem;
}
.btn-edit,
.btn-delete {
    padding: 0.3rem 0.7rem;
    border: none;
    border-radius: 5px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-edit {
    background: var(--accent);
    color: #fff;
}
.btn-edit:hover {
    background: var(--accent-hover);
}
.btn-delete {
    background: var(--btn-delete-bg);
    color: var(--btn-delete-text);
}
.btn-delete:hover {
    background: var(--btn-delete-hover);
}
</style>
