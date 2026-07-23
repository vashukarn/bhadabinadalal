<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('renter_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('proposed_rent_npr');
            $table->date('proposed_move_in')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('pending');
            $table->unsignedInteger('counter_amount')->nullable();
            $table->text('counter_message')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['property_id', 'status']);
            $table->index(['renter_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
