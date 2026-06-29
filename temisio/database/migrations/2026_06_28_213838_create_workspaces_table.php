<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PostgreSQL
        DB::statement('CREATE EXTENSION IF NOT EXISTS pgcrypto');

        Schema::create('workspaces', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('owner_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('slug', 120)
                ->unique();
            $table->text('description')
                ->nullable();
            $table->string('color', 20)
                ->default('#f97316');
            $table->string('icon', 100)
                ->nullable();
            $table->jsonb('settings')
                ->nullable();
            $table->boolean('is_personal')
                ->default(false);
            $table->boolean('is_active')
                ->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index('owner_id');
            $table->index('slug');
            $table->index([
                'owner_id',
                'is_active'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workspaces');
    }
};
