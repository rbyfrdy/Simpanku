<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabungan', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50);
            $table->string('nama', 150)->comment('Nama/deskripsi transaksi');
            $table->decimal('jumlah', 15, 2)->default(0)->comment('Positif=masuk, Negatif=tarik');
            $table->enum('kategori', ['Gaji', 'Tabungan', 'Bonus', 'Lainnya', 'Penarikan'])->default('Lainnya');
            $table->date('tanggal');
            $table->foreignId('id_target')->nullable()->constrained('target_impian')->nullOnDelete();
            $table->enum('alokasi_bank', ['Cash', 'BCA', 'Mandiri', 'BRI', 'BNI', 'BSI', 'E-Wallet', 'Lainnya'])->default('Cash');
            $table->timestamps();

            $table->index('username');
            $table->foreign('username')
                  ->references('username')->on('users')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabungan');
    }
};
