<x-app-layout title="装置管理">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-xl font-bold">装置管理</h1>
        <a href="{{ route('admin.equipment.create') }}"
            class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">装置の登録</a>
    </div>

    <form action="{{ route('admin.equipment.index') }}" method="GET" class="mb-4 flex gap-2">
        <select name="modality" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm">
            <option value="">すべてのモダリティ</option>
            @foreach ($modalities as $modality)
                <option value="{{ $modality->value }}" @selected(request('modality') === $modality->value)>
                    {{ $modality->label() }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="rounded border border-gray-300 bg-white px-4 py-2 text-sm">絞り込む</button>
    </form>

    <div class="overflow-x-auto rounded bg-white shadow">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-2">装置名</th>
                    <th class="px-4 py-2">モダリティ</th>
                    <th class="px-4 py-2">設置場所</th>
                    <th class="px-4 py-2">状態</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($equipmentList as $equipment)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $equipment->name }} </td>
                        <td class="px-4 py-2">{{ $equipment->modality->label() }} </td>
                        <td class="px-4 py-2">{{ $equipment->location }} </td>
                        <td class="px-4 py-2">
                            @if ($equipment->is_active)
                                <span class="rounded bg-green-100 px-2 py-1 text-xs text-green-800">使用中</span>
                            @else
                                <span class="rounded bg-gray-200 px-2 py-1 text-xs text-gray-600">使用停止</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right space-x-3">
                            <a href="{{ route('admin.equipment.check-items.index', $equipment) }}" class="text-blue-600 hover:underline">点検項目</a>
                            <a href="{{ route('admin.equipment.edit', $equipment) }}" class="text-blue-600 hover:underline">編集</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">装置がありません</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>