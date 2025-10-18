<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify enum to add 'admin' role
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('siswa', 'guru', 'perpustakawan', 'admin') DEFAULT 'siswa'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert enum to original without 'admin'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('siswa', 'guru', 'perpustakawan') DEFAULT 'siswa'");
    }
};
