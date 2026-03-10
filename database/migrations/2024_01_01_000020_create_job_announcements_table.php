<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_requirement_id')->constrained('job_requirements')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->date('deadline');
            $table->enum('status', ['draft', 'pending_approval', 'published', 'closed'])->default('draft');
            $table->foreignId('published_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_announcements');
    }
};
