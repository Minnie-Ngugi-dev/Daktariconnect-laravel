<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status',['pending','confirmed','checked_in','in_progress','completed','cancelled','no_show'])->default('pending');
            $table->enum('payment_status',['unpaid','pending','paid','refunded','waived'])->default('unpaid');
            $table->decimal('amount_due',10,2)->default(0.00);
            $table->integer('queue_position')->nullable();
            $table->enum('sha_covered',['yes','no','partial'])->default('no');
            $table->string('appointment_ref')->unique();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['appointment_date','doctor_id']);
            $table->index(['user_id','status']);
        });
    }
    public function down(): void { Schema::dropIfExists('appointments'); }
};