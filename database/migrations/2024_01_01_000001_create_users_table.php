<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('email', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->tinyInteger('umur')->unsigned()->nullable();
            $table->string('sumber_income', 150)->nullable();
            $table->text('alamat')->nullable();
            $table->text('motivasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
