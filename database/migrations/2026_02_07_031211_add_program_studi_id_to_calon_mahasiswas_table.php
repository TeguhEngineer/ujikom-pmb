<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calon_mahasiswas', function (Blueprint $table) {
            $table->foreignId('program_studi_id')->after('nama_sekolah')->nullable()->constrained('program_studis')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('calon_mahasiswas', function (Blueprint $table) {
            $table->dropForeign(['program_studi_id']);
            $table->dropColumn('program_studi_id');
        });
    }
};
