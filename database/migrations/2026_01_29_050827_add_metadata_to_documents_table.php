<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('version')->nullable()->after('file_path');
            $table->string('file_type')->nullable()->after('version');
            $table->bigInteger('file_size')->nullable()->after('file_type');
            $table->string('original_filename')->nullable()->after('file_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['version', 'file_type', 'file_size', 'original_filename']);
        });
    }
};
