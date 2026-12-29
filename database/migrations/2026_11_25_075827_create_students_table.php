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
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Links to Login
            $table->string('admission_number')->unique(); // e.g., MUBAS/2026/001
            $table->foreignId('class_id')->nullable()->constrained()->onDelete('set null');
            $table->string('parent_name');
            $table->string('parent_phone');
            $table->decimal('fee_balance', 10, 2)->default(0.00); // The Director's gatekeeper
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};