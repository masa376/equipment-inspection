<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="label" class="block text-sm font-medium">項目名 <span class="text-red-600">*</span></label>
        <input id="label" name="label" type="text" value="{{ old('label', $checkItem->label) }}"
            class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        @error('label')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="input_type" class="block text-sm font-medium">種類 <span class="text-red-600">*</span></label>
        <select name="input_type" id="input_type" class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            @foreach ($inputTypes as $inputType)
                <option value="{{ $inputType->value }}" @selected(old('input_type', $checkItem->input_type?->value) === $inputType->value)>
                    {{ $inputType->label() }}
                </option>
            @endforeach
        </select>
        @error('input_type')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="block text-sm font-medium">順番 <span class="text-red-600">*</span></label>
        <input id="sort_order" name="sort_order" type="number" min="1" value="{{ old('sort_order', $checkItem->sort_order) }}"
            class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        @error('sort_order')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<fieldset class="rounded border border-gray-200 p-4">
    <legend class="px-1 text-sm text-gray-600">数値のときだけ入力</legend>
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach (['min_value' => '下限', 'max_value' => '上限', 'unit' => '単位'] as $field => $label)
            <div>
                <label for="{{ $field }}" class="block text-sm font-medium">{{ $label }}</label>
                <input id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'unit' ? 'text' : 'number' }}" step="any"
                    value="{{ old($field, $checkItem->$field) }}"
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
                @error($field)
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </div>
</fieldset>

<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $checkItem->is_active))>
    使用中
</label>