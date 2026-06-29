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
            $table->uuid('uuid')->unique();
            $table->foreignId('workspace_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('parent_project_id')
                ->nullable()
                ->constrained('projects')
                ->nullOnDelete();
            $table->string('name', 120);
            $table->string('slug', 150);
            $table->text('description')
                ->nullable();
            $table->string('icon', 100)
                ->nullable();
            $table->string('color', 20)
                ->default('#f97316');
            $table->string('cover_image')
                ->nullable();
            $table->unsignedInteger('position')
                ->default(0);
            $table->unsignedTinyInteger('status')
                ->default(0);
            $table->boolean('is_favorite')
                ->default(false);
            $table->jsonb('settings')
                ->nullable();
            $table->timestamp('starts_at')
                ->nullable();
            $table->timestamp('ends_at')
                ->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['workspace_id', 'slug']);
            $table->index(['workspace_id', 'status']);
            $table->index(['workspace_id', 'position']);
            $table->index(['workspace_id', 'is_favorite']);
            $table->index(['parent_project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
