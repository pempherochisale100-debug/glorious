<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            // "draft" = editable, "submitted" = locked for the HoD
            $table->string('status')->default('draft')->after('points');
            $table->timestamp('submitted_at')->nullable()->after('status');
            // Optional audit: track corrections
            $table->boolean('was_corrected')->default(false)->after('submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn(['status', 'submitted_at', 'was_corrected']);
        });
    }
};
