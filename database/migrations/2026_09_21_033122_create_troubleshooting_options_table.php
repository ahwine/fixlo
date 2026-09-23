<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('troubleshooting_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('troubleshooting_question_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->foreignId('next_question_id')->nullable()->constrained('troubleshooting_questions')->nullOnDelete();
            $table->json('weight')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('troubleshooting_options');
    }
};
