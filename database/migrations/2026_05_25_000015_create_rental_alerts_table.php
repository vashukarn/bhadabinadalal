<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('locality_slug', 60)->nullable();
            $table->string('locality_label', 120)->nullable();
            $table->unsignedInteger('max_rent_npr')->nullable();
            $table->unsignedSmallInteger('min_bedrooms')->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->string('status', 20)->default('active');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['locality_slug', 'status']);
            $table->index(['email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_alerts');
    }
};
