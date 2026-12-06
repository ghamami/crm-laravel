<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customer_issues', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('phone', 30)->nullable();
            $table->text('issue');
            $table->enum('severity', ['high', 'normal'])->default('normal');
            $table->boolean('is_resolved')->default(false);
            $table->string('display_date', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_issues');
    }
};
