export default ({ events = [] } = {}) => ({
    month: new Date().getMonth(),
    year:  new Date().getFullYear(),
    events,
    days() {
        const first = new Date(this.year, this.month, 1);
        const last  = new Date(this.year, this.month + 1, 0);
        const startWeekday = (first.getDay() + 6) % 7; // Пн = 0
        const total = startWeekday + last.getDate();
        const cells = [];
        for (let i = 0; i < total; i++) {
            const day = i - startWeekday + 1;
            cells.push(day > 0 ? day : null);
        }
        return cells;
    },
    eventsFor(day) {
        if (!day) return [];
        return this.events.filter(e => {
            const d = new Date(e.date);
            return d.getFullYear() === this.year
                && d.getMonth() === this.month
                && d.getDate() === day;
        });
    },
    prev() { if (--this.month < 0) { this.month = 11; this.year--; } },
    next() { if (++this.month > 11) { this.month = 0; this.year++; } },
    label() {
        return new Intl.DateTimeFormat('ru-RU', { month: 'long', year: 'numeric' })
            .format(new Date(this.year, this.month));
    },
});