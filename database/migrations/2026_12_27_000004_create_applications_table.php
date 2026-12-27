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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // RESTRICT protects application history: a posting cannot be
            // deleted while applications still reference it.
            $table->foreignId('job_posting_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['saved', 'applied', 'interviewing', 'offer', 'rejected', 'withdrawn'])
                ->default('applied')
                ->index();
            $table->date('applied_date')->nullable()->index();
            $table->text('cover_letter')->nullable();
            $table->string('resume_path')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // One application per user per posting: prevents duplicates.
            $table->unique(['user_id', 'job_posting_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
