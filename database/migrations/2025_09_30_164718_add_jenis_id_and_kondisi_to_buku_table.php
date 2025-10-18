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
        Schema::table('buku', function (Blueprint $table) {
            // hapus genre, langsung kondisi + jenis_id
            $table->string('kondisi')->nullable()->after('judul');
            $table->unsignedBigInteger('jenis_id')->nullable()->after('kondisi');
            $table->foreign('jenis_id')->references('id')->on('jenis')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropForeign(['jenis_id']);
            $table->dropColumn(['kondisi', 'jenis_id']);
        });
    }
};
