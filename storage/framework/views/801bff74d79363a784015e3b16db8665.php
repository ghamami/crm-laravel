<?php $__env->startSection('title', 'ورود برای ویرایش سیاست برند'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-b from-slate-100 via-slate-50 to-white flex items-center justify-center p-4">
    <div class="w-full max-w-md">

        <div class="text-center mb-7 space-y-3">
            <div class="w-14 h-14 rounded-3xl bg-slate-900 text-white flex items-center justify-center mx-auto shadow-lg shadow-slate-900/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-indigo-600">داشبورد مدیریت فروش</p>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1">ورود به سیاست برندها</h1>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">

            <?php if(session('error')): ?>
                <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold px-4 py-3">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <p class="text-xs text-slate-500 leading-relaxed">
                مشاهده‌ی صفحه برای همه آزاد است. برای <strong class="text-slate-700">ویرایش، ذخیره، کپی و بازگشت نسخه</strong>
                باید با نقش <strong class="text-slate-700">مدیر</strong> یا <strong class="text-slate-700">برنامه‌نویس</strong> وارد شوید.
                نقش کارشناس فقط اجازه مشاهده دارد.
            </p>

            <form method="POST" action="<?php echo e(route('brand-policies.login.post')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div class="space-y-1.5">
                    <label for="username" class="block text-xs font-semibold text-slate-600">نام کاربری</label>
                    <input id="username" name="username" type="text" value="<?php echo e(old('username')); ?>" autocomplete="username" autofocus
                           class="w-full rounded-2xl border px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/10 <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-300 bg-rose-50/40 <?php else: ?> border-slate-200 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="مثلاً modir">
                    <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-[11px] font-semibold text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-semibold text-slate-600">رمز عبور</label>
                    <input id="password" name="password" type="password" autocomplete="current-password"
                           class="w-full rounded-2xl border px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/10 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-rose-300 bg-rose-50/40 <?php else: ?> border-slate-200 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="••••••••">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-[11px] font-semibold text-rose-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-2xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 active:scale-[0.99] transition">
                    ورود به حساب
                </button>
            </form>

            <?php if(app()->environment('local')): ?>
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-2">
                    <p class="text-[11px] font-bold text-slate-500">حساب‌های نمونه (فقط محیط توسعه):</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">
                        <div class="bg-white rounded-xl border border-slate-200 px-2.5 py-2">
                            <p class="font-bold text-indigo-700">مدیر</p>
                            <p class="text-slate-500 font-mono mt-0.5" dir="ltr">modir / modir123</p>
                        </div>
                        <div class="bg-white rounded-xl border border-slate-200 px-2.5 py-2">
                            <p class="font-bold text-violet-700">برنامه‌نویس</p>
                            <p class="text-slate-500 font-mono mt-0.5" dir="ltr">sabekar / sabekar123</p>
                        </div>
                        <div class="bg-white rounded-xl border border-slate-200 px-2.5 py-2">
                            <p class="font-bold text-slate-700">کارشناس</p>
                            <p class="text-slate-500 font-mono mt-0.5" dir="ltr">karshenas / karshenas123</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="pt-1 text-center">
                <a href="<?php echo e(route('brand-policies.index')); ?>" class="text-xs font-semibold text-slate-500 hover:text-slate-900 transition">
                    بازگشت به صفحه سیاست برندها (فقط خواندنی)
                </a>
            </div>
        </div>

        <p class="text-center text-[10px] text-slate-400 mt-5">ورود امن با Session • دسترسی نقش‌ها هم در رابط کاربری و هم در سرور کنترل می‌شود</p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\brand-policies\login.blade.php ENDPATH**/ ?>