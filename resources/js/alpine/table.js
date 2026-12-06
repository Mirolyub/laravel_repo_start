export default ({ rows = [], key = 'id' } = {}) => ({
    selected: [],
    allSelected: false,
    toggleAll() {
        this.selected = this.allSelected ? rows.map(r => r[key]) : [];
    },
    toggle(id) {
        const i = this.selected.indexOf(id);
        if (i === -1) this.selected.push(id);
        else this.selected.splice(i, 1);
        this.allSelected = this.selected.length === rows.length;
    },
    isSelected(id) { return this.selected.includes(id); },
});