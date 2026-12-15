<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InputType;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckItemRequest;
use App\Models\CheckItem;
use App\Models\Equipment;

class CheckItemController extends Controller
{
    public function index(Equipment $equipment)
    {
        return view('admin.check-items.index', [
            'equipment' => $equipment,
            'checkItems' => $equipment->checkItems,
            'checkItem' => new CheckItem([
                'input_type' => InputType::Check,
                'is_active' => true,
                'sort_order' => $equipment->checkItems()->max('sort_order') + 1,
            ]),
            'inputTypes' => InputType::cases(),
        ]);
    }

    public function store(CheckItemRequest $request, Equipment $equipment)
    {
        $equipment->checkItems()->create($request->validated());

        return redirect()
            ->route('admin.equipment.check-items.index', $equipment)
            ->with('status', '点検項目を追加しました');
    }

    public function edit(CheckItem $checkItem)
    {
        return view('admin.check-items.edit', [
            'checkItem' => $checkItem,
            'equipment' => $checkItem->equipment,
            'inputTypes' => InputType::cases(),
        ]);
    }

    public function update(CheckItemRequest $request, CheckItem $checkItem)
    {
        $checkItem->update($request->validated());

        return redirect()
            ->route('admin.equipment.check-items.index', $checkItem->equipment_id)
            ->with('status', '点検項目を更新しました');
    }
}
