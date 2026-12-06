<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('brand_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->string('action', 30)->default('save');
            $table->json('data');
            $table->string('actor_name')->nullable();
            $table->string('actor_role', 20)->nullable();
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['brand_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_versions');
    }
};
