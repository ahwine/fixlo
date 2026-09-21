<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('troubleshooting_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('troubleshooting_flow_id')->constrained()->cascadeOnDelete();
            $table->text('question_text');
            $table->enum('question_type', ['single_choice', 'yes_no']);
            $table->integer('order_index');
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('troubleshooting_questions');
    }
};
