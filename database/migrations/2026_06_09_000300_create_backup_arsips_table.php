<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_arsips', function (Blueprint $table) {
            $table->id();

            $table->foreignId('arsip_id')->constrained('arsips')->onDelete('cascade');
            $table->string('nama_dokumen', 200);
            $table->string('file_path_backup', 255);
            $table->year('tahun_arsip');

            $table->foreignId('backed_up_by')->constrained('users')->onDelete('cascade');

            $table->timestamp('backed_up_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_arsips');
    }
};

