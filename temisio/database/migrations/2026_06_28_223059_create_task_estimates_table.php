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
        Schema::create('task_estimates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');

            $table->integer('estimated_minutes')->nullable();
            $table->integer('estimated_hours')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('task_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_estimates');
    }
};
