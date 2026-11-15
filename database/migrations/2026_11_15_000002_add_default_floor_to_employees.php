<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $t) {
            // HH: dipakai TaskAutoAssignmentService untuk bonus lantai.
            // Tanpa kolom ini properti selalu null → bonus tidak pernah jalan.
            $t->unsignedSmallInteger('default_floor')->nullable()->after('department');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $t) {
            $t->dropColumn('default_floor');
        });
    }
};
