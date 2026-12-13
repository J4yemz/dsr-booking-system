<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cottages', function (Blueprint $table): void {
            $table->json('photos')->nullable()->after('amenities');
        });
    }

    public function down(): void
    {
        Schema::table('cottages', function (Blueprint $table): void {
            $table->dropColumn('photos');
        });
    }
};
