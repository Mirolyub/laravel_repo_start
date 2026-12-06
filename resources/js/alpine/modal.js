export default (opts = {}) => ({
    open: false,
    show() {
        this.open = true;
        this.$nextTick(() => {
            document.documentElement.style.overflow = 'hidden';
            this.$refs.panel?.focus();
        });
    },
    hide() {
        this.open = false;
        document.documentElement.style.overflow = '';
    },
    init() {
        if (opts.open) this.show();
        this.$watch('open', (v) => {
            this.$dispatch(v ? 'modal:open' : 'modal:close');
        });
    },
});