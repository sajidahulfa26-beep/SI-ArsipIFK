<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsips', function (Blueprint $table) {
            $table->id();

            $table->string('nama_dokumen', 200);
            $table->string('program', 100)->nullable();
            $table->string('instansi_pemeriksa', 100)->nullable();

            $table->tinyInteger('bulan');
            $table->year('tahun');

            // program/instansi hanya diisi sesuai kebutuhan kategori
            // (nullable agar kategori lain tetap bisa menyimpan arsip)

            $table->string('file_path', 255)->nullable();
            $table->string('file_name', 255)->nullable();

            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('restrict');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsips');
    }
};

