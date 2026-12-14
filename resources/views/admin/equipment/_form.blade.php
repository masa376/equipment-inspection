<div>
    <label for="name" class="block text-sm font-medium">装置名 <span class="text-red-600">*</span></label>
    <input id="name" name="name" type="text" value="{{ old('name', $equipment->name) }}"
        class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="modality" class="block text-sm font-medium">モダリティ <span class="text-red-600">*</span></label>
    <select name="modality" id="modality" class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        <option value="">選択してください</option>
        @foreach ($modalities as $modality)
            <option value="{{ $modality->value }}" @selected(old('modality', $equipment->modality?->value) === $modality->value)>
                {{ $modality->label() }}
            </option>
        @endforeach
    </select>
    @error('modality')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

@foreach (['location' => '設置場所', 'manufacturer' => 'メーカー', 'model_number' => '型番'] as $field => $label)
    <div>
        <label for="{{ $field }}" class="block text-sm font-medium">{{ $label }}</label>
        <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ old($field, $equipment->$field) }}"
            class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        @error($field)
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
@endforeach

<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $equipment->is_active))>
    使用中
</label>