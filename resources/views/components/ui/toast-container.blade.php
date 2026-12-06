<div x-data="toast" x-init="init()" class="fixed top-4 right-4 z-[100] space-y-2 w-80">
    <template x-for="t in items" :key="t.id">
        <div class="card p-3 shadow-pop flex items-start gap-2"
             :class="{
                'border-l-4 border-l-success': t.type === 'success',
                'border-l-4 border-l-danger':  t.type === 'danger',
                'border-l-4 border-l-warning': t.type === 'warning',
                'border-l-4 border-l-accent':  t.type === 'info'
             }">
            <p class="flex-1 text-sm" x-text="t.message"></p>
            <button @click="remove(t.id)" class="text-muted hover:text-ink" aria-label="Закрыть">
                <x-icons.x class="w-4 h-4" />
            </button>
        </div>
    </template>
</div>