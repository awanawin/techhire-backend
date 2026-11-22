
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pekerjaan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('recruiter_id')
                ->constrained('recruiter_profiles')
                ->restrictOnDelete();

            $table->enum('status', [
                'DRAFT',
                'PUBLISHED',
                'WITHDRAWN',
            ])->default('DRAFT');

            $table->enum('withdrawn_by', [
                'RECRUITER',
                'ADMIN',
            ])->nullable();

            $table->string('title')->nullable();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->longText('description')->nullable();
            $table->longText('requirements')->nullable();
            $table->longText('responsibilities')->nullable();

            $table->decimal('salary_min', 15, 2)->nullable();
            $table->decimal('salary_max', 15, 2)->nullable();

            $table->string('location')->nullable();
            $table->string('job_type')->nullable();
            $table->string('experience_level')->nullable();
            $table->date('deadline')->nullable();

            $table->timestamps();

            $table->index(['status', 'deadline']);
            $table->index(['category_id', 'status']);
            $table->index('recruiter_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pekerjaan');
    }
};
