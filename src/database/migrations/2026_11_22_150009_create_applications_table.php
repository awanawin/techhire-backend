
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_id')
                ->constrained('pekerjaan')
                ->restrictOnDelete();

            $table->foreignId('applicant_id')
                ->constrained('applicant_profiles')
                ->restrictOnDelete();

            $table->enum('status', [
                'PENDING',
                'REVIEWED',
                'SHORTLISTED',
                'ACCEPTED',
                'REJECTED',
            ])->default('PENDING');

            $table->unsignedTinyInteger('match_score')->default(0);

            $table->text('cover_letter')->nullable();
            $table->string('portfolio_url')->nullable();

            // Snapshot skill saat lamaran dikirim.
            $table->json('matched_skills')->nullable();
            $table->json('missing_skills')->nullable();

            $table->timestamp('submitted_at')->useCurrent();

            $table->timestamps();

            $table->unique(['job_id', 'applicant_id']);

            $table->index(
                ['job_id', 'match_score', 'submitted_at', 'id'],
                'applications_screening_index'
            );

            $table->index(['applicant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
