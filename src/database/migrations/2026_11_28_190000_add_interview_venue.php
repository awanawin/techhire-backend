<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_invitations', function (Blueprint $table) {
            $table->string('location')->nullable();
            $table->string('meeting_url', 2048)->nullable();
            // Legacy invitations remain in application timezone; new invitations explicitly store UTC.
            $table->string('timezone')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('interview_invitations', fn (Blueprint $table) => $table->dropColumn(['location', 'meeting_url', 'timezone']));
    }
};
