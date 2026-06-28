<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Tabel Grup ────────────────────────────────────────────
        Schema::create('grup_tabungan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_grup', 10)->unique()->comment('Kode unik untuk join grup');
            $table->string('nama_grup', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('target_nominal', 15, 2)->default(0);
            $table->date('tanggal_target')->nullable()->comment('Deadline target');
            $table->string('dibuat_oleh', 50)->comment('Username pembuat');
            $table->enum('status', ['aktif', 'selesai', 'ditutup'])->default('aktif');
            $table->timestamps();

            $table->foreign('dibuat_oleh')
                  ->references('username')->on('users')
                  ->onDelete('cascade')->onUpdate('cascade');
        });

        // ── Tabel Anggota ─────────────────────────────────────────
        Schema::create('grup_anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grup_id')->constrained('grup_tabungan')->onDelete('cascade');
            $table->string('username', 50)->nullable()->comment('NULL jika anggota luar/non-user');
            $table->string('nama_tampilan', 100)->comment('Nama yang ditampilkan di grup');
            $table->enum('peran', ['ketua', 'anggota'])->default('anggota');
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();

            // Satu username hanya bisa join satu kali per grup
            $table->unique(['grup_id', 'username']);

            $table->foreign('username')
                  ->references('username')->on('users')
                  ->onDelete('set null')->onUpdate('cascade');
        });

        // ── Tabel Setoran ─────────────────────────────────────────
        Schema::create('grup_setoran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grup_id')->constrained('grup_tabungan')->onDelete('cascade');
            $table->foreignId('anggota_id')->constrained('grup_anggota')->onDelete('cascade');
            $table->string('nama_anggota', 100)->comment('Snapshot nama saat setor');
            $table->decimal('jumlah', 15, 2)->comment('Selalu positif');
            $table->string('keterangan', 200)->nullable();
            $table->date('tanggal');
            $table->timestamps();

            $table->index('grup_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grup_setoran');
        Schema::dropIfExists('grup_anggota');
        Schema::dropIfExists('grup_tabungan');
    }
};