<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_reminders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('task_id')
                ->constrained('tasks')
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('remind_at');

            $table->string('channel')->default('app');
            // app, email, whatsapp (futuro)

            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();

            $table->text('message')->nullable();

            $table->timestamps();

            $table->index(['task_id', 'remind_at']);
            $table->index(['is_sent']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_reminders');
    }
};
