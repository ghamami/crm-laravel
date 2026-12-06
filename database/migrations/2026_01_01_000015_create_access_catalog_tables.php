<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('access_groups', function (Blueprint $table) {
            $table->id();
            $table->string('key', 60)->unique();
            $table->string('label');
            $table->string('icon', 24)->nullable();
            $table->string('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('access_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('access_group_id')->constrained('access_groups')->cascadeOnDelete();
            $table->string('key', 80)->unique();
            $table->string('label');
            $table->string('description')->nullable();
            $table->boolean('owner_only')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['access_group_id', 'sort_order']);
        });

        Schema::create('access_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('access_module_id')->constrained('access_modules')->cascadeOnDelete();
            $table->string('key', 60);
            $table->string('label');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['access_module_id', 'key']);
            $table->index(['access_module_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_actions');
        Schema::dropIfExists('access_modules');
        Schema::dropIfExists('access_groups');
    }
};
