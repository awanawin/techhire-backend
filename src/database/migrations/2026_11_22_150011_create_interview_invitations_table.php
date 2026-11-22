
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_invitations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();

            $table->dateTime('scheduled_at');
            $table->text('note')->nullable();

            $table->enum('status', [
                'SENT',
                'CONFIRMED',
                'DECLINED',
            ])->default('SENT');

            $table->timestamp('responded_at')->nullable();

            $table->timestamps();

            $table->index(['application_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_invitations');
    }
};
