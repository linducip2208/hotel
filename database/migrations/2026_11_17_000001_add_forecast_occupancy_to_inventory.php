<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // HH-FIX: ForecastAccuracyService membaca inventory.forecast_occupancy
        // yang tidak ada di migrasi mana pun (QueryException di produksi).
        Schema::table('inventory', function (Blueprint $t) {
            $t->unsignedSmallInteger('forecast_occupancy')->default(0)->after('sold');
        });
    }

    public function down(): void
    {
        Schema::table('inventory', function (Blueprint $t) {
            $t->dropColumn('forecast_occupancy');
        });
    }
};
