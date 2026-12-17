@use('App\Enums\InputType')

<x-app-layout title="点検の入力">
    <a href="{{ route('inspections.today') }}" class="text-sm text-blue-600 hover:underline">← 今日の点検に戻る</a>

    <h1 class="mt-2 text-xl font-bold">{{ $equipment->name }}の始業点検</h1>
    <p class="mb-4 text-sm text-gray-500">
        {{ today()->format('Y年n月j日') }}・担当：{{ auth()->user()->name }}
    </p>

    @if ($checkItems->isEmpty())
        <p class="rounded bg-yellow-50 p-4 text-yellow-800">点検項目が設定されていません。管理者に連絡してださい。</p>
    @else
        <form action="{{ route('inspections.store', $equipment) }}" method="POST" class="max-w-lg space-y-3">
            @csrf

            @foreach ($checkItems as $item)
                <div class="rounded bg-white p-4 shadow">
                    <p class="font-medium">{{ $loop->iteration }}. {{ $item->label }}</p>

                    @if ($item->input_type === InputType::Check)
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <label class="flex cursor-pointer items-center justify-center rounded border border-gray-300 py-3 has-checked:border-green-600 has-checked:bg-green-50 has-checked:text-green-800">
                                <input type="radio" name="results[{{ $item->id }}]" value="1" class="sr-only"
                                    @checked(old("results.{$item->id}") === '1')>
                                OK
                            </label>
                            <label class="flex cursor-pointer items-center justify-center rounded border border-gray-300 py-3 has-checked:border-red-600 has-checked:bg-red-50 has-checked:text-red-800">
                                <input type="radio" name="results[{{ $item->id }}]" value="0" class="sr-only"
                                    @checked(old("results.{$item->id}") === '0')>
                                NG
                            </label>
                        </div>
                    @else
                        <div class="mt-3 flex items-center gap-2">
                            <input type="number" step="any" inputmode="decimal" name="results[{{ $item->id }}]"
                                value="{{ old("results.{$item->id}") }}"
                                class="w-32 rounded border border-gray-300 px-3 py-2">
                            <span>{{ $item->unit }}</span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            基準：{{ $item->min_value }}～{{ $item->max_value }} {{ $item->unit }}
                        </p>
                    @endif

                    @error("results.{$item->id}")
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="rounded bg-white p-4 shadow">
                <label for="note" class="block font-medium">備考</label>
                <p class="text-xs text-gray-500">NGがあった場合、その内容を記述</p>
                <textarea name="note" id="note" rows="3"
                    class="mt-2 w-full rounded border border-gray-300 px-3 py-2">{{ old('note') }}</textarea>
                @error('note')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded bg-blue-600 py-3 font-medium text-white hover:bg-blue-700">
                点検結果を保存
            </button>
        </form>
    @endif
</x-app-layout>