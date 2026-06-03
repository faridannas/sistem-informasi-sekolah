<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nip')->unique()->nullable();
            $table->string('full_name');
            $table->string('gender')->nullable(); // L / P
            $table->date('birth_date')->nullable();
            $table->string('specialization')->nullable(); // Mata pelajaran utama
            $table->string('education')->nullable(); // S1, S2, dst
            $table->string('address')->nullable();
            $table->enum('status', ['aktif', 'non-aktif', 'pensiun'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
