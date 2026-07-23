<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->boolean('posted_on_behalf')->default(false)->after('is_featured');
            $table->string('original_phone', 20)->nullable()->after('posted_on_behalf');
            $table->timestamp('claimed_at')->nullable()->after('original_phone');

            $table->index(['posted_on_behalf', 'claimed_at']);
            $table->index('original_phone');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropIndex(['posted_on_behalf', 'claimed_at']);
            $table->dropIndex(['original_phone']);
            $table->dropColumn(['posted_on_behalf', 'original_phone', 'claimed_at']);
        });
    }
};
