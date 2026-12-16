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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code', 30)->unique();
            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();
            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete();
            $table->foreignId('academic_mentor_id')
                ->nullable()
                ->constrained('mentors')
                ->nullOnDelete();
            $table->foreignId('company_mentor_id')
                ->nullable()
                ->constrained('mentors')
                ->nullOnDelete();
            $table->string('title', 200);
            $table->text('proposal_summary')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('target_logbook_count')->default(20);
            $table->string('document_path', 255);
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])
                ->default('pending')
                ->index();
            $table->text('admin_notes')->nullable();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['student_id', 'status']);
            $table->index(['company_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
