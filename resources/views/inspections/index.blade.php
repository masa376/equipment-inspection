<x-app-layout title="点検の履歴">
    <h1 class="mb-4 text-xl font-bold">点検の履歴</h1>

    <form action="{{ route('inspections.index') }}" method="GET"
        class="mb-4 grid gap-3 rounded bg-white p-4 shadow sm:grid-cols-5 sm:items-end">
        <div>
            <label for="from" class="block text-sm text-gray-600">期間（から）</label>
            <input id="from" type="date" name="from" value="{{ request('from') }}"
                class="mt-1 w-full rounded border border-gray-300 px-2 py-2 text-sm">
        </div>
        <div>
            <label for="to" class="block text-sm text-gray-600">期間（まで）</label>
            <input id="to" type="date" name="to" value="{{ request('to') }}"
                class="mt-1 w-full rounded border border-gray-300 px-2 py-2 text-sm">
            @error('to')
                <p class="mt-1 text-xs text-red-600">終了日は開始日以降にしてください</p>
            @enderror
        </div>
        <div>
            <label for="equipment_id" class="block text-sm text-gray-600">装置</label>
            <select name="equipment_id" id="equipment_id" class="mt-1 w-full rounded border-gray-300 px-2 py-2 text-sm">
                <option value="">すべて</option>
                @foreach ($equipmentOptions as $equipment)
                    <option value="{{ $equipment->id }}" @selected(request('equipment_id') == $equipment->id)>
                        {{ $equipment->name }}{{ $equipment->is_active ? '' : '(使用停止)' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="result" class="block text-sm text-gray-600">結果</label>
            <select name="result" id="result" class="mt-1 w-full rounded border border-gray-300 px-2 py-2 text-sm">
                <option value="">すべて</option>
                <option value="ok" @selected(request('result') === 'ok')>異常なし</option>
                <option value="ng" @selected(request('result') === 'ng')>異常あり</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">検索</button>
            <a href="{{ route('inspections.index') }}" class="rounded border border-gray-300 px-3 py-2 text-sm">クリア</a>
        </div>
    </form>

    <form action="{{ route('inspections.monthly-pdf') }}" method="GET" target="_blank"
        class="mb-4 flex flex-wrap items-end gap-2 rounded bg-white p-4 shadow">
        <div>
            <label for="pdf_equipment_id" class="block text-sm text-gray-600">月の点検表 (PDF)</label>
            <select name="equipment_id" id="pdf_equipment_id" required
                class="mt-1 rounded border border-gray-300 px-2 py-2 text-sm">
                <option value="">装置の選択</option>
                @foreach ($equipmentOptions as $equipment)
                    <option value="{{ $equipment->id }}">{{ $equipment->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <input type="month" name="month" value="{{ now()->format('Y-m') }}" required
                class="rounded border border-gray-300 px-2 py-2 text-sm">
        </div>
        <button type="submit" class="rounded border border-gray-300 bg-white px-4 py-2 text-sm hover:bg-gray-50">PDFを出力</button>
    </form>

    <div class="mb-2 flex items-center justify-between">
        <p class="text-sm text-gray-600">{{ $inspections->total() }}件</p>
        <a href="{{ route('inspections.export', request()->query()) }}"
            class="rounded border border-gray-300 bg-white px-3 py-2 text-sm hover:bg-gray-50">
            CSVダウンロード
        </a>
    </div>

    <div class="overflow-x-auto rounded bg-white shadow">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-2">日付</th>
                    <th class="px-4 py-2">装置</th>
                    <th class="px-4 py-2">担当</th>
                    <th class="px-4 py-2">結果</th>
                    <th class="px-4 py-2">AI判定</th>
                    <th class="px-4 py-2">備考</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inspections as $inspection)
                    <tr class="border-t">
                        <td class="whitespace-nowrap px-4 py-2">{{ $inspection->inspected_on->format('Y/m/d') }}</td>
                        <td class="px-4 py-2">{{ $inspection->equipment->name }}</td>
                        <td class="px-4 py-2">{{ $inspection->user->name }}</td>
                        <td class="px-4 py-2">
                            @if ($inspection->is_ok)
                                <span class="rounded bg-green-100 px-2 py-1 text-xs text-green-800">異常なし</span>
                            @else
                                <span class="rounded bg-red-100 px-2 py-1 text-xs text-red-800">異常あり</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <x-ai-severity-badge :inspection="$inspection" :with-summary="false" />
                        </td>
                        <td class="px-4 py-2 text-gray-600">{{ Str::limit($inspection->note, 20) }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('inspections.show', $inspection) }}" class="text-blue-600 hover:underline">詳細</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">該当する点検はありません</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $inspections->links() }}
    </div>
</x-app-layout>