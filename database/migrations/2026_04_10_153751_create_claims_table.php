<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->string('claim_ref')->unique();
            $table->string('icd10_code')->nullable();
            $table->string('icd10_description')->nullable();
            $table->text('treatment_notes')->nullable();
            $table->decimal('amount_claimed',10,2)->default(0.00);
            $table->decimal('amount_approved',10,2)->nullable();
            $table->decimal('amount_paid',10,2)->nullable();
            $table->enum('status',['draft','submitted','under_review','approved','paid','rejected','disputed'])->default('draft');
            $table->string('sha_reference')->nullable();
            $table->string('evidence_path')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('claims'); }
};