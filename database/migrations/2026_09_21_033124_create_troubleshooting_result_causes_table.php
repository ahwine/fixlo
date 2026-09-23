<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('troubleshooting_result_causes', function (Blueprint $table) {
            $table->foreignId('troubleshooting_result_id')->constrained('troubleshooting_results', 'id', 'ts_result_causes_result_id')->cascadeOnDelete();
            $table->string('cause_name');
            $table->integer('probability')->nullable();
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('troubleshooting_result_causes');
    }
};
