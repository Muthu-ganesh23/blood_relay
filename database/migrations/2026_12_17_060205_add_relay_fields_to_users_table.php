<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('donor')->after('password'); // donor, hospital, pharmacy, admin
            $table->string('blood_group')->nullable()->after('role');
            $table->string('phone')->nullable()->after('blood_group');
            $table->decimal('latitude', 10, 7)->nullable()->after('phone');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->date('last_donated_at')->nullable()->after('longitude');
            $table->boolean('is_available')->default(true)->after('last_donated_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'blood_group',
                'phone',
                'latitude',
                'longitude',
                'last_donated_at',
                'is_available',
            ]);
        });
    }
};