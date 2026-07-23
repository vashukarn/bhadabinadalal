<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intake_captures', function (Blueprint $table) {
            $table->id();
            $table->text('payload_text');
            $table->string('source_url', 500)->nullable();
            $table->string('source_kind', 30)->nullable();
            $table->string('captured_by_email')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['processed_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intake_captures');
    }
};
