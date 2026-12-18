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
    Schema::table('blood_requests', function (Blueprint $table) {
        if (!Schema::hasColumn('blood_requests', 'donor_id')) {
            $table->foreignId('donor_id')->nullable()->constrained('users')->nullOnDelete();
        }
        if (!Schema::hasColumn('blood_requests', 'relay_code')) {
            $table->string('relay_code')->nullable();
        }
    });
} 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blood_requests', function (Blueprint $table) {
            //
        });
    }
};
