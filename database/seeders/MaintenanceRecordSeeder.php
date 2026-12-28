<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\MaintenanceRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaintenanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipmentIds = Equipment::pluck('id', 'name');
        $admin = User::where('role', 'admin')->first();
        $staff = User::where('role', 'staff')->get();

        $records = [
            [
                'equipment' => 'CT1号機', 'days_ago' => 25, 'kind' => 'periodic', 'by' => 'admin', 'vendor' => 'サンプル医療サービス',
                'description' => '定期保守。X線管・寝台・ガントリの点検と画質評価を実施。異常なし。',
            ],
            [
                'equipment' => 'MRI1号機', 'days_ago' => 20, 'kind' => 'periodic', 'by' => 'admin', 'vendor' => 'サンプル医療サービス',
                'description' => '冷凍機点検、ヘリウム残量確認実施。異常なし。',
            ],
            [
                'equipment' => '一般撮影1', 'days_ago' => 14, 'kind' => 'failure', 'by' => 'staff', 'vendor' => 'サンプル医療サービス',
                'description' => '始業点検でFPD認識されず、撮影不可。\n再起動で一時的に復旧。メーカーに連絡済み。',
            ],
            [
                'equipment' => '一般撮影1', 'days_ago' => 12, 'kind' => 'repair', 'by' => 'admin', 'vendor' => 'サンプル医療サービス',
                'description' => 'FPDのケーブルの接触不良が原因。ケーブルを交換し、動作確認済み。',
            ],
            [
                'equipment' => 'X線TV1', 'days_ago' => 9, 'kind' => 'periodic', 'by' => 'admin', 'vendor' => 'サンプル医療サービス',
                'description' => '寝台の起動動作・安全機能（非常停止・インターロック）の点検を実施。異常なし。',
            ],
            [
                'equipment' => 'CT1号機', 'days_ago' => 5, 'kind' => 'failure', 'by' => 'admin', 'vendor' => 'サンプル医療サービス',
                'description' => '造影剤注入器で圧力エラー表示。\nシリンジを付け直したところ解消。経過観察とする。',
            ],
            [
                'equipment' => '超音波1', 'days_ago' => 3, 'kind' => 'repair', 'by' => 'staff', 'vendor' => 'サンプル医療サービス',
                'description' => 'プローブのケーブル被覆に亀裂あり。予備プローブに交換し、修理を依頼。',
            ],
            [
                'equipment' => 'マンモグラフィ1', 'days_ago' => 2, 'kind' => 'periodic', 'by' => 'admin', 'vendor' => 'サンプル医療サービス',
                'description' => 'X線漏れ・画像・装置外観の点検。異常なし。',
            ],
        ];


        foreach ($records as $record) {
            MaintenanceRecord::create([
                'equipment_id' => $equipmentIds[$record['equipment']],
                'user_id' => $record['by'] === 'admin' ? $admin->id : $staff->random()->id,
                'performed_on' => today()->subDay($record['days_ago']),
                'kind' => $record['kind'],
                'vendor' => $record['vendor'] ?? null,
                'description' => $record['description'],
            ]);
        }
    }
}
