@props([
    'columns' => [],
    'rows'    => [],
    'empty'   => null,
])

<div class="overflow-x-auto rounded-[14px] border border-[color:var(--trms-line)] bg-white shadow-[var(--trms-shadow)]">
    <table class="trms-table">
        <thead>
            <tr>
                @foreach ($columns as $col)
                    <th scope="col" class="{{ ($col['align'] ?? 'start') === 'end' ? 'text-end' : 'text-start' }}">
                        {{ $col['label'] }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($columns as $col)
                        @php $value = data_get($row, $col['key']); @endphp
                        <td class="{{ ($col['align'] ?? 'start') === 'end' ? 'text-end trms-table__num' : 'text-start' }}">
                            @if (! empty($col['badge']))
                                <x-status-badge :status="$value" />
                            @else
                                {{ $value }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="text-center text-[color:var(--trms-muted)] py-8">
                        {{ $empty ?? __('trms.no_records') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>