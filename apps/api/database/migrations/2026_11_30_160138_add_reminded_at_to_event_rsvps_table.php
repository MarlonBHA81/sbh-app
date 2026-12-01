<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track when an attendee was sent their 24-hour event reminder, so the
     * scheduled `events:send-reminders` run sends it at most once.
     */
    public function up(): void
    {
        Schema::table('event_rsvps', function (Blueprint $table) {
            $table->timestamp('reminded_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('event_rsvps', function (Blueprint $table) {
            $table->dropColumn('reminded_at');
        });
    }
};
