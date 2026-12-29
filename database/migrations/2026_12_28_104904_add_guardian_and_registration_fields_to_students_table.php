<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'guardian_name')) {
                $table->string('guardian_name')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('students', 'guardian_phone')) {
                $table->string('guardian_phone')->nullable()->after('guardian_name');
            }
            if (!Schema::hasColumn('students', 'guardian_relationship')) {
                $table->string('guardian_relationship')->nullable()->after('guardian_phone');
            }
            if (!Schema::hasColumn('students', 'guardian_email')) {
                $table->string('guardian_email')->nullable()->after('guardian_relationship');
            }
            if (!Schema::hasColumn('students', 'pslc_number')) {
                $table->string('pslc_number')->nullable()->after('guardian_email');
            }
            if (!Schema::hasColumn('students', 'national_id')) {
                $table->string('national_id')->nullable()->after('pslc_number');
            }
            if (!Schema::hasColumn('students', 'academic_year')) {
                $table->string('academic_year')->nullable()->after('national_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'guardian_name', 'guardian_phone', 'guardian_relationship',
                'guardian_email', 'pslc_number', 'national_id', 'academic_year'
            ]);
        });
    }
};