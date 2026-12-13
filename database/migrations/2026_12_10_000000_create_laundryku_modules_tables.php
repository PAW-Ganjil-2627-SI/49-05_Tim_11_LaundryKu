<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('biodata', function (Blueprint $table) {
            $table->id('no');
            $table->string('nama', 100);
            $table->string('no_telepon', 20);
            $table->string('alamat', 255);
            $table->string('catatan_khusus', 255)->default('-');
        });

        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('merek');
            $table->string('kapasitas');
            $table->string('status_operasional');
            $table->timestamps();
        });

        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('kategori');
            $table->text('deskripsi');
            $table->string('status')->default('Pending');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
        Schema::dropIfExists('inventaris');
        Schema::dropIfExists('biodata');
    }
};
