<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->uuid('uuid')
                ->unique()
                ->after('id');

            $table->longText('description')
                ->nullable()
                ->change();

            $table->string('color', 20)
                ->default('#f97316')
                ->after('description');

            $table->string('timezone')
                ->default(config('app.timezone'))
                ->after('location');

            $table->unsignedTinyInteger('status')
                ->default(0)
                ->after('all_day');

            $table->unsignedTinyInteger('visibility')
                ->default(0)
                ->after('status');

            $table->boolean('is_recurring')
                ->default(false)
                ->after('visibility');

            $table->text('recurrence_rule')
                ->nullable()
                ->after('is_recurring');

            $table->softDeletes();

            $table->index(['user_id', 'start_date']);
            $table->index(['user_id', 'end_date']);
            $table->index(['user_id', 'status']);
            $table->index(['is_recurring']);
        });

        DB::statement("
            UPDATE events
            SET uuid = gen_random_uuid()
            WHERE uuid IS NULL
        ");
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {

            $table->dropIndex(['user_id', 'start_date']);
            $table->dropIndex(['user_id', 'end_date']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['is_recurring']);

            $table->dropColumn([
                'uuid',
                'color',
                'timezone',
                'status',
                'visibility',
                'is_recurring',
                'recurrence_rule',
                'deleted_at',
            ]);
        });
    }
};
