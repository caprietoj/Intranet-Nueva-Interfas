<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'google_access_token')) {
                $table->text('google_access_token')->nullable()->after('google_id');
            }
            if (! Schema::hasColumn('users', 'google_refresh_token')) {
                $table->text('google_refresh_token')->nullable()->after('google_access_token');
            }
            if (! Schema::hasColumn('users', 'google_token_expires_at')) {
                $table->timestamp('google_token_expires_at')->nullable()->after('google_refresh_token');
            }
        });

        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'google_event_ids')) {
                $table->json('google_event_ids')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('events', 'google_calendar_synced_at')) {
                $table->timestamp('google_calendar_synced_at')->nullable()->after('google_event_ids');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_access_token', 'google_refresh_token', 'google_token_expires_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['google_event_ids', 'google_calendar_synced_at']);
        });
    }
};
