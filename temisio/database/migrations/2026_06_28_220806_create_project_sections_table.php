<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_sections', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('color', 20)
                ->default('#f97316');
            $table->string('icon', 100)
                ->nullable();
            $table->unsignedInteger('sort_order')
                ->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->unique([
                'project_id',
                'name'
            ]);
            $table->index([
                'project_id',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_sections');
    }
};
