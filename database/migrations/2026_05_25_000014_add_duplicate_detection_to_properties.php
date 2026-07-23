<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('geohash', 12)->nullable()->after('longitude');
            $table->index(['geohash', 'bedrooms']);
        });

        Schema::table('property_photos', function (Blueprint $table) {
            $table->char('phash', 16)->nullable()->after('alt');
            $table->index('phash');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropIndex(['geohash', 'bedrooms']);
            $table->dropColumn('geohash');
        });
        Schema::table('property_photos', function (Blueprint $table) {
            $table->dropIndex(['phash']);
            $table->dropColumn('phash');
        });
    }
};
