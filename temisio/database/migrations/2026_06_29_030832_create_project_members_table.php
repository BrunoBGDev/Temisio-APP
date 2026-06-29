<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            /*
             |--------------------------------------------------------------------------
             | Papel dentro do Projeto
             |--------------------------------------------------------------------------
             */

            /*
                0 = Viewer
                1 = Member
                2 = Manager
                3 = Owner
            */

            $table->unsignedTinyInteger('role')
                ->default(1);

            /*
             |--------------------------------------------------------------------------
             | Status
             |--------------------------------------------------------------------------
             */

            /*
                0 = Invited
                1 = Active
                2 = Suspended
                3 = Removed
            */

            $table->unsignedTinyInteger('status')
                ->default(1);
            $table->timestamp('joined_at')
                ->useCurrent();
            $table->timestamp('last_access_at')
                ->nullable();
            $table->foreignId('invited_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
            $table->unique([
                'project_id',
                'user_id'
            ]);
            $table->index([
                'project_id',
                'role'
            ]);
            $table->index([
                'project_id',
                'status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_members');
    }
};
