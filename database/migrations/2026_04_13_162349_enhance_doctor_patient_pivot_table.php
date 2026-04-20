<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('doctor_patient', function (Blueprint $table) {
            $table->string('treatment_type')->nullable()->after('patient_id');
            $table->boolean('is_primary')->default(false)->after('treatment_type');
            $table->timestamp('assigned_at')->nullable()->after('is_primary');
        });
    }

    public function down(): void
    {
        Schema::table('doctor_patient', function (Blueprint $table) {
            $table->dropColumn(['treatment_type', 'is_primary', 'assigned_at']);
        });
    }
};
