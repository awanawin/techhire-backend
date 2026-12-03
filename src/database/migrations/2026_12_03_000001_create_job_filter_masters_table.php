<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provinces', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code', 10)->nullable()->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('is_active');
        });

        Schema::create('job_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('is_active');
        });

        Schema::table('pekerjaan', function (Blueprint $table) {
            $table->foreignId('province_id')->nullable()->after('location')->constrained('provinces')->nullOnDelete();
            $table->foreignId('job_type_id')->nullable()->after('job_type')->constrained('job_types')->nullOnDelete();
            $table->index(['province_id', 'status']);
            $table->index(['job_type_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('pekerjaan', function (Blueprint $table) {
            $table->dropForeign(['province_id']);
            $table->dropForeign(['job_type_id']);
            $table->dropIndex(['province_id', 'status']);
            $table->dropIndex(['job_type_id', 'status']);
            $table->dropColumn(['province_id', 'job_type_id']);
        });

        Schema::dropIfExists('job_types');
        Schema::dropIfExists('provinces');
    }
};
