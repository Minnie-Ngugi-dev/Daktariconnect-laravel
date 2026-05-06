<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('address');
            $table->string('county');
            $table->string('sub_county')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('specialty')->nullable();
            $table->json('services')->nullable();
            $table->enum('sha_status', ['active','suspended','revoked','pending'])->default('pending');
            $table->string('sha_code')->nullable()->unique();
            $table->date('sha_expiry_date')->nullable();
            $table->enum('level', ['1','2','3','4','5','6'])->default('3');
            $table->enum('type', ['public','private','mission','ngo'])->default('private');
            $table->enum('status', ['active','suspended','pending'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('logo')->nullable();
            $table->string('cover_image')->nullable();
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('total_ratings')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('hospitals'); }
};