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
            $table->string('ai_severity')->nullable()->after('note'); // AI参考判定（正常/要観察/要対応/未判定）
            $table->string('ai_summary')->nullable()->after('ai_severity'); // AI要約
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->dropColumn(['ai_severity', 'ai_summary']);
        });
    }
};
