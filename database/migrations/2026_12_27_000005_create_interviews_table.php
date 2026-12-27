<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            // CASCADE: interviews belong to an application, so deleting the
            // application removes its interviews (no orphaned records).
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->dateTime('scheduled_at')->index();
            $table->enum('type', ['phone', 'video', 'onsite', 'technical', 'hr'])->default('video');
            $table->string('interviewer_name')->nullable();
            $table->string('location_or_link')->nullable();
            $table->enum('outcome', ['pending', 'passed', 'failed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
