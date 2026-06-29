<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('project_section_id')
                ->nullable()
                ->constrained('project_sections')
                ->nullOnDelete();
            $table->foreignId('task_category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignId('parent_task_id')
                ->nullable()
                ->constrained('tasks')
                ->cascadeOnDelete();
            $table->string('title', 255);
            $table->longText('description')
                ->nullable();
            $table->unsignedInteger('sort_order')
                ->default(0);
            $table->unsignedTinyInteger('status')
                ->default(0);
            $table->unsignedTinyInteger('priority')
                ->default(2);
            $table->timestamp('start_date')
                ->nullable();
            $table->timestamp('due_date')
                ->nullable();
            $table->timestamp('completed_at')
                ->nullable();
            $table->timestamp('archived_at')
                ->nullable();
            $table->boolean('is_recurring')
                ->default(false);
            $table->string('recurrence_rule')
                ->nullable();
            $table->timestamp('next_occurrence')
                ->nullable();
            $table->boolean('is_favorite')
                ->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['project_id', 'status']);
            $table->index(['project_id', 'priority']);
            $table->index(['project_id', 'due_date']);
            $table->index(['project_section_id']);
            $table->index(['parent_task_id']);
            $table->index(['sort_order']);
            $table->index(['completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
