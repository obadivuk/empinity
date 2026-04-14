<script setup>
import { ref } from 'vue';

defineProps({
    categories: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['filter-change']);

const search = ref('');
const categoryId = ref('');

function emitChange() {
    emit('filter-change', {
        search: search.value,
        category_id: categoryId.value,
    });
}
</script>

<template>
    <div class="filters">
        <input
            v-model="search"
            type="text"
            placeholder="Search by name..."
            @input="emitChange"
            class="filter-input"
        />
        <select v-model="categoryId" @change="emitChange" class="filter-select">
            <option value="">All Categories</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                {{ cat.name }}
            </option>
        </select>
    </div>
</template>

<style scoped>
.filters {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
}
.filter-input,
.filter-select {
    padding: 0.55rem 0.75rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.95rem;
    background: var(--bg-card);
    color: var(--text-primary);
    transition: border-color 0.2s, background 0.3s;
}
.filter-input {
    flex: 1;
    min-width: 200px;
}
.filter-input:focus,
.filter-select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-ring);
}
</style>
