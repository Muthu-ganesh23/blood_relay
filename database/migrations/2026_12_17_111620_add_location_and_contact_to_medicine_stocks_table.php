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
    Schema::table('medicine_stocks', function (Blueprint $table) {
        $table->string('location')->nullable()->after('pharmacy_id');
        $table->string('contact_phone', 20)->nullable()->after('location');
    });
}

public function down(): void
{
    Schema::table('medicine_stocks', function (Blueprint $table) {
        $table->dropColumn(['location', 'contact_phone']);
    });
}
};
