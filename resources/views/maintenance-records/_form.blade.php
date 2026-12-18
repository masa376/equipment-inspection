<div>
    <label for="equipment_id" class="block text-sm font-medium">装置 <span class="text-red-600">*</span></label>
    <select name="equipment_id" id="equipment_id" class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        <option value="">選択してください</option>
        @foreach ($equipmentOptions as $equipment)
            <option value="{{ $equipment->id }}" @selected(old('equipment_id', $record->equipment_id) == $equipment->id)>
                {{ $equipment->name }} ({{ $equipment->modality->label() }})
            </option>
        @endforeach
    </select>
    @error('equipment_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="performed_on" class="block text-sm font-medium">実施日 <span class="text-red-600">*</span></label>
        <input id="performed_on" name="performed_on" type="date"
            value="{{ old('performed_on', $record->performed_on?->format('Y-m-d')) }}"
            max="{{ today()->format('Y-m-d') }}"
            class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        @error('performed_on')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kind" class="block text-sm font-medium">種類 <span class="text-red-600">*</span></label>
        <select name="kind" id="kind" class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            @foreach ($kinds as $kind)
                <option value="{{ $kind->value }}" @selected(old('kind', $record->kind?->value) === $kind->value)>
                    {{ $kind->label() }}
                </option>
            @endforeach
        </select>
        @error('kind')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="vendor" class="block text-sm font-medium">業者名</label>
    <input id="vendor" name="vendor" type="text" value="{{ old('vendor', $record->vendor) }}"
        class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
    @error('vendor')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium">内容 <span class="text-red-600">*</span></label>
    <textarea name="description" id="description" rows="5"
        class="mt-1 w-full rounded border border-gray-300 px-3 py-2">{{ old('description', $record->description) }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>