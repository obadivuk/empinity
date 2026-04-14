<script setup>
import { ref, onMounted } from 'vue';
import LoginForm from './components/LoginForm.vue';
import ProductFilters from './components/ProductFilters.vue';
import ProductList from './components/ProductList.vue';
import AddProductForm from './components/AddProductForm.vue';
import EditProductModal from './components/EditProductModal.vue';
import ToastNotification from './components/ToastNotification.vue';

const user = ref(null);
const token = ref(localStorage.getItem('token') || '');
const products = ref([]);
const categories = ref([]);
const filters = ref({ search: '', category_id: '' });
const editingProduct = ref(null);
const dark = ref(localStorage.getItem('dark') === 'true');

const toast = ref({ visible: false, message: '', type: 'success' });

function applyTheme() {
    document.documentElement.classList.toggle('dark', dark.value);
}

function toggleDark() {
    dark.value = !dark.value;
    localStorage.setItem('dark', dark.value);
    applyTheme();
}

function showToast(message, type = 'success') {
    toast.value = { visible: true, message, type };
}

function authHeaders() {
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': 'Bearer ' + token.value,
    };
}

async function fetchCategories() {
    const response = await fetch('/api/categories');
    const json = await response.json();
    categories.value = json.data;
}

async function fetchProducts() {
    const params = new URLSearchParams();
    if (filters.value.search) params.append('search', filters.value.search);
    if (filters.value.category_id) params.append('category_id', filters.value.category_id);

    const url = '/api/products' + (params.toString() ? '?' + params.toString() : '');
    const response = await fetch(url);
    const json = await response.json();
    products.value = json.data;
}

async function checkAuth() {
    if (!token.value) return;

    const response = await fetch('/api/user', {
        headers: authHeaders(),
    });

    if (response.ok) {
        user.value = await response.json();
    } else {
        token.value = '';
        localStorage.removeItem('token');
    }
}

function onLoggedIn({ user: u, token: t }) {
    user.value = u;
    token.value = t;
    localStorage.setItem('token', t);
}

async function onLogout() {
    await fetch('/api/logout', {
        method: 'POST',
        headers: authHeaders(),
    });
    user.value = null;
    token.value = '';
    localStorage.removeItem('token');
    editingProduct.value = null;
}

function onFilterChange(newFilters) {
    filters.value = newFilters;
    fetchProducts();
}

function onProductCreated() {
    fetchProducts();
    showToast('Product created successfully!', 'success');
}

function onEditProduct(product) {
    editingProduct.value = { ...product };
}

function onEditSaved() {
    editingProduct.value = null;
    fetchProducts();
    showToast('Product updated successfully!', 'success');
}

function onEditClosed() {
    editingProduct.value = null;
}

async function onDeleteProduct(product) {
    if (!confirm(`Delete "${product.name}"?`)) return;

    const response = await fetch(`/api/products/${product.id}`, {
        method: 'DELETE',
        headers: authHeaders(),
    });

    if (response.ok || response.status === 204) {
        fetchProducts();
        showToast(`"${product.name}" deleted.`, 'danger');
    }
}

onMounted(() => {
    applyTheme();
    checkAuth();
    fetchCategories();
    fetchProducts();
});
</script>

<template>
    <LoginForm v-if="!user" :dark="dark" @logged-in="onLoggedIn" @toggle-dark="toggleDark" />

    <div v-else class="app-shell">
        <header class="top-bar">
            <h1>Product Management</h1>
            <div class="user-info">
                <span class="email">{{ user.email }}</span>

                <button class="theme-toggle" @click="toggleDark" :title="dark ? 'Switch to light' : 'Switch to dark'">
                    <span v-if="dark" class="toggle-icon">&#9788;</span>
                    <span v-else class="toggle-icon">&#9790;</span>
                </button>

                <button class="btn-logout" @click="onLogout">Logout</button>
            </div>
        </header>

        <main class="content">
            <ProductFilters
                :categories="categories"
                @filter-change="onFilterChange"
            />

            <ProductList
                :products="products"
                @edit="onEditProduct"
                @delete="onDeleteProduct"
            />

            <AddProductForm
                :categories="categories"
                :token="token"
                @product-created="onProductCreated"
            />
        </main>

        <EditProductModal
            :product="editingProduct"
            :categories="categories"
            :token="token"
            @saved="onEditSaved"
            @close="onEditClosed"
        />

        <ToastNotification
            :visible="toast.visible"
            :message="toast.message"
            :type="toast.type"
            @close="toast.visible = false"
        />
    </div>
</template>

<style scoped>
.app-shell {
    min-height: 100vh;
    background: var(--bg-page);
    transition: background 0.3s;
}
.top-bar {
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
    color: #fff;
    padding: 1rem 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}
.top-bar h1 {
    margin: 0;
    font-size: 1.35rem;
    font-weight: 700;
}
.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.9rem;
}
.email {
    opacity: 0.9;
}
.theme-toggle {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 50%;
    cursor: pointer;
    transition: background 0.2s;
    padding: 0;
}
.theme-toggle:hover {
    background: rgba(255, 255, 255, 0.28);
}
.toggle-icon {
    font-size: 1.15rem;
    color: #fff;
    line-height: 1;
}
.btn-logout {
    padding: 0.4rem 1rem;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.85rem;
    transition: background 0.2s;
}
.btn-logout:hover {
    background: rgba(255, 255, 255, 0.25);
}
.content {
    max-width: 1000px;
    margin: 0 auto;
    padding: 2rem 1rem;
}
</style>
