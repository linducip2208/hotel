<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // HH: reminder job butuh property_id untuk NotificationLog (NOT NULL)
        // dan ProviderRegistry per-properti.
        Schema::table('abandoned_carts', function (Blueprint $t) {
            $t->foreignId('property_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('abandoned_carts', function (Blueprint $t) {
            $t->dropConstrainedForeignId('property_id');
        });
    }
};
