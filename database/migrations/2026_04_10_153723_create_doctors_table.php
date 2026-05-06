<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone',20)->nullable();
            $table->string('specialty');
            $table->string('qualification')->nullable();
            $table->text('bio')->nullable();
            $table->string('avatar')->nullable();
            $table->json('schedule_days')->nullable();
            $table->time('schedule_start')->default('08:00:00');
            $table->time('schedule_end')->default('17:00:00');
            $table->integer('slot_duration_minutes')->default(30);
            $table->decimal('consultation_fee',10,2)->default(0.00);
            $table->enum('status',['active','inactive','on_leave'])->default('active');
            $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('doctors'); }
};