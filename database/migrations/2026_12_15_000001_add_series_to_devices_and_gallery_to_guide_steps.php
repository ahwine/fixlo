<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->string('series', 120)->nullable()->after('brand_id');
            $table->string('series_slug', 120)->nullable()->after('series');
            $table->index(['device_category_id', 'brand_id', 'series_slug'], 'devices_cat_brand_series_idx');
        });

        Schema::table('guide_steps', function (Blueprint $table) {
            $table->json('gallery_images')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropIndex('devices_cat_brand_series_idx');
            $table->dropColumn(['series', 'series_slug']);
        });

        Schema::table('guide_steps', function (Blueprint $table) {
            $table->dropColumn('gallery_images');
        });
    }
};
