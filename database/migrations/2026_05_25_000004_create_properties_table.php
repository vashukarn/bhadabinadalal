<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('property_type', 30);
            $table->string('listing_type', 20)->default('rent');
            $table->unsignedInteger('rent_npr');
            $table->unsignedInteger('deposit_npr')->nullable();
            $table->unsignedSmallInteger('bedrooms');
            $table->unsignedSmallInteger('bathrooms');
            $table->unsignedSmallInteger('parking_count')->default(0);
            $table->unsignedInteger('area_sqft')->nullable();
            $table->string('furnishing', 30)->default('unfurnished');
            $table->string('available_for', 30)->default('family');
            $table->date('available_from')->nullable();
            $table->string('address_line');
            $table->string('locality');
            $table->string('city')->default('Kathmandu');
            $table->string('district')->default('Kathmandu');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('view_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['city', 'locality']);
            $table->index(['rent_npr']);
            $table->index(['property_type']);
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
