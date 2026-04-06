<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->integer('order')->default(0);
            $table->string('title');
            $table->text('description');
            $table->text('notes')->nullable();
            $table->string('screenshot_path')->nullable();
            $table->string('screenshot_thumbnail_path')->nullable();
            $table->float('timestamp_start')->nullable(); // seconds in video
            $table->float('timestamp_end')->nullable();
            $table->json('ai_metadata')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_steps');
    }
};
