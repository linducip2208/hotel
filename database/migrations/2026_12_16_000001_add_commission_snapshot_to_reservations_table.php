<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (! Schema::hasColumn('reservations', 'commission_pct')) {
                $table->decimal('commission_pct', 6, 3)->nullable();
            }
            if (! Schema::hasColumn('reservations', 'commission_amount')) {
                $table->decimal('commission_amount', 15, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'commission_amount')) {
                $table->dropColumn('commission_amount');
            }
            if (Schema::hasColumn('reservations', 'commission_pct')) {
                $table->dropColumn('commission_pct');
            }
        });
    }
};
