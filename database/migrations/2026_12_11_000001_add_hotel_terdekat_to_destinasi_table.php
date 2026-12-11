<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('destinasi') && !Schema::hasColumn('destinasi', 'hotel_terdekat')) {
            Schema::table('destinasi', function (Blueprint $table) {
                $table->json('hotel_terdekat')->nullable()->after('fasilitas');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('destinasi') && Schema::hasColumn('destinasi', 'hotel_terdekat')) {
            Schema::table('destinasi', function (Blueprint $table) {
                $table->dropColumn('hotel_terdekat');
            });
        }
    }
};
