<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repair_guides', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('problem_id')->constrained()->nullOnDelete();
            $table->boolean('is_community')->default(false)->after('user_id');
            $table->text('moderation_notes')->nullable()->after('warnings');
            $table->string('status', 30)->default('draft')->change();
        });
    }

    public function down(): void
    {
        Schema::table('repair_guides', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['is_community', 'moderation_notes']);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft')->change();
        });
    }
};
