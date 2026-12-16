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
        Schema::create('evaluation_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')
                ->constrained('evaluations')
                ->restrictOnDelete();
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->decimal('discipline_score', 5, 2);
            $table->decimal('technical_score', 5, 2);
            $table->decimal('communication_score', 5, 2);
            $table->decimal('report_score', 5, 2);
            $table->decimal('final_component_score', 5, 2);
            $table->json('previous_scores')->nullable();
            $table->text('notes')->nullable();
            $table->enum('action', ['created', 'updated']);
            $table->timestamp('recorded_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_histories');
    }
};
