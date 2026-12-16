<x-app-layout title="今日の点検">
    <h1 class="mb-4 text-xl font-bold">
        今日の点検
        <span class="ml-2 text-base font-normal text-gray-500">{{ today()->format('n月j日') }}</span>
    </h1>

    <div class="grid gap-3 sm:grid-cols-2">
        @foreach ($equipmentList as $equipment)
            @php
                $inspection = $equipment->inspections->first();
            @endphp

            <div class="flex items-center justify-between rounded bg-white p-4 shadow">
                <div>
                    <p class="font-bold">{{ $equipment->name }}</p>
                    <p class="text-sm text-gray-500">{{ $equipment->modality->label() }}・{{ $equipment->location }}</p>
                </div>

                @if (! $inspection)
                    <a href="{{ route('inspections.create', $equipment) }}"
                        class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">点検する</a>
                @elseif ($inspection->is_ok)
                    <span class="rounded bg-green-100 px-3 py-1 text-sm text-green-800">異常なし</span>
                @else
                    <span class="rounded bg-red-100 px-3 py-1 text-sm text-red-800">異常あり</span>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>