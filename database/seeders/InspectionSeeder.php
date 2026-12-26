<?php

namespace Database\Seeders;

use App\Enums\InputType;
use App\Models\CheckItem;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;

class InspectionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $equipmentList = Equipment::active()
            ->with(['checkItems' => fn ($q) => $q->where('is_active', true)])
            ->get();

        // 30日前から昨日まで、1日ずつ
        foreach (range(30, 1) as $daysAgo) {
            $date = today()->subDays($daysAgo);

            foreach ($equipmentList as $equipment) {
                // 5%の確立で点検し忘れ（未実施日）
                if (fake()->boolean(5)) {
                    continue;
                }

                $results = $equipment->checkItems->map(function (CheckItem $item) {
                    $value = $item->input_type === InputType::Check
                        ? (fake()->boolean(97) ? '1' : '0')
                        : (string) $this->numberValue($item);

                    return [
                        'check_item_id' => $item->id,
                        'value' => $value,
                        'is_ok' => $item->isOK($value),
                    ];
                });

                $isOk = $results->every(fn ($result) => $result['is_ok']);

                $inspection = $equipment->inspections()->create([
                    'user_id' => $users->random()->id,
                    'inspected_on' => $date,
                    'is_ok' => $isOk,
                    'note' => $isOk ? null : fake()->randomElement([
                        '主任に報告済み',
                        'メーカーに連絡済み',
                        '再確認したところ改善',
                        '経過観察',
                    ]),
                ]);

                $inspection->results()->createMany($results->all());
            }
        }
    }

    // 数値の項目：95%は基準値範囲内、5%は上限を少し超える
    private function numberValue(CheckItem $item): float
    {
        if (fake()->boolean(95)) {
            return round(fake()->randomFloat(1, $item->min_value, $item->max_value), 1);
        }

        return round($item->max_value + fake()->randomFloat(1, 0.5, 3), 1);
    }
}
