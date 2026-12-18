@use('App\Enums\MaintenanceKind')

<x-app-layout title="保守記録">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-xl font-bold">保守記録</h1>
        <a href="{{ route('maintenance-records.create') }}"
            class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">記録内容を登録</a>
    </div>

    <form action="{{ route('maintenance-records.index') }}" method="GET" class="mb-4 flex flex-wrap gap-2">
        <select name="equipment_id" class="rounded border border-gray-300 px-3 py-2 text-sm">
            <option value="">すべての装置</option>
            @foreach ($equipmentOptions as $equipment)
                <option value="{{ $equipment->id }}" @selected(request('equipment_id') == $equipment->id)>
                    {{ $equipment->name }}
                </option>
            @endforeach
        </select>
        <select name="kind" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm">
            <option value="">すべての種類</option>
            @foreach ($kinds as $kind)
                <option value="{{ $kind->value }}" @selected(request('kind') === $kind->value)>{{ $kind->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded border border-gray-300 bg-white px-4 py-2 text-sm">絞り込む</button>
    </form>

    <div class="space-y-3">
        @forelse ($records as $record)
            @php
                $badgeClass = match ($record->kind) {
                    MaintenanceKind::Periodic => 'bg-blue-100 text-blue-800',
                    MaintenanceKind::Failure => 'bg-red-100 text-red-800',
                    MaintenanceKind::Repair => 'bg-yellow-100 text-yellow-800',
                };
            @endphp

            <div class="rounded bg-white p-4 shadow">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-gray-500">{{ $record->performed_on->format('Y/m/d') }}</span>
                        <span class="font-bold">{{ $record->equipment->name }}</span>
                        <span class="rounded px-2 py-1 text-xs {{ $badgeClass }}">{{ $record->kind->label() }}</span>
                    </div>
                    @can('update', $record)
                        <a href="{{ route('maintenance-records.edit', $record) }}" class="text-sm text-blue-600 hover:underline">編集</a>
                    @endcan
                </div>

                <p class="mt-2 whitespace-pre-line text-sm">{{ $record->description }}</p>

                <p class="mt-2 text-xs text-gray-500">
                    @if ($record->vendor)
                        業者：{{ $record->vendor }}・
                    @endif
                    記録：{{ $record->user->name }}
                </p>
            </div>
        @empty
            <p class="rounded bg-white p-6 text-center text-gray-500 shadow">保守記録はありません</p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $records->links() }}
    </div>
</x-app-layout>