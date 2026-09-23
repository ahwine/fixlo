<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('troubleshooting_result_guides', function (Blueprint $table) {
            $table->foreignId('troubleshooting_result_id')->constrained('troubleshooting_results', 'id', 'ts_result_guides_result_id')->cascadeOnDelete();
            $table->foreignId('repair_guide_id')->constrained()->cascadeOnDelete();
            $table->integer('priority')->default(0);
            
            $table->unique(['troubleshooting_result_id', 'repair_guide_id'], 'ts_result_guides_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('troubleshooting_result_guides');
    }
};
