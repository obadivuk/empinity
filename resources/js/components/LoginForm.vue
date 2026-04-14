<script setup>
import { ref } from 'vue';

defineProps({
    dark: { type: Boolean, default: false },
});

const emit = defineEmits(['logged-in', 'toggle-dark']);

const email = ref('');
const password = ref('');
const error = ref('');

async function login() {
    error.value = '';

    const response = await fetch('/api/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            email: email.value,
            password: password.value,
        }),
    });

    const json = await response.json();

    if (!response.ok) {
        error.value = json.message || 'Login failed.';
        return;
    }

    emit('logged-in', { user: json.user, token: json.token });
}
</script>

<template>
    <div class="login-wrapper">
        <button class="theme-btn" @click="emit('toggle-dark')" :title="dark ? 'Light mode' : 'Dark mode'">
            <span v-if="dark">&#9788;</span>
            <span v-else>&#9790;</span>
        </button>

        <div class="login-card">
            <h1>Product Management</h1>
            <p class="subtitle">Sign in to manage products</p>

            <form @submit.prevent="login">
                <div class="field">
                    <label>Email</label>
                    <input v-model="email" type="email" placeholder="admin@example.com" required />
                </div>
                <div class="field">
                    <label>Password</label>
                    <input v-model="password" type="password" placeholder="Password" required />
                </div>
                <p v-if="error" class="error">{{ error }}</p>
                <button type="submit" class="btn-login">Sign In</button>
            </form>
        </div>
    </div>
</template>

<style scoped>
.login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
    position: relative;
}
.theme-btn {
    position: absolute;
    top: 1.25rem;
    right: 1.25rem;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 50%;
    cursor: pointer;
    color: #fff;
    font-size: 1.2rem;
    transition: background 0.2s;
}
.theme-btn:hover {
    background: rgba(255, 255, 255, 0.28);
}
.login-card {
    background: var(--bg-card);
    padding: 2.5rem;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
    width: 100%;
    max-width: 400px;
    transition: background 0.3s;
}
.login-card h1 {
    margin: 0 0 0.25rem;
    color: var(--text-heading);
    font-size: 1.5rem;
}
.subtitle {
    color: var(--text-secondary);
    margin: 0 0 1.5rem;
    font-size: 0.9rem;
}
.field {
    margin-bottom: 1rem;
}
.field label {
    display: block;
    margin-bottom: 0.3rem;
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.875rem;
}
.field input {
    width: 100%;
    padding: 0.6rem 0.75rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.95rem;
    box-sizing: border-box;
    background: var(--bg-input);
    color: var(--text-primary);
    transition: border-color 0.2s, background 0.3s;
}
.field input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-ring);
}
.error {
    color: #dc2626;
    font-size: 0.85rem;
    margin: 0 0 0.75rem;
}
.btn-login {
    width: 100%;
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
.btn-login:hover {
    background: var(--accent-hover);
}
</style>
