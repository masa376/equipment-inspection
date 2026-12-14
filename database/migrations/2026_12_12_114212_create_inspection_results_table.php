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
        Schema::create('inspection_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('check_item_id')->constrained();
            $table->string('value')->nullable(); // 入力値
            $table->boolean('is_ok'); // この項目の結果
            $table->timestamps();

            $table->unique(['inspection_id', 'check_item_id']); // 1回の点検で同じ項目は1つだけ
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_results');
    }
};
