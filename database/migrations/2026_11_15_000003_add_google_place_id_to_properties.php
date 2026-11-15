<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // HH-FIX: ReviewAggregatorService membaca google_place_id yang tidak
        // ada → import ulasan Google tidak pernah bisa jalan.
        Schema::table('properties', function (Blueprint $t) {
            $t->string('google_place_id', 128)->nullable()->after('region_code');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $t) {
            $t->dropColumn('google_place_id');
        });
    }
};
