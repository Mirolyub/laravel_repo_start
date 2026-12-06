export default () => ({
    items: [],
    push(message, type = 'info', ttl = 5000) {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, type });
        if (ttl > 0) {
            setTimeout(() => this.remove(id), ttl);
        }
    },
    remove(id) {
        this.items = this.items.filter(i => i.id !== id);
    },
    init() {
        window.addEventListener('toast', (e) => {
            this.push(e.detail.message, e.detail.type, e.detail.ttl ?? 5000);
        });
    },
});