<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('renter_id')->constrained('users')->cascadeOnDelete();
            $table->string('firestore_path')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->string('last_message_preview', 240)->nullable();
            $table->unsignedInteger('owner_unread_count')->default(0);
            $table->unsignedInteger('renter_unread_count')->default(0);
            $table->timestamps();

            $table->unique(['property_id', 'renter_id']);
            $table->index(['owner_id', 'last_message_at']);
            $table->index(['renter_id', 'last_message_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
