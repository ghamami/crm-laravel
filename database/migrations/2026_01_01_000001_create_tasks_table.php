<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('size', ['large', 'medium', 'small'])->default('medium');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->boolean('is_done')->default(false);
            $table->json('subtasks')->nullable();
            $table->string('display_date', 30)->nullable();
            $table->string('updated_label', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
