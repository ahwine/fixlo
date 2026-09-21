<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_tools', function (Blueprint $table) {
            $table->foreignId('repair_guide_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity')->nullable();
            $table->boolean('required')->default(true);
            $table->text('notes')->nullable();
            
            $table->unique(['repair_guide_id', 'tool_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_tools');
    }
};
