export default ({ limit = 2000, template = '', tokens = {} } = {}) => ({
    text: template,
    limit,
    tokens,
    get length() { return this.text.length; },
    get overLimit() { return this.text.length > this.limit; },
    get remaining() { return this.limit - this.text.length; },
    insertToken(key) {
        const v = this.tokens[key] ?? `{{${key}}}`;
        this.text = this.text.replace(new RegExp(`\\{\\{${key}\\}\\}`, 'g'), v);
    },
    save() {
        if (this.overLimit) {
            this.$dispatch('toast', {
                message: 'Превышен лимит площадки',
                type: 'danger',
                ttl: 0,
            });
            return;
        }
        this.$dispatch('toast', { message: 'Сохранено (демо)', type: 'success' });
    },
});