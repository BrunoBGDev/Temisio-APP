<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            // UUID público
            $table->uuid('uuid')
                ->unique()
                ->after('id');

            // Subtarefas
            $table->foreignId('parent_task_id')
                ->nullable()
                ->after('category_id')
                ->constrained('tasks')
                ->nullOnDelete();

            // Alterações de colunas
            $table->longText('description')
                ->nullable()
                ->change();

            $table->unsignedTinyInteger('priority')
                ->default(1)
                ->change();

            // Controle de tempo
            $table->unsignedInteger('estimated_minutes')
                ->nullable()
                ->after('status');

            $table->unsignedInteger('actual_minutes')
                ->nullable()
                ->after('estimated_minutes');

            // Ordenação
            $table->unsignedInteger('position')
                ->default(0)
                ->after('actual_minutes');

            // Datas
            $table->timestamp('started_at')
                ->nullable()
                ->after('due_date');

            // Favoritos
            $table->boolean('is_favorite')
                ->default(false)
                ->after('completed_at');

            // Exclusão lógica
            $table->softDeletes();

            // Índices
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'priority']);
            $table->index(['user_id', 'due_date']);
            $table->index(['parent_task_id']);
            $table->index(['position']);
        });

        // Preenche UUID para registros existentes
        DB::statement('UPDATE tasks SET uuid = gen_random_uuid() WHERE uuid IS NULL');
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['user_id', 'priority']);
            $table->dropIndex(['user_id', 'due_date']);
            $table->dropIndex(['parent_task_id']);
            $table->dropIndex(['position']);

            $table->dropForeign(['parent_task_id']);

            $table->dropColumn([
                'uuid',
                'parent_task_id',
                'estimated_minutes',
                'actual_minutes',
                'position',
                'started_at',
                'is_favorite',
                'deleted_at',
            ]);
        });
    }
};
