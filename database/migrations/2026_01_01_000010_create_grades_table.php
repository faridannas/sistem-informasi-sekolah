<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_subject_id')->constrained()->onDelete('cascade');
            $table->string('semester')->default('ganjil');
            $table->float('daily_score')->nullable();    // Nilai harian rata-rata
            $table->float('midterm_score')->nullable();  // UTS
            $table->float('final_score')->nullable();    // UAS
            $table->float('final_grade')->nullable();    // Nilai akhir (dihitung otomatis)
            $table->string('predicate')->nullable();     // A, B, C, D
            $table->text('description')->nullable();     // Catatan guru
            $table->foreignId('inputted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['student_id', 'class_subject_id', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
