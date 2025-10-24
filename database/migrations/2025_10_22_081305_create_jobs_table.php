<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('deskripsi')->nullable();
            $table->unsignedBigInteger('min_gaji')->nullable();
            $table->unsignedBigInteger('max_gaji')->nullable();
            $table->foreignId('job_category_id')->nullable()->constrained('job_categories')->nullOnDelete();
            $table->enum('periode_gaji', ['per_bulan', 'per_minggu', 'per_hari'])->default('per_bulan');
            $table->boolean('tampilkan_gaji')->default(true);
            $table->enum('tipe', ['full_time', 'part_time', 'contract', 'internship', 'freelance'])->default('full_time');
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft')->index();
            $table->timestamp('expired_at')->nullable()->index();
            $table->timestamps();

            $table->index(['status', 'expired_at']);
            $table->index(['company_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
