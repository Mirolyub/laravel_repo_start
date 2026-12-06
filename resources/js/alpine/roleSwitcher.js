export default ({ enabled = false, current = null, roles = {} } = {}) => ({
    enabled,
    open: false,
    current,
    roles,
    switchTo(role) {
        // Демо: перезагрузка страницы с новой ролью.
        // На бэке — middleware бэкендера сделает подмену сессии.
        const url = new URL(window.location.href);
        url.searchParams.set('demo_role', role);
        window.location.href = url.toString();
    },
});