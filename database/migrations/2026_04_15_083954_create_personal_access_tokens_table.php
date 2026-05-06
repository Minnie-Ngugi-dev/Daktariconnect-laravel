<?php
// FIX: Delete the duplicate migration file
// 2026_04_15_083954_create_personal_access_tokens_table.php
// Keep only this one (the later timestamp wins).
// If both exist, running migrations will throw "table already exists".
// Solution: delete the earlier file (083954) and keep this one only.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->morphs('tokenable');
                $table->string('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('personal_access_tokens');
    }
};