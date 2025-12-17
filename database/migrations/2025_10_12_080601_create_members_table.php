<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Nama Member (Member Info)
            $table->string('email')->nullable();// Email (Buat pencarian)
            $table->string('phone');            // Kontak
            $table->integer('points')->default(0); // Kolom POINT (Sesuai Gambar)
            $table->enum('status', ['Active', 'Inactive'])->default('Active'); // Status
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};