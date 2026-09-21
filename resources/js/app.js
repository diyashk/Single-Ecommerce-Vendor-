import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('toast', {
    toasts: [],
    add(message, type = 'success', duration = 3500) {
        const id = Date.now();
        this.toasts.push({ id, message, type, show: true });
        setTimeout(() => this.remove(id), duration);
    },
    remove(id) {
        const toast = this.toasts.find(t => t.id === id);
        if (toast) {
            toast.show = false;
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 300);
        }
    }
});

Alpine.store('cart', {
    count: 0,
    set(count) { this.count = count; }
});

Alpine.store('wishlist', {
    count: 0,
    set(count) { this.count = count; }
});

Alpine.start();
