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
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->date('inspected_on');            // 点検した日
            $table->boolean('is_ok')->default(true); // 全体の結果
            $table->text('note')->nullable();        // 備考
            $table->timestamps();

            $table->unique(['equipment_id', 'inspected_on']); // 点検は「1台につき1日1回」に制限
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
