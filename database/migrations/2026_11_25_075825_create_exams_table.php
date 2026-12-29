<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., End of Term 1
            $table->string('type'); // mid_term, mock, end_term
            $table->string('academic_year'); // e.g., 2025/2026
            $table->string('status')->default('draft'); // draft, reviewed, published
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};