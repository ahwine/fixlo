<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('device_categories')) {
            return;
        }

        $now = now();
        $existingCombined = DB::table('device_categories')->where('slug', 'laptop-pc')->first();
        $laptopCat = DB::table('device_categories')->where('slug', 'laptop')->first();
        $pcCat = DB::table('device_categories')->where('slug', 'pc')->first();

        if (! $existingCombined && $laptopCat) {
            DB::table('device_categories')
                ->where('id', $laptopCat->id)
                ->update([
                    'name' => 'Laptop & PC',
                    'slug' => 'laptop-pc',
                    'description' => 'Panduan pembersihan kipas, penggantian pasta termal, upgrade RAM/SSD, baterai laptop, hingga perawatan desktop PC.',
                    'updated_at' => $now,
                ]);
            $targetId = $laptopCat->id;
        } elseif ($existingCombined) {
            $targetId = $existingCombined->id;
            if ($laptopCat && $laptopCat->id !== $targetId) {
                $this->reassignCategory($laptopCat->id, $targetId);
                DB::table('device_categories')->where('id', $laptopCat->id)->delete();
            }
        } else {
            return;
        }

        if ($pcCat && $pcCat->id !== $targetId) {
            $this->reassignCategory($pcCat->id, $targetId);
            DB::table('device_categories')->where('id', $pcCat->id)->delete();
        }
    }

    public function down(): void
    {
        // One-way category consolidation
    }

    private function reassignCategory(int $fromId, int $toId): void
    {
        if (Schema::hasTable('devices')) {
            DB::table('devices')->where('device_category_id', $fromId)->update(['device_category_id' => $toId]);
        }
        if (Schema::hasTable('problems')) {
            DB::table('problems')->where('device_category_id', $fromId)->update(['device_category_id' => $toId]);
        }
        if (Schema::hasTable('troubleshooting_flows')) {
            DB::table('troubleshooting_flows')->where('device_category_id', $fromId)->update(['device_category_id' => $toId]);
        }
    }
};
