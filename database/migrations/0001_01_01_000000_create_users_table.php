<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['patient','hospital_admin','system_admin'])->default('patient');
            $table->string('phone', 20)->nullable();
            $table->string('national_id', 20)->nullable();
            $table->enum('status', ['active','suspended','pending'])->default('active');
            $table->string('avatar')->nullable();
            $table->string('sha_status')->nullable();
            $table->timestamp('last_login_at')->nullable(); // FIX: was missing
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};