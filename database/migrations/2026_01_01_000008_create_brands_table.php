<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('org_code', 50)->unique();
            $table->longText('logo')->nullable();
            $table->enum('payment_type', ['cash', 'cheque', 'both'])->default('both');
            $table->decimal('cash_discount', 5, 2)->default(0);
            $table->decimal('cheque_discount', 5, 2)->default(0);
            $table->decimal('price_change_percent', 6, 2)->default(0);
            $table->decimal('special_discount', 5, 2)->default(0);
            $table->json('monthly_terms')->nullable();
            $table->json('cheque_terms')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('current_version')->default(1);
            $table->timestamps();

            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
