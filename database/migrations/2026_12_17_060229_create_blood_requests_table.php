<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // requester (hospital/user)
            $table->string('patient_name');
            $table->string('blood_group');
            $table->unsignedInteger('units_needed')->default(1);
            $table->string('hospital_name');
            $table->string('contact_phone');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('urgency', ['normal', 'urgent', 'critical'])->default('urgent');
            $table->enum('status', ['open', 'matched', 'fulfilled', 'cancelled'])->default('open');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};