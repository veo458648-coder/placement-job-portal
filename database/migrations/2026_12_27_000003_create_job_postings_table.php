<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->enum('work_mode', ['remote', 'hybrid', 'onsite'])->default('remote');
            $table->enum('employment_type', ['internship', 'full_time', 'part_time', 'contract'])->default('internship');
            $table->string('apply_url')->nullable();
            $table->date('posted_date')->nullable()->index();
            $table->date('deadline')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
