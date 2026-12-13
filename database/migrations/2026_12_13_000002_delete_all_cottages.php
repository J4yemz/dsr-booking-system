<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Delete every cottage; foreign-key cascades also remove related bookings and blocked dates.
     */
    public function up(): void
    {
        DB::table('cottages')->delete();
    }

    /**
     * The deleted cottage and related records cannot be restored automatically.
     */
    public function down(): void {}
};
