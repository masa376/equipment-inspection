<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipmentList = [
            [
                'name' => 'CT1号機', 'modality' => 'CT', 'location' => 'CT室1',
                'items' => [
                    ['label' => '室温', 'input_type' => 'number', 'min_value' => 20, 'max_value' => 26, 'unit' => '℃'],
                    ['label' => '寝台・ガントリ'],
                    ['label' => 'ポインタ・左右ズレ'],
                    ['label' => 'ウォームアップ'],
                    ['label' => 'エアキャリブ', 'input_type' => 'number', 'min_value' => -1010, 'max_value' => -990, 'unit' => 'HU'],
                ],
            ],
            [
                'name' => 'MRI1号機', 'modality' => 'MR', 'location' => 'MRI室',
                'items' => [
                    ['label' => '室内温度', 'input_type' => 'number', 'min_value' => 20, 'max_value' => 24, 'unit' => '℃'],
                    ['label' => '室内湿度', 'input_type' => 'number', 'min_value' => 40, 'max_value' => 60, 'unit' => '%'],
                    ['label' => 'ヘリウム残量'],
                    ['label' => '酸素濃度'],
                    ['label' => '磁性体の有無'],
                ],
            ],
            [
                'name' => '一般撮影1', 'modality' => 'DX', 'location' => '一般撮影室1',
                'items' => [
                    ['label' => '照射野ランプ点灯'],
                    ['label' => 'X線管の操作力'],
                    ['label' => 'CR・FPDの動作'],
                ],
            ],
            [
                'name' => 'X線TV1', 'modality' => 'RF', 'location' => '透視室',
                'items' => [
                    ['label' => '障害物の有無'],
                    ['label' => '寝台の動作'],
                    ['label' => 'X線高電圧制御装置'],
                    ['label' => '安全機能の動作'],
                ],
            ],
            [
                'name' => 'マンモグラフィ1', 'modality' => 'MG', 'location' => 'マンモグラフィ室',
                'items' => [
                    ['label' => '装置が清潔'],
                    ['label' => '可動部'],
                    ['label' => '安全機能の動作'],
                    ['label' => '視覚評価'],
                ],
            ],
            [
                'name' => '超音波1', 'modality' => 'US', 'location' => '超音波室',
                'items' => [
                    ['label' => 'プローブの外観'],
                    ['label' => '診断装置の動作'],
                    ['label' => '画像表示'],
                ],
            ],
            [
                'name' => '旧CT', 'modality' => 'CT', 'location' => 'CT室2', 'is_active' => false,
                'items' => [
                    ['label' => '寝台・ガントリの動作'],
                ],
            ],
        ];

        foreach ($equipmentList as $data) {
            $items = $data['items'];
            unset($data['items']);

            $equipment = Equipment::create($data);

            foreach ($items as $index => $item) {
                $equipment->checkItems()->create([
                    ...$item,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
