<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('experts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile', 30);
            $table->string('username')->unique();
            $table->string('password');
            $table->string('position')->nullable();
            $table->enum('role', ['owner', 'expert'])->default('expert');
            $table->foreignId('access_level_id')->nullable()->constrained('access_levels')->restrictOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();

            $table->index(['role', 'is_active']);
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experts');
    }
};
