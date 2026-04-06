<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('language', 5)->default('en');
            $table->enum('status', ['draft', 'processing', 'completed', 'failed'])->default('draft');
            $table->string('video_path')->nullable();
            $table->string('video_original_name')->nullable();
            $table->bigInteger('video_size')->default(0);
            $table->float('video_duration')->default(0); // in seconds
            $table->integer('frame_count')->default(0);
            $table->text('processing_error')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
