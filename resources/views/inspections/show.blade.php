@use('App\Enums\InputType')

<x-app-layout title="点検の詳細">
    <a href="{{ url()->previous() }}" class="text-sm text-blue-600 hover:underline">← 戻る</a>

    <div class="mt-1 mb-4 flex flex-wrap items-center gap-3">
        <h1 class="text-xl font-bold">{{ $inspection->equipment->name }}の始業点検</h1>
        @if ($inspection->is_ok)
            <span class="rounded bg-green-100 px-2 py-1 text-sm text-green-800">異常なし</span>
        @else
            <span class="rounded bg-red-100 px-2 py-1 text-sm text-red-800">異常あり</span>
        @endif
    </div>

    <p class="mb-4 text-sm text-gray-600">
        {{ $inspection->inspected_on->format('Y年n月j日') }}・担当：{{ $inspection->user->name }}
    </p>

    <div class="mb-4 overflow-x-auto rounded bg-white shadow">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-2">項目</th>
                    <th class="px-4 py-2">入力値</th>
                    <th class="px-4 py-2">基準</th>
                    <th class="px-4 py-2">判定</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inspection->results as $result)
                    @php
                        $item = $result->checkItem;
                    @endphp
                    <tr class="border-t {{ $result->is_ok ? '' : 'bg-red-50' }}">
                        <td class="px-4 py-2">{{ $item->label }}</td>
                        <td class="px-4 py-2">
                            @if ($item->input_type === InputType::Check)
                                {{ $result->value === '1' ? 'OK' : 'NG' }}
                            @else
                                {{ $result->value }} {{ $item->unit }}
                            @endif
                        </td>
                        <td class="px-4 py-2 text-gray-600">
                            @if ($item->input_type === InputType::Number)
                                {{ $item->min_value }}～{{ $item->max_value }} {{ $item->unit }}
                            @else
                                ー
                            @endif
                        </td>
                        <td class="px-4 py-2 {{ $result->is_ok ? 'text-green-700' : 'font-bold text-red-700' }}">
                            {{ $result->is_ok ? 'OK' : 'NG' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($inspection->note)
        <div class="rounded bg-white p-4 shadow">
            <p class="text-sm text-gray-600">備考</p>
            <p class="mt-1">{{ $inspection->note }}</p>
        </div>
    @endif
</x-app-layout>