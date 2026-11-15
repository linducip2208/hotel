<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // HH-FIX: payload terenkripsi 2FA (~300 char) overflow varchar(255)
        // di MySQL (ditemukan saat suite dijalankan di MySQL 8.4).
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `users` MODIFY `two_factor_secret_encrypted` TEXT NULL');
            if (Schema::hasTable('admin_users')) {
                DB::statement('ALTER TABLE `admin_users` MODIFY `two_factor_secret_encrypted` TEXT NULL');
            }
        }
        // sqlite/postgres: string/text sudah cukup longgar — tidak perlu aksi.
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `users` MODIFY `two_factor_secret_encrypted` VARCHAR(255) NULL');
            if (Schema::hasTable('admin_users')) {
                DB::statement('ALTER TABLE `admin_users` MODIFY `two_factor_secret_encrypted` VARCHAR(255) NULL');
            }
        }
    }
};
