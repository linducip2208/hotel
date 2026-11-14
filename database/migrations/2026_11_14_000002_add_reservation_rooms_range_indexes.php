<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservation_rooms', function (Blueprint $t) {
            // HH-P0 perf: physicalAvailability() memindai room_type_id + rentang
            // check_in/check_out per malam. Indeks komposit menghindari full scan
            // saat occupancy tinggi.
            $t->index(['room_type_id', 'check_in', 'check_out'], 'rr_type_in_out_idx');
            $t->index(['room_id', 'check_in', 'check_out'], 'rr_room_in_out_idx');
        });
    }

    public function down(): void
    {
        Schema::table('reservation_rooms', function (Blueprint $t) {
            $t->dropIndex('rr_type_in_out_idx');
            $t->dropIndex('rr_room_in_out_idx');
        });
    }
};
