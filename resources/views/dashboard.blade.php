@use('App\Enums\InputType')

<x-app-layout title="ダッシュボード">
    <h1 class="mb-4 text-xl font-bold">
        ダッシュボード
        <span class="ml-2 text-base font-normal text-gray-500">{{ today()->format('n月j日') }}</span>
    </h1>

    {{-- 台数まとめ --}}
    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded bg-white p-4 shadow">
            <p class="text-sm text-gray-500">使用中の装置</p>
            <p class="text-2xl font-bold">{{ $activeCount }}<span class="ml-1 text-sm font-normal">台</span></p>
        </div>
        <div class="rounded bg-white p-4 shadow">
            <p class="text-sm text-gray-500">点検済み</p>
            <p class="text-2xl font-bold">{{ $doneCount }}<span class="ml-1 text-sm font-normal">台</span></p>
        </div>
        <div class="rounded p-4 shadow {{ $notInspected->isNotEmpty() ? 'bg-yellow-50' : 'bg-white'}}">
            <p class="text-sm text-gray-500">未実施</p>
            <p class="text-2xl font-bold">{{ $notInspected->count() }}<span class="ml-1 text-sm font-normal">台</span></p>
        </div>
        <div class="rounded p-4 shadow {{ $ngEquipment->isNotEmpty() ? 'bg-red-50' : 'bg-white'}}">
            <p class="text-sm text-gray-500">異常あり</p>
            <p class="text-2xl font-bold {{ $ngEquipment->isNotEmpty() ? 'text-red-700' : '' }}">
                {{ $ngEquipment->count() }}<span class="ml-1 text-sm font-normal">台</span>
            </p>
        </div>
    </div>

    {{-- 未実施の装置 --}}
    <h2 class="mb-2 font-bold">未実施の装置</h2>
    @if ($notInspected->isEmpty())
        <p class="mb-6 rounded bg-green-50 p-4 text-green-800">すべての装置の点検が完了しています</p>
    @else
        <div class="mb-6 grid gap-3 sm:grid-cols-2">
            @foreach ($notInspected as $equipment)
                <div class="flex items-center justify-between rounded bg-white p-4 shadow">
                    <div>
                        <p class="font-bold">{{ $equipment->name }}</p>
                        <p class="text-sm text-gray-500">{{ $equipment->modality->label() }}・{{ $equipment->location }}</p>
                    </div>
                    <a href="{{ route('inspections.create', $equipment) }}"
                        class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">点検する</a>
                </div>
            @endforeach
        </div>
    @endif

    {{-- 今日の異常 --}}
    <h2 class="mb-2 font-bold">今日の異常</h2>
    @if ($ngEquipment->isEmpty())
        <p class="rounded bg-white p-4 text-gray-500 shadow">今日の異常はありません</p>
    @else
        <div class="space-y-3">
            @foreach ($ngEquipment as $equipment)
                @php
                    $inspection = $equipment->inspections->first();
                @endphp

                <div class="rounded border-l-4 border-red-500 bg-white p-4 shadow" style="border-radius: 0;">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <p class="font-bold">{{ $equipment->name }}</p>
                        <p class="text-sm text-gray-500">
                            担当：{{ $inspection->user->name }}
                            <a href="{{ route('inspections.show', $inspection) }}" class="ml-2 text-blue-600 hover:underline">詳細</a>
                        </p>
                        <a href="{{ route('maintenance-records.create', ['equipment_id' => $equipment->id, 'kind' => 'failure']) }}"
                            class="ml-2 text-blue-600 hover:underline">故障内容を記録</a>
                    </div>

                    <ul class="mt-2 list-inside list-disc text-sm text-red-700">
                        @foreach ($inspection->results->where('is_ok', false) as $result)
                            <li>
                                {{ $result->checkItem->label }}：
                                @if ($result->checkItem->input_type === InputType::Check)
                                    NG
                                @else
                                    {{ $result->value }} {{ $result->checkItem->unit }}
                                    (基準 {{ $result->checkItem->min_value }}～{{ $result->checkItem->max_value }})
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    @if ($inspection->note)
                        <p class="mt-2 rounded bg-gray-50 p-2 text-sm">備考：{{ $inspection->note }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>