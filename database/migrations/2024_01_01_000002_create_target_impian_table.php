<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_impian', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50);
            $table->string('nama_target', 150);
            $table->decimal('jumlah_target', 15, 2)->default(0);
            $table->integer('jangka_waktu')->default(0)->comment('Dalam bulan');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('username');
            $table->foreign('username')
                  ->references('username')->on('users')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_impian');
    }
};
