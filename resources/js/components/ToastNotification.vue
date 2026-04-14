<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    message: { type: String, default: '' },
    type: { type: String, default: 'success' },
    visible: { type: Boolean, default: false },
});

const emit = defineEmits(['close']);

const show = ref(false);

watch(() => props.visible, (val) => {
    show.value = val;
    if (val) {
        setTimeout(() => emit('close'), 3000);
    }
});
</script>

<template>
    <Transition name="toast">
        <div v-if="show" :class="['toast', type]" @click="emit('close')">
            <span class="icon">{{ type === 'success' ? '&#10003;' : '&#10007;' }}</span>
            <span>{{ message }}</span>
        </div>
    </Transition>
</template>

<style scoped>
.toast {
    position: fixed;
    top: 1.5rem;
    right: 1.5rem;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.85rem 1.4rem;
    border-radius: 8px;
    color: #fff;
    font-weight: 600;
    font-size: 0.95rem;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.18);
    cursor: pointer;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}
.icon {
    font-size: 1.1rem;
}
.success {
    background: #16a34a;
}
.danger {
    background: #dc2626;
}

.toast-enter-active {
    animation: slideIn 0.35s ease;
}
.toast-leave-active {
    animation: slideOut 0.3s ease;
}

@keyframes slideIn {
    from { transform: translateX(120%); opacity: 0; }
    to   { transform: translateX(0);    opacity: 1; }
}
@keyframes slideOut {
    from { transform: translateX(0);    opacity: 1; }
    to   { transform: translateX(120%); opacity: 0; }
}
</style>
