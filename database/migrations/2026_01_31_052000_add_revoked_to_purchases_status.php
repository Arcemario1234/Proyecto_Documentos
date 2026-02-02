<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'revoked' to the purchases.status enum
        DB::statement("ALTER TABLE `purchases` MODIFY `status` ENUM('pending','approved','rejected','revoked') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert, remove 'revoked' (existing rows with 'revoked' should be handled before rollback)
        DB::statement("ALTER TABLE `purchases` MODIFY `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
    }
};
