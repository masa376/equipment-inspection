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
        Schema::create('check_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained();
            $table->string('label');                        // 寝台動作確認
            $table->string('input_type')->default('check'); // check or number
            $table->decimal('min_value', 8, 2)->nullable(); // 数値項目の下限
            $table->decimal('max_value', 8, 2)->nullable(); // 数値項目の上限
            $table->string('unit')->nullable();             // 単位
            $table->unsignedInteger('sort_order')->default(0); // 表示順
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('check_items');
    }
};
