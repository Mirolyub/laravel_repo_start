import Sortable from 'sortablejs';

export default ({ columns = [], moveUrl = null } = {}) => ({
    cols: columns,
    init() {
        this.$nextTick(() => {
            this.$el.querySelectorAll('[data-kanban-col]').forEach((col) => {
                new Sortable(col, {
                    group: 'kanban',
                    animation: 200,
                    ghostClass: 'opacity-40',
                    onEnd: (evt) => {
                        // Локальная перестановка (демо). На бэке — fetch(moveUrl)
                        this.$dispatch('kanban:move', {
                            from: evt.from.dataset.kanbanCol,
                            to:   evt.to.dataset.kanbanCol,
                            id:   evt.item.dataset.id,
                        });
                    },
                });
            });
        });
    },
});