@use('App\Enums\InputType')

<x-app-layout title="点検項目">
    <a href="{{ route('admin.equipment.index') }}" class="text-sm text-blue-600 hover:underline">← 装置管理に戻る</a>

    <h1 class="mt-2 mb-4 text-xl font-bold">
        {{ $equipment->name }} ({{ $equipment->modality->label() }})の点検項目
    </h1>

    <div class="mb-6 overflow-x-auto rounded bg-white shadow">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-2">順番</th>
                    <th class="px-4 py-2">項目名</th>
                    <th class="px-4 py-2">種類</th>
                    <th class="px-4 py-2">基準範囲</th>
                    <th class="px-4 py-2">状態</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($checkItems as $item)
                    <tr class="border-t {{ $item->is_active ? '' : 'text-gray-400' }}">
                        <td class="px-4 py-2">{{ $item->sort_order }} </td>
                        <td class="px-4 py-2">{{ $item->label }} </td>
                        <td class="px-4 py-2">{{ $item->input_type->label() }} </td>
                        <td class="px-4 py-2">
                            @if ($item->input_type === InputType::Number)
                                {{ $item->min_value }}～{{ $item->max_value }} {{ $item->unit }}
                            @else
                                ー
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $item->is_active ? '使用中' : '使用停止' }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.check-items.edit', $item) }}" class="text-blue-600 hover:underline">編集</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">点検項目がありません</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="mb-2 font-bold">項目を追加</h2>
    <form action="{{ route('admin.equipment.check-items.store', $equipment) }}" method="POST"
        class="max-w-xl space-y-4 rounded bg-white p-6 shadow">
        @csrf
        @include('admin.check-items._form')
        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">追加する</button>
    </form>
</x-app-layout>