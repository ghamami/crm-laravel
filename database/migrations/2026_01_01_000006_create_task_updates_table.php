<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('task_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->string('type', 40);
            $table->string('label');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['task_id', 'created_at']);
        });

        // برای تسک‌های موجود، حداقل یک رکورد تاریخچه بسازیم تا «آخرین آپدیت» خالی نماند
        DB::table('tasks')->orderBy('id')->get()->each(function ($task) {
            $createdAt = $task->created_at ?? now();
            $updatedAt = $task->updated_at ?? $createdAt;

            $rows = [[
                'task_id' => $task->id,
                'type' => 'created',
                'label' => 'تسک ایجاد شد',
                'meta' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]];

            if ((string) $updatedAt !== (string) $createdAt) {
                $rows[] = [
                    'task_id' => $task->id,
                    'type' => 'updated',
                    'label' => 'آخرین تغییر ثبت‌شده',
                    'meta' => null,
                    'created_at' => $updatedAt,
                    'updated_at' => $updatedAt,
                ];
            }

            DB::table('task_updates')->insert($rows);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_updates');
    }
};
