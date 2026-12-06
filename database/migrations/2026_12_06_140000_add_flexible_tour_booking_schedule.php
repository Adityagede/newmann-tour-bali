<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_booking_requests', function (Blueprint $table): void {
            $table->time('starting_time')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('tour_booking_requests')->whereNull('starting_time')->exists()) {
            throw new RuntimeException('Assign the pending pickup times before reverting flexible tour bookings.');
        }

        Schema::table('tour_booking_requests', function (Blueprint $table): void {
            $table->time('starting_time')->nullable(false)->change();
        });
    }
};
