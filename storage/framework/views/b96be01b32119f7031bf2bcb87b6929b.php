<?php $__env->startSection('title', $report->week_title); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto my-8 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-sm print:shadow-none print:border-0 print:my-0">
    <div class="flex items-center justify-between border-b-2 border-slate-900 pb-5 mb-6">
        <div>
            <p class="text-xs text-slate-500 font-semibold mb-1">گزارش رسمی پیشرفت پروژه • سیستم CRM</p>
            <h1 class="text-2xl font-extrabold text-slate-900"><?php echo e($report->week_title); ?></h1>
        </div>
        <div class="bg-slate-100 px-4 py-2 rounded-xl text-center">
            <p class="text-[11px] text-slate-500">تاریخ انتشار</p>
            <p class="text-sm font-bold text-slate-900"><?php echo e($report->report_date); ?></p>
        </div>
    </div>

    <div class="bg-slate-50 border border-slate-200 border-r-4 border-r-indigo-600 rounded-2xl p-5 mb-6">
        <p class="text-xs font-bold text-indigo-600 mb-2">خلاصه وضعیت هفته</p>
        <p class="text-sm text-slate-700 leading-8"><?php echo e($report->summary); ?></p>
    </div>

    <?php if(!empty($report->content)): ?>
        <div class="report-rich mb-8">
            <?php echo $report->content; ?>

        </div>
    <?php endif; ?>

    <?php if(!empty($report->highlights)): ?>
        <div class="space-y-3 mb-8">
            <h2 class="text-xs font-bold text-slate-500">مهم‌ترین دستاوردها و کارهای انجام‌شده</h2>
            <?php $__currentLoopData = $report->highlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-start gap-2.5 bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800">
                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                    <span><?php echo e($item); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="pt-4 border-t border-slate-200 flex items-center justify-between text-xs text-slate-400">
        <span>داشبورد هوشمند پیگیری پروژه</span>
        <span>میانگین پیشرفت کل تسک‌های فعال: <?php echo e($overallProgress); ?>٪</span>
    </div>

    <div class="mt-6 flex justify-end gap-2 print:hidden">
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800">چاپ / ذخیره PDF</button>
    </div>
</div>
<script>window.addEventListener('load', () => window.print());</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\reports\print.blade.php ENDPATH**/ ?>