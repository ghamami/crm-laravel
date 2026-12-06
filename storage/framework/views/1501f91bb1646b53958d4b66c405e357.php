<?php $__env->startSection('title', 'جدول سیاست فروش برندها | CRM'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="brandPolicyApp(<?php echo e(\Illuminate\Support\Js::from(['canEdit' => $canEdit, 'abilities' => $abilities, 'actor' => $actor, 'today' => $today])); ?>)"
     x-cloak @keydown.escape.window="onEscape()" class="min-h-screen flex flex-col bg-slate-50">

    <!-- ================= هدر ================= -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 sm:h-20 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-sm shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">جدول سیاست فروش برندها</h1>
                        <div class="flex items-center gap-1.5 text-[11px] text-slate-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span x-text="faNum(brands.length) + ' برند'"></span>
                            <span class="text-slate-300">•</span>
                            <span x-text="faNum(today)"></span>
                        </div>
                    </div>
                </div>

                <nav class="hidden lg:flex items-center gap-1 bg-slate-100/90 p-1 rounded-2xl border border-slate-200/70">
                    <button type="button" @click="tab = 'brands'"
                            :class="tab === 'brands' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">
                        برندها
                        <span class="mr-1 text-[10px] text-slate-400" x-text="faNum(brands.length)"></span>
                    </button>
                    <button type="button" @click="openLogs()"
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
                          :class="canEdit ? 'bg-emerald-50 text-emerald-700 border-emerald-200/70' : 'bg-slate-100 text-slate-500 border-slate-200'">
                        <span class="w-1.5 h-1.5 rounded-full" :class="canEdit ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                        <span x-text="canEdit ? 'ویرایش فعال' : 'فقط خواندنی'"></span>
                    </span>

                    <a x-show="!canEdit" href="<?php echo e($loginUrl ?? route('brand-policies.login')); ?>"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-slate-900 text-white text-[11px] font-bold hover:bg-slate-800 transition">
                        ورود برای ویرایش
                    </a>

                    <form x-show="canEdit" method="POST" action="<?php echo e($logoutUrl ?? route('brand-policies.logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-3 py-1.5 rounded-2xl bg-slate-100 text-slate-600 text-[11px] font-semibold hover:bg-slate-200 transition">خروج</button>
                    </form>

                    <a href="<?php echo e(route('access-levels.index')); ?>" class="hidden xl:inline-flex items-center gap-1 px-3 py-1.5 rounded-2xl bg-slate-900 text-white text-[11px] font-semibold hover:bg-slate-800 transition">
                        سطوح دسترسی
                    </a>
                    <a href="<?php echo e(route('boss.dashboard')); ?>" class="hidden md:inline-flex items-center gap-1 px-3 py-1.5 rounded-2xl bg-slate-100 text-slate-600 text-[11px] font-semibold hover:bg-slate-200 transition">
                        داشبورد
                    </a>
                </div>
            </div>

            <!-- نویگیشن موبایل -->
            <div class="lg:hidden flex items-center gap-1 bg-slate-100 p-1 rounded-2xl mb-3">
                <button type="button" @click="tab = 'brands'"
                        :class="tab === 'brands' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                        class="flex-1 px-3 py-2 rounded-xl text-xs font-bold transition">برندها</button>
                <button type="button" @click="openLogs()"
                        :class="tab === 'logs' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                        class="flex-1 px-3 py-2 rounded-xl text-xs font-bold transition">لاگ تغییرات</button>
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
                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold">Brand Policy</span>
                        <span class="text-[11px] text-slate-400">نسخه‌بندی + لاگ کامل تغییرات</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">سیاست تخفیف و شرایط فروش هر برند</h2>
                    <p class="text-xs text-slate-500 leading-relaxed max-w-2xl">
                        نوع پرداخت، تخفیف نقدی و چکی، شرایط ماهانه و چکی، پلکان تخفیف و مناسبت‌ها را یک‌جا مدیریت کنید.
                        هر ذخیره یک نسخه جدید می‌سازد و امکان مقایسه و بازگشت وجود دارد.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" x-show="canEdit" @click="openCreate()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                        <span class="text-base leading-none">+</span>
                        برند جدید
                    </button>
                </div>
            </div>

            <div class="lg:col-span-4 grid grid-cols-3 gap-2">
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 text-center">
                    <p class="text-[10px] text-slate-400 font-semibold">برندها</p>
                    <p class="text-xl font-extrabold text-slate-900 tabular-nums" x-text="faNum(brands.length)"></p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 text-center">
                    <p class="text-[10px] text-slate-400 font-semibold">مناسبت فعال</p>
                    <p class="text-xl font-extrabold text-emerald-600 tabular-nums" x-text="faNum(activeOccasionCount)"></p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 text-center">
                    <p class="text-[10px] text-slate-400 font-semibold">کل مناسبت‌ها</p>
                    <p class="text-xl font-extrabold text-indigo-600 tabular-nums" x-text="faNum(totalOccasions)"></p>
                </div>
            </div>
        </section>

        <!-- ================= نوار ابزار ================= -->
        <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 sm:p-4">
            <div class="flex flex-col xl:flex-row xl:items-center gap-3">
                <div class="relative flex-1 min-w-0">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">⌕</span>
                    <input type="text" x-model="search" placeholder="جستجوی نام برند یا کد سازمانی..."
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 pr-9 pl-3 py-2.5 text-xs focus:bg-white focus:border-slate-900 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:flex gap-2">
                    <select x-model="paymentFilter"
                            class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                        <option value="all">همه نوع پرداخت</option>
                        <option value="cash">فقط نقدی</option>
                        <option value="cheque">فقط چکی</option>
                        <option value="both">نقدی و چکی</option>
                    </select>
                    <select x-model="occasionFilter"
                            class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                        <option value="all">همه مناسبت‌ها</option>
                        <option value="active">دارای مناسبت فعال</option>
                        <option value="expired">مناسبت منقضی</option>
                        <option value="none">بدون مناسبت</option>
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
                    <label x-show="canEdit" class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600 select-none cursor-pointer">
                        <input type="checkbox" :checked="allFilteredSelected" @change="toggleSelectAll()"
                               class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                        انتخاب همه
                    </label>
                    <span class="text-[11px] text-slate-400" x-text="'نمایش ' + faNum(filteredBrands.length) + ' از ' + faNum(brands.length)"></span>
                </div>
            </div>
        </section>

        <!-- ================= نوار انتخاب گروهی ================= -->
        <div x-show="canBulk && selected.length > 0" x-transition
             class="sticky top-[4.5rem] sm:top-[5.5rem] z-30 bg-slate-900 text-white rounded-2xl px-4 py-3 shadow-lg flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-xs font-semibold">
                <span class="w-6 h-6 rounded-full bg-white/15 flex items-center justify-center text-[11px]" x-text="faNum(selected.length)"></span>
                <span>برند انتخاب شده</span>
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" @click="openBulk()" class="px-3 py-1.5 rounded-xl bg-amber-400 text-amber-950 text-[11px] font-bold hover:bg-amber-300 transition">تخفیف / مناسبت گروهی</button>
                <button type="button" @click="clearSelection()" class="px-3 py-1.5 rounded-xl bg-white/10 text-white text-[11px] font-semibold hover:bg-white/20 transition">لغو انتخاب</button>
            </div>
        </div>

        <!-- ================= تب برندها ================= -->
        <div x-show="tab === 'brands'" class="space-y-4">

            <div x-show="loading" class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center">
                <div class="w-8 h-8 rounded-full border-2 border-slate-200 border-t-slate-800 animate-spin mx-auto mb-3"></div>
                <p class="text-xs text-slate-500">در حال دریافت سیاست برندها...</p>
            </div>

            <template x-if="!loading && filteredBrands.length === 0">
                <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center space-y-2">
                    <p class="text-sm font-bold text-slate-700">برندی با این فیلتر پیدا نشد.</p>
                    <p class="text-xs text-slate-400">جستجو یا فیلترها را تغییر دهید.</p>
                </div>
            </template>

            <!-- نمای کارت -->
            <div x-show="!loading && filteredBrands.length > 0 && viewMode === 'cards'"
                 class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 items-start">
                <template x-for="brand in filteredBrands" :key="brand.id">
                    <article class="relative rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-300 p-5 flex flex-col gap-3 overflow-hidden">
                        <div class="absolute top-0 inset-x-0 h-1"
                             :class="brand.paymentType === 'cash' ? 'bg-emerald-500' : (brand.paymentType === 'cheque' ? 'bg-amber-400' : 'bg-indigo-500')"></div>

                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <label x-show="canBulk" class="shrink-0 -mr-1 cursor-pointer" title="انتخاب برای عملیات گروهی">
                                    <input type="checkbox" :checked="selected.includes(brand.id)" @change="toggleSelect(brand.id)"
                                           class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                                </label>
                                <div class="w-12 h-12 rounded-2xl overflow-hidden border border-slate-200/70 shrink-0">
                                    <img x-show="brand.logo" :src="brand.logo" :alt="brand.name" class="w-full h-full object-cover">
                                    <div x-show="!brand.logo" class="w-full h-full flex items-center justify-center text-lg font-extrabold text-white" :style="avatarStyle(brand)" x-text="brandInitial(brand.name)"></div>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-extrabold text-slate-900 truncate" x-text="brand.name"></h3>
                                    <p class="text-[11px] text-slate-400 font-mono truncate" dir="ltr" x-text="brand.orgCode"></p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full border text-[10px] font-bold shrink-0"
                                  :class="paymentClass(brand.paymentType)" x-text="paymentLabel(brand.paymentType)"></span>
                        </div>

                        <!-- مناسبت فعال -->
                        <template x-if="activeOccasion(brand)">
                            <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200/70 px-3 py-2 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="text-sm">🎉</span>
                                    <span class="text-[11px] font-bold text-emerald-800 truncate" x-text="activeOccasion(brand).title"></span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-[11px] font-extrabold text-emerald-700" x-text="pct(activeOccasion(brand).discountPercent)"></span>
                                    <span class="text-[10px] text-emerald-600/70" x-text="'تا ' + dateFa(activeOccasion(brand).endsAt)"></span>
                                </div>
                            </div>
                        </template>
                        <template x-if="!activeOccasion(brand)">
                            <div class="rounded-2xl bg-slate-50 border border-slate-100 px-3 py-2 text-[11px] text-slate-400">مناسبت فعالی ثبت نشده است</div>
                        </template>

                        <!-- شاخص‌ها -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                            <div class="rounded-2xl bg-emerald-50/60 border border-emerald-100 px-2 py-1.5 text-center">
                                <p class="text-[9px] text-emerald-700/70 font-semibold">نقدی</p>
                                <p class="text-xs font-extrabold text-emerald-700" x-text="pct(brand.cashDiscount)"></p>
                            </div>
                            <div class="rounded-2xl bg-amber-50/60 border border-amber-100 px-2 py-1.5 text-center">
                                <p class="text-[9px] text-amber-700/70 font-semibold">چکی</p>
                                <p class="text-xs font-extrabold text-amber-700" x-text="pct(brand.chequeDiscount)"></p>
                            </div>
                            <div class="rounded-2xl bg-sky-50/60 border border-sky-100 px-2 py-1.5 text-center">
                                <p class="text-[9px] text-sky-700/70 font-semibold">تغییر قیمت</p>
                                <p class="text-xs font-extrabold" :class="Number(brand.priceChangePercent) >= 0 ? 'text-sky-700' : 'text-rose-600'" x-text="signedPct(brand.priceChangePercent)"></p>
                            </div>
                            <div class="rounded-2xl bg-violet-50/60 border border-violet-100 px-2 py-1.5 text-center">
                                <p class="text-[9px] text-violet-700/70 font-semibold">ویژه</p>
                                <p class="text-xs font-extrabold text-violet-700" x-text="pct(brand.specialDiscount)"></p>
                            </div>
                        </div>

                        <!-- شرایط -->
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[10px] text-slate-500">
                            <span>چک <strong class="text-slate-700" x-text="faNum(brand.chequeTerms.durationDays) + ' روز'"></strong></span>
                            <span class="text-slate-300">•</span>
                            <span>حداقل خرید <strong class="text-slate-700" x-text="money(brand.monthlyTerms.minPurchase)"></strong></span>
                            <span class="text-slate-300">•</span>
                            <span>سقف <strong class="text-slate-700" x-text="money(brand.monthlyTerms.creditCeiling)"></strong></span>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="text-[10px] text-slate-400">نسخه <strong class="text-slate-600" x-text="faNum(brand.currentVersion)"></strong></span>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="openView(brand)" title="مشاهده"
                                        class="w-7 h-7 rounded-xl bg-slate-100 text-slate-600 text-[11px] font-bold hover:bg-slate-200 transition">👁</button>
                                <button type="button" x-show="canEdit" @click="openEdit(brand)" title="ویرایش"
                                        class="px-2.5 py-1 rounded-xl bg-slate-900 text-white text-[10px] font-bold hover:bg-slate-800 transition">ویرایش</button>
                                <button type="button" x-show="canCopy" @click="openCopy(brand)" title="کپی سیاست"
                                        class="w-7 h-7 rounded-xl bg-indigo-50 text-indigo-700 text-[11px] font-bold hover:bg-indigo-100 transition">⧉</button>
                                <button type="button" @click="openVersions(brand)" title="تاریخچه نسخه‌ها"
                                        class="w-7 h-7 rounded-xl bg-amber-50 text-amber-700 text-[11px] font-bold hover:bg-amber-100 transition">↺</button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <!-- نمای جدول -->
            <div x-show="!loading && filteredBrands.length > 0 && viewMode === 'table'"
                 class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[980px] text-right text-[11px]">
                        <thead class="bg-slate-50/80 text-slate-500">
                            <tr>
                                <th x-show="canBulk" class="px-3 py-3 font-semibold w-8"></th>
                                <th class="px-3 py-3 font-semibold">برند</th>
                                <th class="px-3 py-3 font-semibold">پرداخت</th>
                                <th class="px-3 py-3 font-semibold">نقدی</th>
                                <th class="px-3 py-3 font-semibold">چکی</th>
                                <th class="px-3 py-3 font-semibold">تغییر قیمت</th>
                                <th class="px-3 py-3 font-semibold">ویژه</th>
                                <th class="px-3 py-3 font-semibold">شرایط</th>
                                <th class="px-3 py-3 font-semibold">مناسبت فعال</th>
                                <th class="px-3 py-3 font-semibold">نسخه</th>
                                <th class="px-3 py-3 font-semibold">عملیات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="brand in filteredBrands" :key="'row-' + brand.id">
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td x-show="canBulk" class="px-3 py-3">
                                        <input type="checkbox" :checked="selected.includes(brand.id)" @change="toggleSelect(brand.id)"
                                               class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-2.5 min-w-[170px]">
                                            <div class="w-9 h-9 rounded-xl overflow-hidden border border-slate-200/70 shrink-0">
                                                <img x-show="brand.logo" :src="brand.logo" :alt="brand.name" class="w-full h-full object-cover">
                                                <div x-show="!brand.logo" class="w-full h-full flex items-center justify-center text-xs font-extrabold text-white" :style="avatarStyle(brand)" x-text="brandInitial(brand.name)"></div>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-900 truncate" x-text="brand.name"></p>
                                                <p class="text-[10px] text-slate-400 font-mono" dir="ltr" x-text="brand.orgCode"></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex px-2 py-0.5 rounded-full border text-[10px] font-bold" :class="paymentClass(brand.paymentType)" x-text="paymentLabel(brand.paymentType)"></span>
                                    </td>
                                    <td class="px-3 py-3 font-extrabold text-emerald-700" x-text="pct(brand.cashDiscount)"></td>
                                    <td class="px-3 py-3 font-extrabold text-amber-700" x-text="pct(brand.chequeDiscount)"></td>
                                    <td class="px-3 py-3 font-extrabold" :class="Number(brand.priceChangePercent) >= 0 ? 'text-sky-700' : 'text-rose-600'" x-text="signedPct(brand.priceChangePercent)"></td>
                                    <td class="px-3 py-3 font-extrabold text-violet-700" x-text="pct(brand.specialDiscount)"></td>
                                    <td class="px-3 py-3 text-slate-500 leading-5">
                                        <p>چک <span class="font-semibold text-slate-700" x-text="faNum(brand.chequeTerms.durationDays) + ' روز'"></span></p>
                                        <p class="text-[10px]">حداقل <span x-text="money(brand.monthlyTerms.minPurchase)"></span></p>
                                    </td>
                                    <td class="px-3 py-3">
                                        <template x-if="activeOccasion(brand)">
                                            <div>
                                                <p class="font-bold text-emerald-700" x-text="activeOccasion(brand).title"></p>
                                                <p class="text-[10px] text-emerald-600/70" x-text="pct(activeOccasion(brand).discountPercent) + ' • تا ' + dateFa(activeOccasion(brand).endsAt)"></p>
                                            </div>
                                        </template>
                                        <template x-if="!activeOccasion(brand)">
                                            <span class="text-slate-300">—</span>
                                        </template>
                                    </td>
                                    <td class="px-3 py-3 text-slate-500 tabular-nums" x-text="faNum(brand.currentVersion)"></td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="openView(brand)" class="px-2 py-1 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-bold hover:bg-slate-200">مشاهده</button>
                                            <button type="button" x-show="canEdit" @click="openEdit(brand)" class="px-2 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-bold hover:bg-slate-800">ویرایش</button>
                                            <button type="button" x-show="canCopy" @click="openCopy(brand)" class="px-2 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold hover:bg-indigo-100">کپی</button>
                                            <button type="button" @click="openVersions(brand)" class="px-2 py-1 rounded-lg bg-amber-50 text-amber-700 text-[10px] font-bold hover:bg-amber-100">تاریخچه</button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= تب لاگ تغییرات ================= -->
        <div x-show="tab === 'logs'" class="space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center gap-2">
                <div class="relative flex-1">
                    <input type="text" x-model="logSearch" placeholder="جستجو در برند، کاربر یا یادداشت..."
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/60 px-3 py-2.5 text-xs focus:bg-white focus:border-slate-900 focus:outline-none">
                </div>
                <select x-model="logAction" class="rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-600 focus:border-slate-900 focus:outline-none">
                    <option value="all">همه عملیات</option>
                    <option value="create">ایجاد</option>
                    <option value="save">ویرایش</option>
                    <option value="bulk">عملیات گروهی</option>
                    <option value="copy">کپی سیاست</option>
                    <option value="revert">بازگشت نسخه</option>
                    <option value="expire">غیرفعال‌سازی خودکار</option>
                </select>
                <button type="button" @click="loadLogs()" class="px-3 py-2.5 rounded-2xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">به‌روزرسانی</button>
            </div>

            <template x-if="filteredLogs.length === 0">
                <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-10 text-center text-xs text-slate-400">لاگی با این فیلتر ثبت نشده است.</div>
            </template>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-100">
                    <template x-for="log in filteredLogs" :key="log.id">
                        <div class="px-4 sm:px-5 py-3.5">
                            <button type="button" @click="toggleLog(log.id)" class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-right">
                                <div class="flex flex-wrap items-center gap-2 min-w-0">
                                    <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold" :class="actionClass(log.action)" x-text="log.actionLabel"></span>
                                    <span class="text-xs font-bold text-slate-800" x-text="log.brandName || '—'"></span>
                                    <span class="text-[11px] text-slate-400">توسط</span>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full border" :class="roleClass(log.actorRole)" x-text="log.actorName || 'سیستم'"></span>
                                    <span class="text-[10px] text-slate-400" x-text="log.note"></span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 text-[10px] text-slate-400">
                                    <span :title="formatDateTime(log.createdAt)" x-text="relativeTime(log.createdAt)"></span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="expandedLogs[log.id] ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </div>
                            </button>

                            <div x-show="expandedLogs[log.id]" x-transition class="mt-3 rounded-2xl bg-slate-50/80 border border-slate-100 p-3 space-y-2">
                                <template x-if="log.changes && log.changes.length">
                                    <div class="space-y-1.5">
                                        <template x-for="(change, idx) in log.changes" :key="'c-' + log.id + '-' + idx">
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

    <!-- ================= مودال ویرایش / مشاهده ================= -->
    <div x-show="modal === 'edit' && draft" x-cloak
         class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="max-w-4xl mx-auto my-2 sm:my-4 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-slate-100 px-5 sm:px-7 py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate"
                        x-text="draft.id ? (readOnlyDetail ? 'مشاهده سیاست برند' : 'ویرایش سیاست برند') : 'ایجاد برند جدید'"></h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        <span x-text="draft.name || 'برند بدون نام'"></span>
                        <span x-show="draft.id"> • نسخه <span x-text="faNum(draft.id ? (brands.find(b => b.id === draft.id)?.currentVersion || 1) : 1)"></span></span>
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border"
                          :class="readOnlyDetail ? 'bg-slate-100 text-slate-500 border-slate-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200/70'"
                          x-text="readOnlyDetail ? 'فقط خواندنی' : 'در حال ویرایش'"></span>
                    <button type="button" @click="closeModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
                </div>
            </header>

            <div class="p-5 sm:p-7 space-y-7 max-h-[calc(100vh-11rem)] overflow-y-auto">

                <!-- اطلاعات پایه -->
                <section class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-4 rounded-full bg-slate-900"></span>
                        <h4 class="text-xs font-bold text-slate-700">اطلاعات پایه</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-[auto,1fr,1fr] gap-4 items-start">
                        <div class="space-y-2">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-50">
                                <img x-show="draft.logo" :src="draft.logo" :alt="draft.name" class="w-full h-full object-cover">
                                <div x-show="!draft.logo" class="w-full h-full flex items-center justify-center text-2xl font-extrabold text-white" :style="avatarStyle(draft)" x-text="brandInitial(draft.name)"></div>
                            </div>
                            <template x-if="!readOnlyDetail">
                                <div class="space-y-1">
                                    <label class="block text-center cursor-pointer px-2 py-1 rounded-xl bg-slate-100 text-slate-600 text-[10px] font-bold hover:bg-slate-200 transition">
                                        بارگذاری لوگو
                                        <input type="file" accept="image/*" class="hidden" @change="handleLogo($event)">
                                    </label>
                                    <button type="button" x-show="draft.logo" @click="removeLogo()" class="w-full text-[10px] text-rose-500 font-semibold hover:text-rose-700">حذف لوگو</button>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">نام برند</label>
                            <input type="text" x-model="draft.name" :disabled="readOnlyDetail"
                                   class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-slate-900 focus:outline-none disabled:bg-slate-50 disabled:text-slate-500"
                                   placeholder="مثلاً: زرین">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">کد سازمانی</label>
                            <input type="text" x-model="draft.orgCode" :disabled="readOnlyDetail" dir="ltr"
                                   class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm font-mono focus:border-slate-900 focus:outline-none disabled:bg-slate-50 disabled:text-slate-500"
                                   placeholder="ZRN-1001">
                        </div>
                    </div>
                </section>

                <!-- پرداخت و تخفیف -->
                <section class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-4 rounded-full bg-indigo-500"></span>
                        <h4 class="text-xs font-bold text-slate-700">نوع پرداخت و تخفیف‌ها</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <template x-for="type in ['cash', 'cheque', 'both']" :key="'pt-' + type">
                            <button type="button" @click="if (!readOnlyDetail) { draft.paymentType = type; onPaymentTypeChange(); }"
                                    :disabled="readOnlyDetail"
                                    :class="draft.paymentType === type ? 'bg-slate-900 text-white border-slate-900 shadow-sm' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'"
                                    class="py-2.5 rounded-2xl border text-xs font-bold transition disabled:opacity-60">
                                <span x-text="paymentLabel(type)"></span>
                            </button>
                        </template>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تخفیف نقدی (٪)</label>
                            <input type="number" min="0" max="100" step="0.1" x-model.number="draft.cashDiscount"
                                   :disabled="readOnlyDetail || draft.paymentType === 'cheque'"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تخفیف چکی (٪)</label>
                            <input type="number" min="0" max="100" step="0.1" x-model.number="draft.chequeDiscount"
                                   :disabled="readOnlyDetail || draft.paymentType === 'cash'"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تغییر قیمت لیست (٪)</label>
                            <input type="number" min="-100" max="1000" step="0.1" x-model.number="draft.priceChangePercent"
                                   :disabled="readOnlyDetail"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تخفیف ویژه (٪)</label>
                            <input type="number" min="0" max="100" step="0.1" x-model.number="draft.specialDiscount"
                                   :disabled="readOnlyDetail"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none disabled:bg-slate-50 disabled:text-slate-400">
                        </div>
                    </div>
                </section>

                <!-- شرایط -->
                <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="rounded-3xl border border-slate-200/80 bg-slate-50/40 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-bold text-slate-700">شرایط ماهانه</h4>
                            <span class="text-[10px] text-slate-400">بدون چک</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="space-y-1">
                                <label class="text-[10px] font-semibold text-slate-500">حداقل خرید (تومان)</label>
                                <input type="number" min="0" step="100000" x-model.number="draft.monthlyTerms.minPurchase" :disabled="readOnlyDetail"
                                       class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-semibold text-slate-500">سقف اعتبار (تومان)</label>
                                <input type="number" min="0" step="100000" x-model.number="draft.monthlyTerms.creditCeiling" :disabled="readOnlyDetail"
                                       class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label class="text-[10px] font-semibold text-slate-500">پلکان تخفیف</label>
                                <button type="button" x-show="!readOnlyDetail" @click="addLadder('monthlyTerms')" class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800">+ افزودن پله</button>
                            </div>
                            <div class="grid grid-cols-[1fr,1fr,0.8fr,auto] gap-1.5 text-[9px] text-slate-400 px-1">
                                <span>از (تومان)</span><span>تا (تومان)</span><span>درصد</span><span></span>
                            </div>
                            <template x-for="(step, idx) in draft.monthlyTerms.discountLadder" :key="'ml-' + idx">
                                <div class="grid grid-cols-[1fr,1fr,0.8fr,auto] gap-1.5 items-center">
                                    <input type="number" min="0" step="100000" x-model.number="step.from" :disabled="readOnlyDetail" class="w-full rounded-xl border border-slate-200 px-2 py-1.5 text-[11px] focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    <input type="number" min="0" step="100000" x-model.number="step.to" :disabled="readOnlyDetail" class="w-full rounded-xl border border-slate-200 px-2 py-1.5 text-[11px] focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    <input type="number" min="0" max="100" step="0.1" x-model.number="step.percent" :disabled="readOnlyDetail" class="w-full rounded-xl border border-slate-200 px-2 py-1.5 text-[11px] focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    <button type="button" x-show="!readOnlyDetail" @click="removeLadder('monthlyTerms', idx)" class="w-7 h-7 rounded-lg bg-rose-50 text-rose-500 text-[11px] font-bold hover:bg-rose-100">✕</button>
                                </div>
                            </template>
                            <p x-show="draft.monthlyTerms.discountLadder.length === 0" class="text-[10px] text-slate-400 text-center py-1">پله‌ای تعریف نشده است.</p>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-slate-50/40 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-bold text-slate-700">شرایط چکی</h4>
                            <span class="text-[10px] text-slate-400">با چک</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="space-y-1">
                                <label class="text-[10px] font-semibold text-slate-500">مدت چک (روز)</label>
                                <input type="number" min="1" max="3650" x-model.number="draft.chequeTerms.durationDays" :disabled="readOnlyDetail"
                                       class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-semibold text-slate-500">حداقل خرید</label>
                                <input type="number" min="0" step="100000" x-model.number="draft.chequeTerms.minPurchase" :disabled="readOnlyDetail"
                                       class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-semibold text-slate-500">سقف اعتبار</label>
                                <input type="number" min="0" step="100000" x-model.number="draft.chequeTerms.creditCeiling" :disabled="readOnlyDetail"
                                       class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label class="text-[10px] font-semibold text-slate-500">پلکان تخفیف</label>
                                <button type="button" x-show="!readOnlyDetail" @click="addLadder('chequeTerms')" class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800">+ افزودن پله</button>
                            </div>
                            <div class="grid grid-cols-[1fr,1fr,0.8fr,auto] gap-1.5 text-[9px] text-slate-400 px-1">
                                <span>از (تومان)</span><span>تا (تومان)</span><span>درصد</span><span></span>
                            </div>
                            <template x-for="(step, idx) in draft.chequeTerms.discountLadder" :key="'cl-' + idx">
                                <div class="grid grid-cols-[1fr,1fr,0.8fr,auto] gap-1.5 items-center">
                                    <input type="number" min="0" step="100000" x-model.number="step.from" :disabled="readOnlyDetail" class="w-full rounded-xl border border-slate-200 px-2 py-1.5 text-[11px] focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    <input type="number" min="0" step="100000" x-model.number="step.to" :disabled="readOnlyDetail" class="w-full rounded-xl border border-slate-200 px-2 py-1.5 text-[11px] focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    <input type="number" min="0" max="100" step="0.1" x-model.number="step.percent" :disabled="readOnlyDetail" class="w-full rounded-xl border border-slate-200 px-2 py-1.5 text-[11px] focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    <button type="button" x-show="!readOnlyDetail" @click="removeLadder('chequeTerms', idx)" class="w-7 h-7 rounded-lg bg-rose-50 text-rose-500 text-[11px] font-bold hover:bg-rose-100">✕</button>
                                </div>
                            </template>
                            <p x-show="draft.chequeTerms.discountLadder.length === 0" class="text-[10px] text-slate-400 text-center py-1">پله‌ای تعریف نشده است.</p>
                        </div>
                    </div>
                </section>

                <!-- مناسبت‌ها -->
                <section class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-4 rounded-full bg-amber-400"></span>
                            <h4 class="text-xs font-bold text-slate-700">مناسبت‌ها و تخفیف مناسبتی</h4>
                        </div>
                        <button type="button" x-show="!readOnlyDetail" @click="addOccasion()" class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 text-[11px] font-bold hover:bg-amber-100 transition">+ مناسبت جدید</button>
                    </div>

                    <p class="text-[10px] text-slate-400">پس از رسیدن تاریخ پایان، مناسبت به‌صورت خودکار غیرفعال می‌شود. تاریخ‌ها شمسی هستند؛ نمونه: ۱۴۰۵/۰۹/۲۵</p>

                    <template x-if="draft.occasions.length === 0">
                        <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-center text-[11px] text-slate-400">مناسبتی تعریف نشده است.</div>
                    </template>

                    <div class="space-y-2">
                        <template x-for="(occasion, idx) in draft.occasions" :key="occasion._key">
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-3 space-y-2">
                                <div class="grid grid-cols-1 sm:grid-cols-[1fr,110px] gap-2">
                                    <div class="space-y-1">
                                        <label class="text-[10px] font-semibold text-slate-500">عنوان مناسبت</label>
                                        <input type="text" x-model="occasion.title" :disabled="readOnlyDetail" placeholder="مثلاً یلدا"
                                               class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[10px] font-semibold text-slate-500">تخفیف (٪)</label>
                                        <input type="number" min="0" max="100" step="0.1" x-model.number="occasion.discountPercent" :disabled="readOnlyDetail"
                                               class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-[1fr,1fr,auto] gap-2 items-end">
                                    <div class="space-y-1">
                                        <label class="text-[10px] font-semibold text-slate-500">شروع (شمسی)</label>
                                        <input type="text" x-model="occasion.startsAt" :disabled="readOnlyDetail" placeholder="۱۴۰۵/۰۹/۲۵" dir="ltr"
                                               class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[10px] font-semibold text-slate-500">پایان (شمسی)</label>
                                        <input type="text" x-model="occasion.endsAt" :disabled="readOnlyDetail" placeholder="۱۴۰۵/۱۰/۰۵" dir="ltr"
                                               class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs focus:border-slate-900 focus:outline-none disabled:bg-slate-50">
                                    </div>
                                    <button type="button" x-show="!readOnlyDetail" @click="removeOccasion(idx)" class="h-9 px-3 rounded-xl bg-rose-50 text-rose-600 text-[11px] font-bold hover:bg-rose-100">حذف</button>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <label class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-slate-500 cursor-pointer">
                                        <input type="checkbox" x-model="occasion.isActive" :disabled="readOnlyDetail" class="w-3.5 h-3.5 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                                        فعال باشد
                                    </label>
                                    <span x-show="occasion.status === 'expired'" class="text-[10px] font-bold text-slate-400">این مناسبت منقضی شده است</span>
                                    <span x-show="occasion.status === 'upcoming'" class="text-[10px] font-bold text-sky-600">شروع نشده است</span>
                                </div>
                            </div>
                        </template>
                    </div>
                </section>
            </div>

            <footer class="sticky bottom-0 bg-white/95 backdrop-blur border-t border-slate-100 px-5 sm:px-7 py-3.5 flex items-center justify-between gap-2">
                <span class="text-[10px] text-slate-400" x-show="draft.id">آخرین نسخه ثبت‌شده: <strong class="text-slate-600" x-text="faNum(brands.find(b => b.id === draft.id)?.currentVersion || 1)"></strong></span>
                <span class="text-[10px] text-slate-400" x-show="!draft.id">پس از ذخیره، نسخه ۱ ساخته می‌شود.</span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="closeModal()" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">انصراف</button>
                    <button type="button" x-show="!readOnlyDetail" @click="requestSave()" :disabled="confirming"
                            class="px-5 py-2.5 rounded-2xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 disabled:opacity-60 transition">
                        ذخیره تغییرات
                    </button>
                </div>
            </footer>
        </div>
    </div>

    <!-- ================= مودال کپی سیاست ================= -->
    <div x-show="modal === 'copy' && copySource" x-cloak
         class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="max-w-2xl mx-auto my-4 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="px-5 sm:px-7 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">کپی سیاست برند</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">کپی از «<span x-text="copySource.name"></span>» به برندهای دیگر</p>
                </div>
                <button type="button" @click="closeModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
            </header>

            <div class="p-5 sm:p-7 space-y-5 max-h-[calc(100vh-12rem)] overflow-y-auto">
                <div class="space-y-2">
                    <p class="text-[11px] font-bold text-slate-600">چه بخش‌هایی کپی شوند؟</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <label class="flex items-center gap-2 rounded-2xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-600 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" x-model="copyParts.discounts" class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                            تخفیف‌ها و نوع پرداخت
                        </label>
                        <label class="flex items-center gap-2 rounded-2xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-600 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" x-model="copyParts.terms" class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                            شرایط ماهانه و چکی
                        </label>
                        <label class="flex items-center gap-2 rounded-2xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-600 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" x-model="copyParts.occasions" class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                            مناسبت‌ها
                        </label>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold text-slate-600">برندهای مقصد</p>
                        <label class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-slate-500 cursor-pointer">
                            <input type="checkbox" :checked="filteredCopyTargets.length > 0 && filteredCopyTargets.every(b => copyTargets.includes(b.id))" @change="toggleAllCopyTargets()"
                                   class="w-3.5 h-3.5 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20">
                            انتخاب همه
                        </label>
                    </div>
                    <input type="text" x-model="copySearch" placeholder="جستجوی برند مقصد..."
                           class="w-full rounded-2xl border border-slate-200 px-3 py-2 text-xs focus:border-slate-900 focus:outline-none">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-64 overflow-y-auto pl-1">
                        <template x-for="brand in filteredCopyTargets" :key="'ct-' + brand.id">
                            <label class="flex items-center gap-2 rounded-2xl border px-3 py-2.5 cursor-pointer transition"
                                   :class="copyTargets.includes(brand.id) ? 'border-indigo-300 bg-indigo-50/60' : 'border-slate-200 bg-white hover:bg-slate-50'">
                                <input type="checkbox" :checked="copyTargets.includes(brand.id)" @change="toggleCopyTarget(brand.id)"
                                       class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/20">
                                <div class="w-8 h-8 rounded-lg overflow-hidden border border-slate-200/70 shrink-0">
                                    <img x-show="brand.logo" :src="brand.logo" :alt="brand.name" class="w-full h-full object-cover">
                                    <div x-show="!brand.logo" class="w-full h-full flex items-center justify-center text-[11px] font-extrabold text-white" :style="avatarStyle(brand)" x-text="brandInitial(brand.name)"></div>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold text-slate-800 truncate" x-text="brand.name"></p>
                                    <p class="text-[9px] text-slate-400 font-mono" dir="ltr" x-text="brand.orgCode"></p>
                                </div>
                            </label>
                        </template>
                    </div>
                </div>
            </div>

            <footer class="px-5 sm:px-7 py-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                <span class="text-[10px] text-slate-400"><span x-text="faNum(copyTargets.length)"></span> برند انتخاب شده</span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="closeModal()" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">انصراف</button>
                    <button type="button" @click="requestCopy()" class="px-5 py-2.5 rounded-2xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition">پیش‌نمایش و کپی</button>
                </div>
            </footer>
        </div>
    </div>

    <!-- ================= مودال عملیات گروهی ================= -->
    <div x-show="modal === 'bulk'" x-cloak
         class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="max-w-2xl mx-auto my-4 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="px-5 sm:px-7 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">عملیات گروهی</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">اعمال روی <span x-text="faNum(selected.length)"></span> برند انتخاب‌شده</p>
                </div>
                <button type="button" @click="closeModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
            </header>

            <div class="p-5 sm:p-7 space-y-5">
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="brand in selectedBrands" :key="'sb-' + brand.id">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600">
                            <span x-text="brand.name"></span>
                            <button type="button" @click="toggleSelect(brand.id)" class="text-slate-400 hover:text-rose-500">✕</button>
                        </span>
                    </template>
                </div>

                <div class="inline-flex items-center gap-1 bg-slate-100 p-1 rounded-2xl">
                    <button type="button" @click="bulkMode = 'discount'"
                            :class="bulkMode === 'discount' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                            class="px-4 py-1.5 rounded-xl text-xs font-bold transition">اعمال تخفیف</button>
                    <button type="button" @click="bulkMode = 'occasion'"
                            :class="bulkMode === 'occasion' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'"
                            class="px-4 py-1.5 rounded-xl text-xs font-bold transition">افزودن مناسبت</button>
                </div>

                <div x-show="bulkMode === 'discount'" class="space-y-3">
                    <p class="text-[11px] text-slate-500">فقط فیلدهایی را پر کنید که می‌خواهید روی همه برندها اعمال شوند. فیلد خالی تغییری نمی‌دهد.</p>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تخفیف نقدی (٪)</label>
                            <input type="number" min="0" max="100" step="0.1" x-model="bulkDiscount.cash" placeholder="بدون تغییر"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تخفیف چکی (٪)</label>
                            <input type="number" min="0" max="100" step="0.1" x-model="bulkDiscount.cheque" placeholder="بدون تغییر"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تخفیف ویژه (٪)</label>
                            <input type="number" min="0" max="100" step="0.1" x-model="bulkDiscount.special" placeholder="بدون تغییر"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تغییر قیمت لیست (٪)</label>
                            <input type="number" min="-100" max="1000" step="0.1" x-model="bulkDiscount.price" placeholder="بدون تغییر"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                    </div>
                </div>

                <div x-show="bulkMode === 'occasion'" class="space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-[1fr,120px] gap-3">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">عنوان مناسبت</label>
                            <input type="text" x-model="bulkOccasion.title" placeholder="مثلاً: یلدا"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">تخفیف (٪)</label>
                            <input type="number" min="0" max="100" step="0.1" x-model="bulkOccasion.percent"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">شروع (شمسی)</label>
                            <input type="text" x-model="bulkOccasion.starts" placeholder="۱۴۰۵/۰۹/۲۵" dir="ltr"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-semibold text-slate-500">پایان (شمسی)</label>
                            <input type="text" x-model="bulkOccasion.ends" placeholder="۱۴۰۵/۱۰/۰۵" dir="ltr"
                                   class="w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-400">این مناسبت به همه برندهای انتخاب‌شده اضافه می‌شود و پس از تاریخ پایان خودکار غیرفعال می‌شود.</p>
                </div>
            </div>

            <footer class="px-5 sm:px-7 py-3.5 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" @click="closeModal()" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">انصراف</button>
                <button type="button" @click="requestBulk()" class="px-5 py-2.5 rounded-2xl bg-amber-500 text-white text-xs font-bold hover:bg-amber-600 transition">پیش‌نمایش و اعمال</button>
            </footer>
        </div>
    </div>

    <!-- ================= مودال نسخه‌ها ================= -->
    <div x-show="modal === 'versions' && versionsBrand" x-cloak
         class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm p-2 sm:p-4 overflow-y-auto">
        <div class="max-w-3xl mx-auto my-4 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <header class="px-5 sm:px-7 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">تاریخچه نسخه‌های «<span x-text="versionsBrand.name"></span>»</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">نسخه فعلی: <span x-text="faNum(versionsBrand.currentVersion)"></span> • هر ذخیره یک نسخه جدید می‌سازد.</p>
                </div>
                <button type="button" @click="closeModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
            </header>

            <div class="p-4 sm:p-6 space-y-2 max-h-[calc(100vh-12rem)] overflow-y-auto">
                <div x-show="versionsLoading" class="py-10 text-center">
                    <div class="w-7 h-7 rounded-full border-2 border-slate-200 border-t-slate-800 animate-spin mx-auto mb-2"></div>
                    <p class="text-xs text-slate-400">در حال دریافت نسخه‌ها...</p>
                </div>

                <template x-if="!versionsLoading && versions.length === 0">
                    <div class="py-10 text-center text-xs text-slate-400">نسخه‌ای ثبت نشده است.</div>
                </template>

                <template x-for="version in versions" :key="'v-' + version.id">
                    <div class="rounded-2xl border border-slate-200/80 bg-white overflow-hidden">
                        <div class="p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-8 h-8 rounded-xl bg-slate-900 text-white flex items-center justify-center text-[11px] font-extrabold shrink-0" x-text="'v' + faNum(version.version)"></span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="text-xs font-bold text-slate-800" x-text="version.actionLabel"></span>
                                        <span x-show="version.isCurrent" class="px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[9px] font-bold">نسخه فعلی</span>
                                    </div>
                                    <p class="text-[10px] text-slate-400">
                                        <span x-text="version.actorName || 'سیستم'"></span>
                                        <span> • </span>
                                        <span x-text="formatDateTime(version.createdAt)"></span>
                                        <span x-show="version.note"> • </span>
                                        <span x-text="version.note"></span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" @click="toggleCompare(version)" class="px-2.5 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-[10px] font-bold hover:bg-slate-200 transition">مقایسه با قبلی</button>
                                <button type="button" x-show="canRevert && !version.isCurrent" @click="requestRevert(version)" class="px-2.5 py-1.5 rounded-xl bg-amber-50 text-amber-800 text-[10px] font-bold hover:bg-amber-100 transition">بازگشت</button>
                            </div>
                        </div>

                        <div x-show="compareVersionId === version.id" x-transition class="border-t border-slate-100 bg-slate-50/70 p-3 space-y-1.5">
                            <template x-if="version.changes && version.changes.length">
                                <div class="space-y-1.5">
                                    <template x-for="(change, idx) in version.changes" :key="'vc-' + version.id + '-' + idx">
                                        <div class="grid grid-cols-1 sm:grid-cols-[minmax(110px,170px),1fr] gap-1 text-[10px] leading-relaxed">
                                            <span class="font-bold text-slate-600" x-text="change.label"></span>
                                            <span>
                                                <span class="text-rose-600/80" x-text="change.before"></span>
                                                <span class="mx-1 text-slate-400">←</span>
                                                <span class="text-emerald-700 font-semibold" x-text="change.after"></span>
                                            </span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="!version.changes || version.changes.length === 0">
                                <p class="text-[10px] text-slate-400">نسخه اولیه است یا تغییری نسبت به نسخه قبلی ندارد.</p>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- ================= مودال تایید ================= -->
    <div x-show="confirmBox.open" x-cloak class="fixed inset-0 z-[80] bg-slate-900/60 backdrop-blur-sm p-3 sm:p-6 overflow-y-auto">
        <div class="max-w-xl mx-auto my-6 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-5 sm:p-6 space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg shrink-0">!</div>
                    <div class="min-w-0">
                        <h3 class="text-base font-extrabold text-slate-900">تأیید تغییرات</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5" x-text="confirmBox.title"></p>
                    </div>
                </div>

                <div class="max-h-72 overflow-y-auto space-y-3">
                    <template x-for="(group, gIdx) in confirmBox.groups" :key="'g-' + gIdx">
                        <div class="rounded-2xl border border-slate-200/80 overflow-hidden">
                            <div class="px-3 py-2 bg-slate-50 border-b border-slate-200/70">
                                <p class="text-[11px] font-bold text-slate-700" x-text="group.title"></p>
                            </div>
                            <div class="p-3 space-y-1.5">
                                <template x-for="(change, cIdx) in group.changes" :key="'ch-' + gIdx + '-' + cIdx">
                                    <div class="grid grid-cols-1 sm:grid-cols-[minmax(110px,160px),1fr] gap-1 text-[10px] leading-relaxed">
                                        <span class="font-bold text-slate-600" x-text="change.label"></span>
                                        <span>
                                            <span class="text-rose-600/80" x-text="change.before"></span>
                                            <span class="mx-1 text-slate-400">←</span>
                                            <span class="text-emerald-700 font-semibold" x-text="change.after"></span>
                                        </span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="rounded-2xl bg-amber-50/70 border border-amber-200/70 px-3 py-2 text-[10px] text-amber-800 leading-relaxed">
                    آیا از اعمال این تغییرات مطمئن هستید؟ با تأیید، یک نسخه جدید ساخته می‌شود و در صورت نیاز می‌توانید به نسخه قبلی برگردید.
                </div>
            </div>

            <div class="px-5 sm:px-6 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2">
                <span class="text-[10px] text-slate-400">عملیات در لاگ تغییرات ثبت می‌شود.</span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="cancelConfirm()" :disabled="confirmBox.busy"
                            class="px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-100 disabled:opacity-60 transition">انصراف</button>
                    <button type="button" @click="runConfirm()" :disabled="confirmBox.busy"
                            class="px-5 py-2.5 rounded-2xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 disabled:opacity-60 transition inline-flex items-center gap-2">
                        <span x-show="confirmBox.busy" class="w-3.5 h-3.5 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                        <span x-text="confirmBox.busy ? 'در حال ذخیره...' : 'تأیید و ذخیره'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div x-show="toast.show" x-transition
         class="fixed bottom-5 left-5 z-[90] bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-lg text-xs sm:text-sm font-medium flex items-center gap-2.5 max-w-[calc(100vw-2.5rem)]">
        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <span x-text="toast.message"></span>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\brand-policies\index.blade.php ENDPATH**/ ?>