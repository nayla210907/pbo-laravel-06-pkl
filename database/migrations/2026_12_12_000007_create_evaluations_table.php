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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')
                ->constrained('registrations')
                ->restrictOnDelete();
            $table->foreignId('mentor_id')
                ->nullable()
                ->constrained('mentors')
                ->nullOnDelete();
            $table->foreignId('evaluator_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->enum('evaluator_type', ['academic', 'company']);
            $table->decimal('discipline_score', 5, 2);
            $table->decimal('technical_score', 5, 2);
            $table->decimal('communication_score', 5, 2);
            $table->decimal('report_score', 5, 2)->default(0);
            $table->decimal('final_component_score', 5, 2);
            $table->text('notes')->nullable();
            $table->timestamp('evaluated_at');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['registration_id', 'evaluator_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
