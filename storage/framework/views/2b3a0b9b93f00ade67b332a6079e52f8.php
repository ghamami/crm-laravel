<?php $__env->startSection('title', 'سطوح دسترسی کارشناسان | CRM'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="accessControlApp(<?php echo e(\Illuminate\Support\Js::from([
        'canManage' => $canManage,
        'actor' => $actor,
        'today' => $today,
        'catalog' => $catalog,
        'roles' => $roles,
    ])); ?>)"
     x-cloak @keydown.escape.window="onEscape()" class="min-h-screen flex flex-col bg-slate-50">

    <!-- ================= هدر ================= -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 sm:h-20 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-sm shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">سطوح دسترسی کارشناسان</h1>
                        <div class="flex items-center gap-1.5 text-[11px] text-slate-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span x-text="faNum(expertCount) + ' کارشناس'"></span>
                            <span class="text-slate-300">•</span>
                            <span x-text="faNum(levels.length) + ' سطح دسترسی'"></span>
                            <span class="text-slate-300">•</span>
                            <span x-text="faNum(today)"></span>
                        </div>
                    </div>
                </div>

                <nav class="hidden lg:flex items-center gap-1 bg-slate-100/90 p-1 rounded-2xl border border-slate-200/70">
                    <button type="button" @click="setTab('experts')"
                            :class="tab === 'experts' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">
                        کارشناسان
                        <span class="mr-1 text-[10px] text-slate-400" x-text="faNum(experts.length)"></span>
                    </button>
                    <button type="button" @click="setTab('levels')"
                            :class="tab === 'levels' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">
                        سطوح دسترسی
                        <span class="mr-1 text-[10px] text-slate-400" x-text="faNum(levels.length)"></span>
                    </button>
                    <button type="button" @click="setTab('catalog')"
                            :class="tab === 'catalog' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">
                        ساختار دسترسی
                        <span class="mr-1 text-[10px] text-slate-400" x-text="faNum(catalogStats.modules || 0)"></span>
                    </button>
                    <button type="button" x-show="canSeeLogs" @click="setTab('logs')"
                            :class="tab === 'logs' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">
                        لاگ تغییرات
                        <span class="mr-1 text-[10px] text-slate-400" x-text="faNum(logs.length)"></span>
                    </button>
                </nav>

                <div class="flex items-center gap-2 shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl border text-[11px] font-semibold"
                          :class="roleClass(actor.role)">
                        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                        <span x-text="actor.name"></span>
                        <span class="opacity-60">|</span>
                        <span x-text="actor.roleLabel"></span>
                    </span>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-[11px] font-bold border"
                          :class="canManage ? 'bg-emerald-50 text-emerald-700 border-emerald-200/70' : 'bg-slate-100 text-slate-500 border-slate-200'">
                        <span class="w-1.5 h-1.5 rounded-full" :class="canManage ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                        <span x-text="canManage ? 'قابل ویرایش (صاحب‌کار)' : 'فقط خواندنی'"></span>
                    </span>

                    <a x-show="actor.role === 'guest'" href="<?php echo e($loginUrl); ?>"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">
                        ورود صاحب‌کار
                    </a>

                    <form x-show="actor.role !== 'guest'" method="POST" action="<?php echo e($logoutUrl); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-3 py-1.5 rounded-2xl bg-slate-100 text-slate-600 text-[11px] font-semibold hover:bg-slate-200 transition">خروج</button>
                    </form>

                    <a href="<?php echo e(route('brand-policies.index')); ?>" class="hidden xl:inline-flex items-center gap-1 px-3 py-1.5 rounded-2xl bg-indigo-50 text-indigo-700 text-[11px] font-semibold hover:bg-indigo-100 transition">
                        سیاست برند
                    </a>
                    <a href="<?php echo e(route('boss.dashboard')); ?>" class="hidden md:inline-flex items-center gap-1 px-3 py-1.5 rounded-2xl bg-slate-100 text-slate-600 text-[11px] font-semibold hover:bg-slate-200 transition">
                        داشبورد
                    </a>
                </div>
            </div>

            <!-- نویگیشن موبایل -->
            <div class="lg:hidden flex items-center gap-1 bg-slate-100 p-1 rounded-2xl mb-3">
                <button type="button" @click="setTab('experts')"
                        :class="tab === 'experts' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                        class="flex-1 px-3 py-2 rounded-xl text-xs font-bold transition">کارشناسان</button>
                <button type="button" @click="setTab('levels')"
                        :class="tab === 'levels' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                        class="flex-1 px-2 py-2 rounded-xl text-[11px] font-bold transition">سطوح دسترسی</button>
                <button type="button" @click="setTab('catalog')"
                        :class="tab === 'catalog' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                        class="flex-1 px-2 py-2 rounded-xl text-[11px] font-bold transition">ساختار</button>
                <button type="button" x-show="canSeeLogs" @click="setTab('logs')"
                        :class="tab === 'logs' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                        class="flex-1 px-2 py-2 rounded-xl text-[11px] font-bold transition">لاگ</button>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-5">

        <?php if(session('success')): ?>
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 flex items-center gap-2">
                <span class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center">✓</span>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold px-4 py-3">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- ================= خلاصه و راهنما ================= -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold">Access Control</span>
                        <span class="text-[11px] text-slate-400">گروه ← زیرماژول ← اکشن</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">دسترسی هر کارشناس را دقیق تعیین کنید</h2>
                    <p class="text-xs text-slate-500 leading-relaxed max-w-2xl">
                        کارشناسان همین CRM را با نام کاربری و رمز عبور تعریف کنید و برای هر نفر یک سطح دسترسی انتخاب کنید.
                        همه‌ی ماژول‌های CRM از جمله «جدول سیاست برند» در این ساختار دیده می‌شوند.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" x-show="canManage" @click="openCreateExpert()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                        <span class="text-base leading-none">+</span>
                        کارشناس جدید
                    </button>
                    <a x-show="!canManage" href="<?php echo e($loginUrl); ?>"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                        ورود برای ویرایش
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-2">
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 text-center">
                    <p class="text-[10px] text-slate-400 font-semibold">کارشناسان</p>
                    <p class="text-xl font-extrabold text-slate-900 tabular-nums" x-text="faNum(expertCount)"></p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 text-center">
                    <p class="text-[10px] text-slate-400 font-semibold">فعال</p>
                    <p class="text-xl font-extrabold text-emerald-600 tabular-nums" x-text="faNum(activeExpertsCount)"></p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 text-center">
                    <p class="text-[10px] text-slate-400 font-semibold">صاحب‌کار</p>
                    <p class="text-xl font-extrabold text-amber-600 tabular-nums" x-text="faNum(ownersCount)"></p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 text-center">
                    <p class="text-[10px] text-slate-400 font-semibold">سطوح دسترسی</p>
                    <p class="text-xl font-extrabold text-indigo-600 tabular-nums" x-text="faNum(levels.length)"></p>
                </div>
            </div>
        </section>

        <div x-show="canManage" class="rounded-2xl bg-amber-50/70 border border-amber-200/70 px-4 py-3 text-[11px] text-amber-900 leading-relaxed">
            <strong class="font-extrabold">حالت صاحب‌کار:</strong>
            فقط شما می‌توانید کارشناس بسازید، سطح دسترسی تعریف کنید و دسترسی بدهید. تمام تغییرات ابتدا در حالت «فقط خواندنی» هستند و بعد از زدن «ویرایش» و تأیید مودال ذخیره می‌شوند.
        </div>
        <div x-show="!canManage" class="rounded-2xl bg-slate-100 border border-slate-200 px-4 py-3 text-[11px] text-slate-600 leading-relaxed">
            <strong class="font-extrabold">حالت فقط خواندنی:</strong>
            شما می‌توانید کارشناسان و سطوح دسترسی را ببینید، اما دکمه‌های ویرایش برای شما نمایش داده نمی‌شود. تغییرات فقط توسط صاحب‌کار و پس از تأیید انجام می‌شود.
        </div>

        <!-- ================= تب کارشناسان ================= -->
        <div x-show="tab === 'experts'" class="space-y-4">

            <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 sm:p-4">
                <div class="flex flex-col xl:flex-row xl:items-center gap-3">
                    <div class="relative flex-1 min-w-0">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">⌕</span>
                        <input type="text" x-model="search" placeholder="جستجوی نام، موبایل، نام کاربری یا سِمَت..."
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 pr-9 pl-3 py-2.5 text-xs focus:bg-white focus:border-slate-900 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:flex gap-2">
                        <select x-model="statusFilter"
                                class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                            <option value="all">همه وضعیت‌ها</option>
                            <option value="active">فعال</option>
                            <option value="inactive">غیرفعال</option>
                        </select>
                        <select x-model="levelFilter"
                                class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                            <option value="all">همه سطوح</option>
                            <template x-for="level in levels" :key="'lf-' + level.id">
                                <option :value="level.id" x-text="level.name"></option>
                            </template>
                        </select>
                        <select x-model="roleFilter"
                                class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                            <option value="all">همه نقش‌ها</option>
                            <option value="owner">صاحب‌کار</option>
                            <option value="expert">کارشناس</option>
                        </select>
                        <div class="inline-flex items-center gap-1 bg-slate-100 p-1 rounded-2xl">
                            <button type="button" @click="setView('cards')"
                                    :class="viewMode === 'cards' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                                    class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition">کارت</button>
                            <button type="button" @click="setView('table')"
                                    :class="viewMode === 'table' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                                    class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition">جدول</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between xl:justify-end gap-2">
                        <span class="text-[11px] text-slate-400" x-text="'نمایش ' + faNum(filteredExperts.length) + ' از ' + faNum(expertCount)"></span>
                        <button type="button" x-show="canManage" @click="openCreateExpert()"
                                class="px-3 py-2 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">+ کارشناس</button>
                    </div>
                </div>
            </section>

            <div x-show="loading" class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center">
                <div class="w-8 h-8 rounded-full border-2 border-slate-200 border-t-slate-800 animate-spin mx-auto mb-3"></div>
                <p class="text-xs text-slate-500">در حال دریافت اطلاعات کارشناسان...</p>
            </div>

            <template x-if="!loading && filteredExperts.length === 0">
                <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center space-y-2">
                    <p class="text-sm font-bold text-slate-700">کارشناسی با این فیلتر پیدا نشد.</p>
                    <p class="text-xs text-slate-400">جستجو یا فیلترها را تغییر دهید.</p>
                </div>
            </template>

            <!-- نمای کارت -->
            <div x-show="!loading && filteredExperts.length > 0 && viewMode === 'cards'"
                 class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 items-start">
                <template x-for="expert in filteredExperts" :key="'ec-' + expert.id">
                    <article @click="openPanel(expert)" class="relative rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-300 p-5 flex flex-col gap-3 overflow-hidden cursor-pointer">
                        <div class="absolute top-0 inset-x-0 h-1"
                             :class="expert.role === 'owner' ? 'bg-amber-400' : (expert.isActive ? 'bg-indigo-500' : 'bg-slate-300')"></div>

                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-base font-extrabold text-white shrink-0"
                                     :style="avatarStyle(expert)" x-text="initials(expert.name)"></div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-extrabold text-slate-900 truncate" x-text="expert.name"></h3>
                                    <p class="text-[11px] text-slate-400 truncate" x-text="expert.position || 'بدون سِمَت'"></p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full border text-[10px] font-bold shrink-0"
                                  :class="roleClass(expert.role)" x-text="roleLabel(expert.role)"></span>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-[10px] font-bold"
                                  :class="statusClass(expert.isActive)">
                                <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(expert.isActive)"></span>
                                <span x-text="statusLabel(expert.isActive)"></span>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200/70 text-[10px] font-bold">
                                <span>🔐</span>
                                <span x-text="expert.role === 'owner' ? 'دسترسی کامل' : (expert.accessLevelName || 'بدون سطح')"></span>
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-1.5 text-[10px] text-slate-500">
                            <div class="rounded-xl bg-slate-50 border border-slate-100 px-2 py-1.5">
                                <p class="text-slate-400">موبایل</p>
                                <p class="font-bold text-slate-700 font-mono mt-0.5" dir="ltr" x-text="expert.mobile"></p>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-100 px-2 py-1.5">
                                <p class="text-slate-400">نام کاربری</p>
                                <p class="font-bold text-slate-700 font-mono mt-0.5" dir="ltr" x-text="expert.username"></p>
                            </div>
                        </div>

                        <div class="text-[10px] text-slate-400">
                            آخرین ورود:
                            <span class="font-semibold text-slate-600" x-text="expert.lastLoginAt ? relativeTime(expert.lastLoginAt) : 'هنوز وارد نشده'"></span>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-2" @click.stop>
                            <button type="button" @click="openPanel(expert)"
                                    class="px-2.5 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-[10px] font-bold hover:bg-slate-200 transition">پنل دسترسی</button>
                            <div class="flex items-center gap-1">
                                <button type="button" x-show="canManage" @click="openExpert(expert)"
                                        class="px-2.5 py-1.5 rounded-xl bg-slate-900 text-white text-[10px] font-bold hover:bg-slate-800 transition">ویرایش</button>
                                <button type="button" x-show="canManage" @click="confirmExpertStatus(expert)"
                                        class="px-2.5 py-1.5 rounded-xl text-[10px] font-bold transition"
                                        :class="expert.isActive ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
                                        x-text="expert.isActive ? 'غیرفعال' : 'فعال'"></button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <!-- نمای جدول -->
            <div x-show="!loading && filteredExperts.length > 0 && viewMode === 'table'"
                 class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[920px] text-right text-[11px]">
                        <thead class="bg-slate-50/80 text-slate-500">
                            <tr>
                                <th class="px-3 py-3 font-semibold">کارشناس</th>
                                <th class="px-3 py-3 font-semibold">موبایل</th>
                                <th class="px-3 py-3 font-semibold">سِمَت</th>
                                <th class="px-3 py-3 font-semibold">سطح دسترسی</th>
                                <th class="px-3 py-3 font-semibold">وضعیت</th>
                                <th class="px-3 py-3 font-semibold">آخرین ورود</th>
                                <th class="px-3 py-3 font-semibold">عملیات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="expert in filteredExperts" :key="'et-' + expert.id">
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-3 py-3">
                                        <button type="button" @click="openPanel(expert)" class="flex items-center gap-2.5 min-w-[180px] text-right">
                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-extrabold text-white shrink-0"
                                                 :style="avatarStyle(expert)" x-text="initials(expert.name)"></div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-900 truncate" x-text="expert.name"></p>
                                                <p class="text-[10px] text-slate-400 font-mono" dir="ltr" x-text="expert.username"></p>
                                            </div>
                                        </button>
                                    </td>
                                    <td class="px-3 py-3 text-slate-600 font-mono" dir="ltr" x-text="expert.mobile"></td>
                                    <td class="px-3 py-3 text-slate-600" x-text="expert.position || '—'"></td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200/70 text-[10px] font-bold"
                                              x-text="expert.role === 'owner' ? 'دسترسی کامل' : (expert.accessLevelName || 'بدون سطح')"></span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full border text-[10px] font-bold"
                                              :class="statusClass(expert.isActive)">
                                            <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(expert.isActive)"></span>
                                            <span x-text="statusLabel(expert.isActive)"></span>
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-slate-500" x-text="expert.lastLoginAt ? relativeTime(expert.lastLoginAt) : '—'"></td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="openPanel(expert)" class="px-2 py-1 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-bold hover:bg-slate-200">پنل</button>
                                            <button type="button" x-show="canManage" @click="openExpert(expert)" class="px-2 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-bold hover:bg-slate-800">ویرایش</button>
                                            <button type="button" x-show="canManage" @click="confirmExpertStatus(expert)"
                                                    class="px-2 py-1 rounded-lg text-[10px] font-bold"
                                                    :class="expert.isActive ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-700'"
                                                    x-text="expert.isActive ? 'غیرفعال' : 'فعال'"></button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= تب سطوح دسترسی ================= -->
        <div x-show="tab === 'levels'" class="space-y-4">
            <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 sm:p-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="relative flex-1">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">⌕</span>
                        <input type="text" x-model="levelSearch" placeholder="جستجوی نام یا توضیح سطح دسترسی..."
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 pr-9 pl-3 py-2.5 text-xs focus:bg-white focus:border-slate-900 focus:outline-none">
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-2">
                        <span class="text-[11px] text-slate-400" x-text="'نمایش ' + faNum(filteredLevels.length) + ' از ' + faNum(levels.length)"></span>
                        <button type="button" x-show="canManage" @click="openCreateLevel()"
                                class="px-3 py-2.5 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">+ سطح جدید</button>
                    </div>
                </div>
            </section>

            <div class="rounded-2xl bg-indigo-50/70 border border-indigo-200/70 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <p class="text-[11px] text-indigo-900 leading-relaxed">
                    برای اضافه‌کردن <strong>گروه، زیرماژول یا اکشن</strong> جدید، از تب «ساختار دسترسی» استفاده کنید؛ موارد جدید بلافاصله در همین درخت نمایش داده می‌شوند.
                </p>
                <button type="button" @click="setTab('catalog')"
                        class="px-3 py-2 rounded-xl bg-white border border-indigo-200 text-indigo-700 text-[10px] font-bold hover:bg-indigo-100 transition shrink-0">
                    مدیریت ساختار دسترسی
                </button>
            </div>

            <template x-if="filteredLevels.length === 0">
                <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center space-y-2">
                    <p class="text-sm font-bold text-slate-700">سطح دسترسی‌ای پیدا نشد.</p>
                    <p class="text-xs text-slate-400">جستجو را تغییر دهید یا سطح جدید بسازید.</p>
                </div>
            </template>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 items-start">
                <template x-for="level in filteredLevels" :key="'lc-' + level.id">
                    <article class="rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all p-5 flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-sm font-extrabold text-slate-900 truncate" x-text="level.name"></h3>
                                <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-2" x-text="level.description || 'بدون توضیح'"></p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold shrink-0"
                                  :class="level.isActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200/70' : 'bg-slate-100 text-slate-500 border-slate-200'"
                                  x-text="level.isActive ? 'فعال' : 'غیرفعال'"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-1.5">
                            <div class="rounded-2xl bg-indigo-50/60 border border-indigo-100 px-2 py-2 text-center">
                                <p class="text-[9px] text-indigo-700/70 font-semibold">دسترسی‌ها</p>
                                <p class="text-sm font-extrabold text-indigo-700" x-text="faNum(level.permissionCount)"></p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 border border-slate-100 px-2 py-2 text-center">
                                <p class="text-[9px] text-slate-400 font-semibold">کارشناسان</p>
                                <p class="text-sm font-extrabold text-slate-700" x-text="faNum(level.expertsCount)"></p>
                            </div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-1">
                            <button type="button" @click="openLevel(level)"
                                    class="px-2.5 py-1.5 rounded-xl bg-slate-900 text-white text-[10px] font-bold hover:bg-slate-800 transition">مشاهده / ویرایش</button>
                            <div class="flex items-center gap-1">
                                <button type="button" x-show="canManage" @click="openCopyLevel(level)"
                                        class="px-2.5 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-[10px] font-bold hover:bg-indigo-100 transition">کپی</button>
                                <button type="button" x-show="canManage" @click="confirmDeleteLevel(level)"
                                        class="px-2.5 py-1.5 rounded-xl text-[10px] font-bold transition"
                                        :class="(level.expertsCount || 0) > 0 ? 'bg-slate-100 text-slate-300 cursor-not-allowed' : 'bg-rose-50 text-rose-600 hover:bg-rose-100'"
                                        :title="(level.expertsCount || 0) > 0 ? 'به کارشناس تخصیص داده شده است' : 'حذف سطح'">حذف</button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>

        <!-- ================= تب ساختار دسترسی ================= -->
        <div x-show="tab === 'catalog'" class="space-y-4">
            <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 sm:p-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="relative flex-1">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">⌕</span>
                        <input type="text" x-model="catalogSearch" placeholder="جستجو در گروه، زیرماژول یا اکشن..."
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 pr-9 pl-3 py-2.5 text-xs focus:bg-white focus:border-slate-900 focus:outline-none">
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-2">
                        <span class="text-[11px] text-slate-400"
                              x-text="faNum(catalogStats.groups || 0) + ' گروه • ' + faNum(catalogStats.modules || 0) + ' زیرماژول • ' + faNum(catalogStats.actions || 0) + ' اکشن'"></span>
                        <button type="button" x-show="canManage" @click="openCatalogGroup()"
                                class="px-3 py-2.5 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">+ گروه جدید</button>
                    </div>
                </div>
                <p class="text-[10px] text-slate-400 mt-2">
                    این ساختار همان چیزی است که در ویرایش سطوح دسترسی به‌صورت «گروه ← زیرماژول ← اکشن» نمایش داده می‌شود.
                    کلید هر آیتم پس از ایجاد ثابت می‌ماند تا دسترسی‌های ثبت‌شده خراب نشوند.
                </p>
            </section>

            <template x-if="filteredCatalogGroups.length === 0">
                <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center space-y-2">
                    <p class="text-sm font-bold text-slate-700">گروهی پیدا نشد.</p>
                    <p class="text-xs text-slate-400">جستجو را تغییر دهید یا یک گروه جدید بسازید.</p>
                </div>
            </template>

            <div class="space-y-4">
                <template x-for="group in filteredCatalogGroups" :key="'cg-' + group.id">
                    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <header class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3 bg-slate-50/60 border-b border-slate-100">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-lg shrink-0" x-text="group.icon || '📁'"></div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <h3 class="text-sm font-extrabold text-slate-900" x-text="group.label"></h3>
                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[9px] font-mono" dir="ltr" x-text="group.key"></span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-2" x-text="group.description || 'بدون توضیح'"></p>
                                    <p class="text-[10px] text-slate-400 mt-1"
                                       x-text="faNum((group.modules || []).length) + ' زیرماژول • ' + faNum((group.modules || []).reduce((sum, module) => sum + (module.action_items || []).length, 0)) + ' اکشن'"></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" x-show="canManage" @click="openCatalogModule(group)"
                                        class="px-2.5 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-[10px] font-bold hover:bg-indigo-100 transition">+ زیرماژول</button>
                                <button type="button" x-show="canManage" @click="openCatalogGroup(group)"
                                        class="px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-600 text-[10px] font-bold hover:bg-slate-100 transition">ویرایش</button>
                                <button type="button" x-show="canManage" @click="confirmDeleteCatalog('group', group)"
                                        class="px-2.5 py-1.5 rounded-xl text-[10px] font-bold transition"
                                        :class="(group.modules || []).length > 0 ? 'bg-slate-100 text-slate-300 cursor-not-allowed' : 'bg-rose-50 text-rose-600 hover:bg-rose-100'"
                                        :title="(group.modules || []).length > 0 ? 'ابتدا زیرماژول‌ها را حذف کنید' : 'حذف گروه'">حذف</button>
                            </div>
                        </header>

                        <div class="divide-y divide-slate-100">
                            <template x-for="module in (group.modules || [])" :key="'cm-' + module.id">
                                <div class="p-4 sm:p-5">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <p class="text-xs font-extrabold text-slate-800" x-text="module.label"></p>
                                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[9px] font-mono" dir="ltr" x-text="module.key"></span>
                                                <span x-show="module.owner_only" class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200/70 text-[9px] font-bold">فقط صاحب‌کار</span>
                                            </div>
                                            <p class="text-[10px] text-slate-400 mt-0.5" x-text="module.description || 'بدون توضیح'"></p>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button" x-show="canManage" @click="openCatalogAction(group, module)"
                                                    class="px-2 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 text-[10px] font-bold hover:bg-emerald-100 transition">+ اکشن</button>
                                            <button type="button" x-show="canManage" @click="openCatalogModule(group, module)"
                                                    class="px-2 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-600 text-[10px] font-bold hover:bg-slate-100 transition">ویرایش</button>
                                            <button type="button" x-show="canManage" @click="confirmDeleteCatalog('module', module, group)"
                                                    class="px-2 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-[10px] font-bold hover:bg-rose-100 transition">حذف</button>
                                        </div>
                                    </div>

                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        <template x-for="action in (module.action_items || [])" :key="'ca-' + action.id">
                                            <span class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50/70 pr-2 pl-1 py-1">
                                                <span class="text-[10px] font-semibold text-slate-700" x-text="action.label"></span>
                                                <span class="text-[9px] font-mono text-slate-400" dir="ltr" x-text="action.key"></span>
                                                <button type="button" x-show="canManage" @click="openCatalogAction(group, module, action)"
                                                        class="w-5 h-5 rounded-lg bg-white border border-slate-200 text-slate-500 text-[9px] hover:bg-slate-100 transition" title="ویرایش اکشن">✎</button>
                                                <button type="button" x-show="canManage" @click="confirmDeleteCatalog('action', action, module)"
                                                        class="w-5 h-5 rounded-lg bg-white border border-slate-200 text-rose-500 text-[9px] hover:bg-rose-50 transition" title="حذف اکشن">✕</button>
                                            </span>
                                        </template>
                                        <span x-show="(module.action_items || []).length === 0" class="text-[10px] text-slate-400">هنوز اکشنی برای این زیرماژول ثبت نشده است.</span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="(group.modules || []).length === 0">
                                <div class="p-6 text-center text-[11px] text-slate-400">
                                    این گروه هنوز زیرماژول ندارد.
                                    <button type="button" x-show="canManage" @click="openCatalogModule(group)" class="text-indigo-600 font-bold hover:underline">اولین زیرماژول را بسازید</button>
                                </div>
                            </template>
                        </div>
                    </section>
                </template>
            </div>
        </div>

        <!-- ================= تب لاگ تغییرات ================= -->
        <div x-show="tab === 'logs'" class="space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center gap-2">
                <div class="relative flex-1">
                    <input type="text" x-model="logSearch" placeholder="جستجو در کاربر، هدف یا یادداشت..."
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 px-3 py-2.5 text-xs focus:bg-white focus:border-slate-900 focus:outline-none">
                </div>
                <select x-model="logAction" class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                    <option value="all">همه عملیات</option>
                    <option value="seed">داده اولیه</option>
                    <option value="create">ایجاد</option>
                    <option value="save">ویرایش</option>
                    <option value="status">تغییر وضعیت</option>
                    <option value="assign">تخصیص سطح</option>
                    <option value="copy">کپی سطح</option>
                    <option value="delete">حذف</option>
                </select>
                <select x-model="logTarget" class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                    <option value="all">همه اهداف</option>
                    <option value="expert">کارشناس</option>
                    <option value="level">سطح دسترسی</option>
                    <option value="catalog">ساختار دسترسی</option>
                </select>
                <button type="button" @click="loadLogs()" class="px-3 py-2.5 rounded-2xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">به‌روزرسانی</button>
            </div>

            <template x-if="filteredLogs.length === 0">
                <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-10 text-center text-xs text-slate-400">لاگی با این فیلتر ثبت نشده است.</div>
            </template>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-100">
                    <template x-for="log in filteredLogs" :key="'lg-' + log.id">
                        <div class="px-4 sm:px-5 py-3.5">
                            <button type="button" @click="toggleLog(log.id)" class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-right">
                                <div class="flex flex-wrap items-center gap-2 min-w-0">
                                    <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold" :class="actionClass(log.action)" x-text="log.actionLabel"></span>
                                    <span class="text-xs font-bold text-slate-800" x-text="log.targetName || '—'"></span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 font-semibold" x-text="targetTypeLabel(log.targetType)"></span>
                                    <span class="text-[11px] text-slate-400">توسط</span>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full border" :class="roleClass(log.actorRole)" x-text="log.actorName || 'سیستم'"></span>
                                    <span class="text-[10px] text-slate-400" x-text="log.note"></span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 text-[10px] text-slate-400">
                                    <span :title="formatDateTime(log.createdAt)" x-text="relativeTime(log.createdAt)"></span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="expandedLogs[log.id] ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </div>
                            </button>

                            <div x-show="expandedLogs[log.id]" x-transition class="mt-3 rounded-2xl bg-slate-50/80 border border-slate-100 p-3 space-y-2">
                                <template x-if="log.changes && log.changes.length">
                                    <div class="space-y-1.5">
                                        <template x-for="(change, idx) in log.changes" :key="'lc-' + log.id + '-' + idx">
                                            <div class="grid grid-cols-1 sm:grid-cols-[minmax(120px,180px),1fr] gap-1 sm:gap-2 text-[11px] leading-relaxed">
                                                <span class="font-bold text-slate-600" x-text="change.label"></span>
                                                <span class="text-slate-700">
                                                    <span class="text-rose-600/80" x-text="change.before"></span>
                                                    <span class="mx-1 text-slate-400">←</span>
                                                    <span class="text-emerald-700 font-semibold" x-text="change.after"></span>
                                                </span>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="!log.changes || log.changes.length === 0">
                                    <p class="text-[11px] text-slate-500">تغییری برای نمایش ثبت نشده است.</p>
                                </template>

                                <details class="pt-2 border-t border-slate-200/70">
                                    <summary class="cursor-pointer text-[10px] font-semibold text-slate-400 hover:text-slate-700 select-none">مشاهده داده خام قبل / بعد</summary>
                                    <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-2">
                                        <div>
                                            <p class="text-[10px] font-bold text-slate-400 mb-1">قبل</p>
                                            <pre class="text-[9px] leading-4 text-slate-600 bg-white border border-slate-200 rounded-xl p-2 max-h-56 overflow-auto" dir="ltr" x-text="JSON.stringify(log.before, null, 2)"></pre>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-bold text-slate-400 mb-1">بعد</p>
                                            <pre class="text-[9px] leading-4 text-slate-600 bg-white border border-slate-200 rounded-xl p-2 max-h-56 overflow-auto" dir="ltr" x-text="JSON.stringify(log.after, null, 2)"></pre>
                                        </div>
                                    </div>
                                    <p class="text-[9px] text-slate-400 mt-2" x-text="'IP: ' + (log.ip || '—') + ' • ' + formatDateTime(log.createdAt)"></p>
                                </details>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </main>

    <!-- ================= پنل کناری کارشناس ================= -->
    <div x-show="panelExpertId !== null" x-cloak class="fixed inset-0 z-[55] bg-slate-900/40 backdrop-blur-sm" @click.self="closePanel()">
        <aside x-show="panelExpertId !== null"
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="-translate-x-full opacity-0"
               x-transition:enter-end="translate-x-0 opacity-100"
               x-transition:leave="transition ease-in duration-150"
               x-transition:leave-start="translate-x-0 opacity-100"
               x-transition:leave-end="-translate-x-full opacity-0"
               class="absolute inset-y-0 left-0 w-full max-w-md bg-white shadow-2xl border-l border-slate-200 flex flex-col">
            <template x-if="panelExpert">
                <div class="flex flex-col h-full">
                    <header class="px-5 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-base font-extrabold text-white shrink-0"
                                 :style="avatarStyle(panelExpert)" x-text="initials(panelExpert.name)"></div>
                            <div class="min-w-0">
                                <h3 class="text-base font-extrabold text-slate-900 truncate" x-text="panelExpert.name"></h3>
                                <p class="text-[11px] text-slate-400 truncate" x-text="panelExpert.position || 'بدون سِمَت'"></p>
                                <div class="flex flex-wrap items-center gap-1 mt-1">
                                    <span class="px-2 py-0.5 rounded-full border text-[9px] font-bold" :class="roleClass(panelExpert.role)" x-text="roleLabel(panelExpert.role)"></span>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full border text-[9px] font-bold" :class="statusClass(panelExpert.isActive)">
                                        <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(panelExpert.isActive)"></span>
                                        <span x-text="statusLabel(panelExpert.isActive)"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button type="button" @click="closePanel()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition shrink-0">✕</button>
                    </header>

                    <div class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-4">
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3 space-y-1.5 text-[11px]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">موبایل</span>
                                <span class="font-bold text-slate-700 font-mono" dir="ltr" x-text="panelExpert.mobile"></span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">نام کاربری</span>
                                <span class="font-bold text-slate-700 font-mono" dir="ltr" x-text="panelExpert.username"></span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">سطح دسترسی</span>
                                <span class="font-bold text-indigo-700" x-text="panelExpert.role === 'owner' ? 'دسترسی کامل صاحب‌کار' : (panelExpert.accessLevelName || 'بدون سطح')"></span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">آخرین ورود</span>
                                <span class="font-bold text-slate-700" x-text="panelExpert.lastLoginAt ? formatDateTime(panelExpert.lastLoginAt) : 'هنوز وارد نشده'"></span>
                            </div>
                        </div>

                        <template x-if="panelExpert.role === 'owner'">
                            <div class="rounded-2xl bg-amber-50/70 border border-amber-200/70 p-3 text-[11px] text-amber-900 leading-relaxed">
                                این حساب <strong class="font-extrabold">صاحب‌کار</strong> است و به همه‌ی بخش‌های CRM دسترسی کامل دارد. سطح دسترسی برای صاحب‌کار قابل محدودسازی نیست.
                            </div>
                        </template>

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <h4 class="text-xs font-extrabold text-slate-800">دسترسی‌های فعال</h4>
                                <span class="text-[10px] text-slate-400" x-text="faNum(panelGroups.reduce((sum, group) => sum + group.modules.reduce((s, m) => s + (m.activeActions || []).length, 0), 0)) + ' دسترسی'"></span>
                            </div>

                            <template x-if="panelGroups.length === 0">
                                <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-center text-[11px] text-slate-400">
                                    برای این کارشناس هیچ دسترسی فعالی تعریف نشده است.
                                </div>
                            </template>

                            <div class="space-y-2">
                                <template x-for="group in panelGroups" :key="'pg-' + group.key">
                                    <div class="rounded-2xl border border-slate-200/80 bg-white overflow-hidden">
                                        <div class="px-3 py-2 bg-slate-50 border-b border-slate-100 flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-1.5 min-w-0">
                                                <span class="text-sm" x-text="group.icon || '•'"></span>
                                                <p class="text-[11px] font-extrabold text-slate-700 truncate" x-text="group.label"></p>
                                            </div>
                                            <span class="text-[9px] text-slate-400" x-text="faNum(group.modules.length) + ' ماژول'"></span>
                                        </div>
                                        <div class="p-2 space-y-1.5">
                                            <template x-for="module in group.modules" :key="'pm-' + module.key">
                                                <div class="rounded-xl bg-slate-50/70 border border-slate-100 px-2.5 py-2">
                                                    <p class="text-[10px] font-bold text-slate-700" x-text="module.label"></p>
                                                    <div class="flex flex-wrap gap-1 mt-1">
                                                        <template x-for="action in module.activeActions" :key="'pa-' + module.key + '-' + action">
                                                            <span class="px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-[9px] font-semibold" x-text="module.actions?.[action] || action"></span>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <footer class="p-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
                        <button type="button" x-show="canManage" @click="openExpert(panelExpert); startExpertEdit()"
                                class="px-3 py-2 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">ویرایش کارشناس</button>
                        <button type="button" x-show="canManage && panelExpert.role === 'expert' && panelLevel" @click="openLevel(panelLevel); startLevelEdit()"
                                class="px-3 py-2 rounded-2xl bg-indigo-50 text-indigo-700 text-[11px] font-bold hover:bg-indigo-100 transition">ویرایش سطح دسترسی</button>
                        <button type="button" x-show="canManage && panelExpert.role === 'expert' && !panelLevel" @click="openExpert(panelExpert); startExpertEdit()"
                                class="px-3 py-2 rounded-2xl bg-amber-50 text-amber-800 text-[11px] font-bold hover:bg-amber-100 transition">تخصیص سطح دسترسی</button>
                        <button type="button" @click="closePanel()" class="px-3 py-2 rounded-2xl bg-slate-100 text-slate-600 text-[11px] font-bold hover:bg-slate-200 transition mr-auto">بستن</button>
                    </footer>
                </div>
            </template>
        </aside>
    </div>

    <!-- ================= مودال کارشناس ================= -->
    <div x-show="expertModal" x-cloak class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="max-w-2xl mx-auto my-2 sm:my-4 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-slate-100 px-5 sm:px-7 py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate"
                        x-text="expertCreating ? 'ایجاد کارشناس جدید' : (expertEditMode ? 'ویرایش کارشناس' : 'مشاهده کارشناس')"></h3>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="expertDraft?.name || 'اطلاعات کارشناس'"></p>
                </div>
                <button type="button" @click="closeExpert()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
            </header>

            <div x-show="expertDraft" class="p-5 sm:p-7 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">نام و نام خانوادگی</label>
                        <input type="text" x-model="expertDraft.name" :disabled="!expertEditMode"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                               :class="expertEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">شماره موبایل</label>
                        <input type="text" x-model="expertDraft.mobile" :disabled="!expertEditMode" dir="ltr"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                               :class="expertEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">سِمَت</label>
                        <input type="text" x-model="expertDraft.position" :disabled="!expertEditMode"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                               :class="expertEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">نام کاربری</label>
                        <input type="text" x-model="expertDraft.username" :disabled="!expertEditMode" dir="ltr"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                               :class="expertEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">رمز عبور</label>
                        <input type="password" x-model="expertDraft.password" :disabled="!expertEditMode" dir="ltr"
                               :placeholder="expertCreating ? 'حداقل ۶ کاراکتر' : 'برای عدم تغییر خالی بگذارید'"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                               :class="expertEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">نقش</label>
                        <select x-model="expertDraft.role" @change="onRoleChange()" :disabled="!expertEditMode"
                                class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                                :class="expertEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                            <option value="expert">کارشناس</option>
                            <option value="owner">صاحب‌کار</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">سطح دسترسی</label>
                        <select x-model="expertDraft.accessLevelId" :disabled="!expertEditMode || expertDraft.role === 'owner'"
                                class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                                :class="expertEditMode && expertDraft.role !== 'owner' ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                            <option :value="null">— انتخاب سطح دسترسی —</option>
                            <template x-for="level in levels" :key="'el-' + level.id">
                                <option :value="level.id" x-text="level.name + (level.isActive ? '' : ' (غیرفعال)')"></option>
                            </template>
                        </select>
                        <p x-show="expertDraft.role === 'owner'" class="text-[10px] text-amber-700 mt-1">صاحب‌کار به همه‌ی بخش‌ها دسترسی کامل دارد و نیازی به سطح دسترسی نیست.</p>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600 select-none cursor-pointer">
                    <input type="checkbox" x-model="expertDraft.isActive" :disabled="!expertEditMode"
                           class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                    حساب فعال باشد
                </label>
            </div>

            <footer class="sticky bottom-0 bg-slate-50/95 backdrop-blur border-t border-slate-100 px-5 sm:px-7 py-3.5 flex items-center justify-end gap-2">
                <button type="button" @click="closeExpert()" class="px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-slate-600 text-[11px] font-bold hover:bg-slate-100 transition">بستن</button>
                <button type="button" x-show="!expertEditMode && canManage" @click="startExpertEdit()"
                        class="px-4 py-2 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">ویرایش</button>
                <template x-if="expertEditMode">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="cancelExpertEdit()" class="px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-slate-600 text-[11px] font-bold hover:bg-slate-100 transition">انصراف</button>
                        <button type="button" @click="requestSaveExpert()" class="px-4 py-2 rounded-2xl bg-emerald-600 text-white text-[11px] font-bold hover:bg-emerald-700 transition">ذخیره</button>
                    </div>
                </template>
            </footer>
        </div>
    </div>

    <!-- ================= مودال سطح دسترسی ================= -->
    <div x-show="levelModal" x-cloak class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="max-w-4xl mx-auto my-2 sm:my-4 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-slate-100 px-5 sm:px-7 py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate"
                        x-text="levelCreating ? (levelCopySourceName ? 'کپی سطح دسترسی' : 'ایجاد سطح دسترسی جدید') : (levelEditMode ? 'ویرایش سطح دسترسی' : 'مشاهده سطح دسترسی')"></h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        <span x-text="levelDraft?.name || 'سطح دسترسی'"></span>
                        <span x-show="levelCopySourceName" class="text-indigo-600"> • کپی از «<span x-text="levelCopySourceName"></span>»</span>
                    </p>
                </div>
                <button type="button" @click="closeLevel()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
            </header>

            <div x-show="levelDraft" class="p-5 sm:p-7 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">نام سطح دسترسی</label>
                        <input type="text" x-model="levelDraft.name" :disabled="!levelEditMode"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                               :class="levelEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">توضیحات</label>
                        <input type="text" x-model="levelDraft.description" :disabled="!levelEditMode"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs focus:outline-none"
                               :class="levelEditMode ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-500'">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600 select-none cursor-pointer">
                    <input type="checkbox" x-model="levelDraft.isActive" :disabled="!levelEditMode"
                           class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                    این سطح فعال باشد
                </label>

                <div class="rounded-2xl border border-slate-200/80 overflow-hidden">
                    <div class="px-4 py-3 bg-slate-50 border-b border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h4 class="text-xs font-extrabold text-slate-800">درخت دسترسی‌ها</h4>
                            <p class="text-[10px] text-slate-400">گروه ← زیرماژول ← اکشن</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200/70 text-[11px] font-bold">
                            <span x-text="faNum(totalSelectedPermissions)"></span>
                            <span>دسترسی انتخاب شده</span>
                        </span>
                    </div>

                    <div class="p-3 sm:p-4 space-y-3 max-h-[52vh] overflow-y-auto">
                        <template x-for="group in catalog" :key="'lg-' + group.key">
                            <div class="rounded-2xl border border-slate-200/80 bg-white overflow-hidden">
                                <div class="px-3 py-2.5 bg-slate-50/80 border-b border-slate-200/70 flex flex-wrap items-center justify-between gap-2">
                                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                        <input type="checkbox"
                                               :checked="groupAll(group)"
                                               x-effect="$el.indeterminate = groupSome(group)"
                                               @change="toggleGroup(group)"
                                               :disabled="!levelEditMode"
                                               class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/20">
                                        <span class="flex items-center gap-1.5">
                                            <span class="text-sm" x-text="group.icon || '•'"></span>
                                            <span class="text-xs font-extrabold text-slate-800" x-text="group.label"></span>
                                        </span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] text-slate-400" x-text="faNum(groupSelectedCount(group)) + ' از ' + faNum(groupActionCount(group))"></span>
                                        <button type="button" @click="toggleGroup(group)" :disabled="!levelEditMode"
                                                class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 text-[9px] font-bold hover:bg-slate-100 disabled:opacity-40 transition">انتخاب همه</button>
                                    </div>
                                </div>

                                <div class="p-2.5 space-y-2">
                                    <template x-for="module in group.modules" :key="'lm-' + module.key">
                                        <div>
                                            <template x-if="module.owner_only">
                                                <div class="rounded-xl border border-amber-200/70 bg-amber-50/60 px-3 py-2.5">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <p class="text-[11px] font-extrabold text-amber-900" x-text="module.label"></p>
                                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[9px] font-bold">فقط صاحب‌کار</span>
                                                    </div>
                                                    <p class="text-[10px] text-amber-700/80 mt-1" x-text="module.description || ''"></p>
                                                </div>
                                            </template>

                                            <template x-if="!module.owner_only">
                                                <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 overflow-hidden">
                                                    <div class="px-3 py-2 flex flex-wrap items-center justify-between gap-2">
                                                        <label class="inline-flex items-center gap-2 cursor-pointer select-none min-w-0">
                                                            <input type="checkbox"
                                                                   :checked="moduleAll(module)"
                                                                   x-effect="$el.indeterminate = moduleSome(module)"
                                                                   @change="toggleModule(module)"
                                                                   :disabled="!levelEditMode"
                                                                   class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/20">
                                                            <span class="min-w-0">
                                                                <span class="block text-[11px] font-extrabold text-slate-800 truncate" x-text="module.label"></span>
                                                                <span class="block text-[9px] text-slate-400 truncate" x-text="module.description || ''"></span>
                                                            </span>
                                                        </label>
                                                        <div class="flex items-center gap-2 shrink-0">
                                                            <span class="text-[9px] text-slate-400" x-text="faNum(moduleSelectedCount(module)) + ' از ' + faNum(moduleActionEntries(module).length)"></span>
                                                            <button type="button" @click="toggleModule(module)" :disabled="!levelEditMode"
                                                                    class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 text-slate-600 text-[9px] font-bold hover:bg-slate-100 disabled:opacity-40 transition">همه</button>
                                                        </div>
                                                    </div>

                                                    <div class="px-2.5 pb-2.5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-1.5">
                                                        <template x-for="entry in moduleActionEntries(module)" :key="'la-' + module.key + '-' + entry.key">
                                                            <label class="flex items-center gap-2 rounded-xl border px-2.5 py-2 cursor-pointer select-none transition"
                                                                   :class="hasAction(module.key, entry.key) ? 'bg-indigo-50/80 border-indigo-200 text-indigo-800' : 'bg-white border-slate-200 text-slate-600'">
                                                                <input type="checkbox"
                                                                       :checked="hasAction(module.key, entry.key)"
                                                                       @change="toggleAction(module.key, entry.key)"
                                                                       :disabled="!levelEditMode"
                                                                       class="w-3.5 h-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/20 disabled:opacity-50">
                                                                <span class="text-[10px] font-semibold" x-text="entry.label"></span>
                                                            </label>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <footer class="sticky bottom-0 bg-slate-50/95 backdrop-blur border-t border-slate-100 px-5 sm:px-7 py-3.5 flex items-center justify-between gap-2">
                <span class="text-[10px] text-slate-400">
                    <span x-text="faNum(totalSelectedPermissions)"></span> دسترسی انتخاب شده
                </span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="closeLevel()" class="px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-slate-600 text-[11px] font-bold hover:bg-slate-100 transition">بستن</button>
                    <button type="button" x-show="!levelEditMode && canManage" @click="startLevelEdit()"
                            class="px-4 py-2 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">ویرایش</button>
                    <template x-if="levelEditMode">
                        <div class="flex items-center gap-2">
                            <button type="button" @click="cancelLevelEdit()" class="px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-slate-600 text-[11px] font-bold hover:bg-slate-100 transition">انصراف</button>
                            <button type="button" @click="requestSaveLevel()" class="px-4 py-2 rounded-2xl bg-emerald-600 text-white text-[11px] font-bold hover:bg-emerald-700 transition">ذخیره</button>
                        </div>
                    </template>
                </div>
            </footer>
        </div>
    </div>

    <!-- ================= مودال ساختار دسترسی ================= -->
    <div x-show="catalogModal" x-cloak class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="max-w-xl mx-auto my-2 sm:my-4 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-slate-100 px-5 sm:px-7 py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate"
                        x-text="catalogCreating ? ('ایجاد ' + catalogTypeLabel(catalogType)) : ('ویرایش ' + catalogTypeLabel(catalogType))"></h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        <span x-show="catalogType === 'module'" x-text="catalogDraft?.groupLabel || 'زیرماژول'"></span>
                        <span x-show="catalogType === 'action'" x-text="(catalogDraft?.groupLabel || '') + ' / ' + (catalogDraft?.moduleLabel || '')"></span>
                        <span x-show="catalogType === 'group'">گروه ← زیرماژول ← اکشن</span>
                    </p>
                </div>
                <button type="button" @click="closeCatalog()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
            </header>

            <div x-show="catalogDraft" class="p-5 sm:p-7 space-y-4">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">نام نمایشی</label>
                    <input type="text" x-model="catalogDraft.label" placeholder="مثلاً گزارش‌های فروش"
                           class="w-full rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-slate-900 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">
                            کلید فنی
                            <span class="font-normal text-slate-400">(اختیاری — فقط حروف انگلیسی، عدد، خط تیره)</span>
                        </label>
                        <input type="text" x-model="catalogDraft.key" dir="ltr" :disabled="!catalogCreating"
                               :placeholder="catalogCreating ? 'مثلاً sales-reports' : 'کلید پس از ایجاد قابل تغییر نیست'"
                               class="w-full rounded-2xl border px-3 py-2.5 text-xs font-mono focus:outline-none"
                               :class="catalogCreating ? 'border-slate-200 bg-white focus:border-slate-900' : 'border-slate-100 bg-slate-50 text-slate-400'">
                        <p class="text-[10px] text-slate-400 mt-1">اگر خالی بماند، به‌صورت خودکار از نام ساخته می‌شود.</p>
                    </div>

                    <div x-show="catalogType === 'group'" class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">آیکون</label>
                        <input type="text" x-model="catalogDraft.icon" placeholder="📁"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-slate-900 focus:outline-none">
                    </div>

                    <div x-show="catalogType === 'module'" class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">گروه</label>
                        <select x-model="catalogDraft.groupId"
                                @change="catalogDraft.groupLabel = (catalog.find(g => String(g.id) === String(catalogDraft.groupId))?.label || '')"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-slate-900 focus:outline-none">
                            <template x-for="group in catalog" :key="'mg-' + group.id">
                                <option :value="group.id" x-text="group.label"></option>
                            </template>
                        </select>
                    </div>

                    <div x-show="catalogType !== 'action'">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">توضیحات</label>
                        <input type="text" x-model="catalogDraft.description" placeholder="توضیح کوتاه"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-slate-900 focus:outline-none">
                    </div>

                    <div x-show="catalogType === 'module'" class="flex items-end">
                        <label class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600 select-none cursor-pointer">
                            <input type="checkbox" x-model="catalogDraft.ownerOnly"
                                   class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                            فقط صاحب‌کار (قابل تخصیص به کارشناس نیست)
                        </label>
                    </div>
                </div>

                <div x-show="catalogType === 'action'" class="rounded-2xl bg-slate-50 border border-slate-100 px-3 py-2.5 text-[11px] text-slate-500">
                    این اکشن زیر زیرماژول «<strong class="text-slate-700" x-text="catalogDraft?.moduleLabel"></strong>» در گروه «<strong class="text-slate-700" x-text="catalogDraft?.groupLabel"></strong>» نمایش داده می‌شود.
                </div>
            </div>

            <footer class="sticky bottom-0 bg-slate-50/95 backdrop-blur border-t border-slate-100 px-5 sm:px-7 py-3.5 flex items-center justify-end gap-2">
                <button type="button" @click="closeCatalog()" class="px-3.5 py-2 rounded-2xl bg-white border border-slate-200 text-slate-600 text-[11px] font-bold hover:bg-slate-100 transition">بستن</button>
                <button type="button" @click="requestSaveCatalog()" class="px-4 py-2 rounded-2xl bg-emerald-600 text-white text-[11px] font-bold hover:bg-emerald-700 transition">
                    ذخیره
                </button>
            </footer>
        </div>
    </div>

    <!-- ================= مودال تأیید تغییرات ================= -->
    <div x-show="confirmBox.open" x-cloak class="fixed inset-0 z-[70] bg-slate-900/55 backdrop-blur-sm p-3 sm:p-6 overflow-y-auto">
        <div class="max-w-xl mx-auto my-6 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="px-5 sm:px-6 py-4 border-b border-slate-100">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="text-base font-extrabold text-slate-900 truncate" x-text="confirmBox.title"></h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">آیا از ذخیره‌ی این تغییرات مطمئن هستید؟</p>
                    </div>
                    <button type="button" @click="cancelConfirm()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition shrink-0">✕</button>
                </div>
            </header>

            <div class="p-5 sm:p-6 space-y-3 max-h-[60vh] overflow-y-auto">
                <div class="rounded-2xl bg-slate-50 border border-slate-100 px-3 py-2 text-[11px] text-slate-500">
                    هدف: <strong class="text-slate-700" x-text="confirmBox.note || '—'"></strong>
                </div>

                <template x-if="confirmBox.changes && confirmBox.changes.length">
                    <div class="space-y-1.5">
                        <template x-for="(change, idx) in confirmBox.changes" :key="'cc-' + idx">
                            <div class="grid grid-cols-1 sm:grid-cols-[minmax(110px,170px),1fr] gap-1 sm:gap-2 rounded-xl bg-white border border-slate-100 px-3 py-2 text-[11px] leading-relaxed">
                                <span class="font-bold text-slate-600" x-text="change.label"></span>
                                <span class="text-slate-700">
                                    <span class="text-rose-600/80" x-text="change.before"></span>
                                    <span class="mx-1 text-slate-400">←</span>
                                    <span class="text-emerald-700 font-semibold" x-text="change.after"></span>
                                </span>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="!confirmBox.changes || confirmBox.changes.length === 0">
                    <div class="rounded-2xl bg-amber-50 border border-amber-200/70 px-3 py-2 text-[11px] text-amber-800">
                        تغییری برای نمایش وجود ندارد. با این حال می‌توانید ذخیره را تأیید کنید.
                    </div>
                </template>
            </div>

            <footer class="px-5 sm:px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" @click="cancelConfirm()" :disabled="confirmBox.saving"
                        class="px-4 py-2 rounded-2xl bg-white border border-slate-200 text-slate-600 text-[11px] font-bold hover:bg-slate-100 disabled:opacity-50 transition">انصراف</button>
                <button type="button" @click="confirmSave()" :disabled="confirmBox.saving"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-emerald-600 text-white text-[11px] font-bold hover:bg-emerald-700 disabled:opacity-60 transition">
                    <span x-show="confirmBox.saving" class="w-3.5 h-3.5 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                    <span x-text="confirmBox.saving ? 'در حال ذخیره...' : 'تأیید و ذخیره'"></span>
                </button>
            </footer>
        </div>
    </div>

    <!-- ================= نوتیفیکیشن ================= -->
    <div x-show="toast.show" x-cloak x-transition
         class="fixed bottom-4 inset-x-4 sm:inset-x-auto sm:left-6 sm:bottom-6 z-[80] max-w-sm">
        <div class="rounded-2xl bg-slate-900 text-white px-4 py-3 shadow-xl text-xs font-semibold flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-white/15 flex items-center justify-center text-[10px]">✓</span>
            <span x-text="toast.message"></span>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views/access-levels/index.blade.php ENDPATH**/ ?>