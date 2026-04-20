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
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('visit_type', ['appointment', 'walk_in'])->default('appointment')->after('status');
            $table->timestamp('checked_in_at')->nullable()->after('visit_type');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['visit_type', 'checked_in_at']);
        });
    }
};
