<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('goals', function (Blueprint $table) {
            $table->uuid('uuid')
                ->unique()
                ->after('id');
            $table->longText('description')
                ->nullable()
                ->change();

            $table->string('icon', 100)
                ->nullable()
                ->after('description');

            $table->string('color', 20)
                ->default('#f97316')
                ->after('icon');
            $table->unsignedTinyInteger('type')
                ->default(0)
                ->after('color');

            $table->string('unit', 50)
                ->nullable()
                ->after('type');
            $table->unsignedTinyInteger('status')
                ->default(0)
                ->after('current_value');
            $table->date('start_date')
                ->nullable()
                ->after('status');

            $table->timestamp('completed_at')
                ->nullable()
                ->after('target_date');
            $table->softDeletes();
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'target_date']);
            $table->index(['type']);
        });

        DB::statement("
            UPDATE goals
            SET uuid = gen_random_uuid()
            WHERE uuid IS NULL
        ");
    }

    public function down(): void
    {
        Schema::table('goals', function (Blueprint $table) {

            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['user_id', 'target_date']);
            $table->dropIndex(['type']);

            $table->dropColumn([
                'uuid',
                'icon',
                'color',
                'type',
                'unit',
                'status',
                'start_date',
                'completed_at',
                'deleted_at',
            ]);
        });
    }
};
