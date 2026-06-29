<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('habits', function (Blueprint $table) {
            $table->uuid('uuid')
                ->unique()
                ->after('id');
            $table->string('icon', 100)
                ->nullable()
                ->after('title');

            $table->string('color', 20)
                ->default('#f97316')
                ->after('icon');
            $table->longText('notes')
                ->nullable()
                ->after('color');
            $table->unsignedInteger('target')
                ->default(1)
                ->after('frequency');
            $table->string('unit', 50)
                ->nullable()
                ->after('target');
            $table->time('reminder_time')
                ->nullable()
                ->after('unit');
            $table->unsignedTinyInteger('status')
                ->default(0)
                ->after('streak');
            $table->date('start_date')
                ->nullable()
                ->after('status');
            $table->timestamp('completed_at')
                ->nullable()
                ->after('start_date');
            $table->unsignedInteger('sort_order')
                ->default(0)
                ->after('completed_at');
            $table->softDeletes();
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'frequency']);
            $table->index(['sort_order']);
        });
        DB::statement("
            UPDATE habits
            SET uuid = gen_random_uuid()
            WHERE uuid IS NULL
        ");
    }

    public function down(): void
    {
        Schema::table('habits', function (Blueprint $table) {

            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['user_id', 'frequency']);
            $table->dropIndex(['sort_order']);

            $table->dropColumn([
                'uuid',
                'icon',
                'color',
                'notes',
                'target',
                'unit',
                'reminder_time',
                'status',
                'start_date',
                'completed_at',
                'sort_order',
                'deleted_at',
            ]);
        });
    }
};
