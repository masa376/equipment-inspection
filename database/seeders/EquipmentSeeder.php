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
                    ['label' => 'ウォームアップ完了'],
                    ['label' => '寝台の動作確認'],
                    ['label' => 'ガントリに異音なし'],
                    ['label' => '水ファントムのCT値', 'input_type' => 'number', 'min_value' => -4, 'max_value' => 4, 'unit' => 'HU'],
                ],
            ],
            [
                'name' => 'MRI1号機', 'modality' => 'MR', 'location' => 'MRI室',
                'items' => [
                    ['label' => '室温', 'input_type' => 'number', 'min_value' => 20, 'max_value' => 24, 'unit' => '℃'],
                    ['label' => '液体ヘリウム残量', 'input_type' => 'number', 'min_value' => 60, 'max_value' => 100, 'unit' => '%'],
                    ['label' => 'コイルに破損なし'],
                    ['label' => '検査室内に磁性体なし'],
                ],
            ],
            [
                'name' => '一般撮影1', 'modality' => 'DX', 'location' => '一般撮影室1',
                'items' => [
                    ['label' => '管球のウォームアップ完了'],
                    ['label' => 'FPDの動作確認'],
                    ['label' => '照射野ランプが点灯する'],
                ],
            ],
            [
                'name' => 'X線TV1', 'modality' => 'RF', 'location' => '透視室',
                'items' => [
                    ['label' => '寝台の動作確認'],
                    ['label' => '透視画像が表示される'],
                    ['label' => '防護衣に破損がない'],
                ],
            ],
            [
                'name' => 'マンモグラフィ1', 'modality' => 'MG', 'location' => 'マンモグラフィ室',
                'items' => [
                    ['label' => '圧迫板の動作・破損確認'],
                    ['label' => 'ファントム画像の確認'],
                ],
            ],
            [
                'name' => '超音波1', 'modality' => 'US', 'location' => '超音波室',
                'items' => [
                    ['label' => 'プローブに破損がない'],
                    ['label' => '画像が表示される'],
                ],
            ],
            [
                'name' => '旧CT', 'modality' => 'CT', 'location' => 'CT室2', 'is_active' => false,
                'items' => [
                    ['label' => '寝台の動作確認'],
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
