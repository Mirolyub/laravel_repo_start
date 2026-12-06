@props(['columns' => [], 'rows' => [], 'empty' => 'Нет записей', 'selectable' => false])

<div x-data="table({ rows: {{ Js::from($rows) }}, key: 'id' })" class="card overflow-hidden">
    <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-sm">
            <thead class="bg-bg text-muted text-xs uppercase tracking-wide">
                <tr>
                    @if($selectable)
                        <th class="w-10 px-3 py-3">
                            <input type="checkbox" class="form-checkbox" x-model="allSelected" @change="toggleAll()">
                        </th>
                    @endif
                    @foreach($columns as $col)
                        <th class="px-4 py-3 text-left font-medium">{{ $col['label'] ?? $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($rows as $row)
                    <tr class="hover:bg-bg/50">
                        @if($selectable)
                            <td class="px-3 py-3">
                                <input type="checkbox" class="form-checkbox"
                                       x-model="selected" :value="{{ $row['id'] ?? 'null' }}">
                            </td>
                        @endif
                        @foreach($columns as $key => $col)
                            <td class="px-4 py-3">{{ data_get($row, $key) }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + ($selectable ? 1 : 0) }}"
                            class="px-4 py-8 text-center text-muted">{{ $empty }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>