<?php $__env->startSection('title', 'ورود به مدیریت سطوح دسترسی'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-b from-slate-100 via-slate-50 to-white flex items-center justify-center p-4">
    <div class="w-full max-w-md">

        <div class="text-center mb-7 space-y-3">
            <div class="w-14 h-14 rounded-3xl bg-slate-900 text-white flex items-center justify-center mx-auto shadow-lg shadow-slate-900/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-indigo-600">داشبورد مدیریت فروش</p>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1">ورود به سطوح دسترسی کارشناسان</h1>
                <p class="text-xs text-slate-500 mt-1">برای ویرایش، با حساب صاحب‌کار وارد شوید.</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-7">
            <?php if($errors->any()): ?>
                <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold px-4 py-3">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('access-levels.login.post')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1.5">نام کاربری</label>
                    <input type="text" name="username" value="<?php echo e(old('username')); ?>" required autofocus
                           dir="ltr"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:border-slate-900 focus:outline-none"
                           placeholder="sahebkar">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1.5">رمز عبور</label>
                    <input type="password" name="password" required dir="ltr"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:border-slate-900 focus:outline-none"
                           placeholder="••••••••">
                </div>

                <button type="submit"
                        class="w-full rounded-2xl bg-slate-900 text-white text-sm font-bold py-3 hover:bg-slate-800 active:scale-[.99] transition">
                    ورود به حساب
                </button>
            </form>

            <?php if(app()->environment('local')): ?>
                <div class="mt-5 rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-2">
                    <p class="text-[11px] font-bold text-slate-500">حساب‌های نمونه (فقط محیط توسعه):</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                        <div class="bg-white rounded-xl border border-amber-200/70 px-2.5 py-2">
                            <p class="font-bold text-amber-700">صاحب‌کار (ویرایش)</p>
                            <p class="text-slate-500 font-mono mt-0.5" dir="ltr">sahebkar / sahebkar123</p>
                        </div>
                        <div class="bg-white rounded-xl border border-slate-200 px-2.5 py-2">
                            <p class="font-bold text-indigo-700">کارشناس (فقط مشاهده)</p>
                            <p class="text-slate-500 font-mono mt-0.5" dir="ltr">karshenas1 / karshenas123</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                <a href="<?php echo e(route('access-levels.index')); ?>" class="font-semibold text-slate-500 hover:text-slate-900 transition">
                    بازگشت به جدول دسترسی‌ها
                </a>
                <a href="<?php echo e(route('brand-policies.index')); ?>" class="font-semibold text-slate-500 hover:text-slate-900 transition">
                    سیاست برندها
                </a>
            </div>
        </div>

        <p class="text-center text-[10px] text-slate-400 mt-5">
            ورود امن با Session • فقط صاحب‌کار اجازه‌ی ساخت و ویرایش سطح دسترسی را دارد
        </p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\access-levels\login.blade.php ENDPATH**/ ?>