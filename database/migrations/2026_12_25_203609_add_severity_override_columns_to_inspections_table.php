<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->string('final_severity')->nullable()->after('ai_summary'); // 担当者変更した判定
            $table->foreignId('severity_changed_by')->nullable()->after('final_severity')
                ->constrained('users')->nullOnDelete(); // 変更した人
            $table->timestamp('severity_changed_at')->nullable()->after('severity_changed_by'); // 変更した日時
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('severity_changed_by');
            $table->dropColumn(['final_severity', 'severity_changed_at']);
        });
    }
};
