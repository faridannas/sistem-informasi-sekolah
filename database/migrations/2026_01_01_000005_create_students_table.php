<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('academic_year_id')->nullable()->constrained()->onDelete('set null');
            $table->string('nis')->unique(); // Nomor Induk Siswa
            $table->string('nisn')->unique()->nullable(); // Nomor Induk Siswa Nasional
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->string('gender'); // L / P
            $table->string('religion')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->enum('status', ['aktif', 'lulus', 'keluar', 'pindah', 'non-aktif'])->default('aktif');
            $table->year('entry_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
