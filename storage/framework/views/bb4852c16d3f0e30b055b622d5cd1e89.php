<?php $__env->startSection('title', 'داشبورد پیگیری پروژه | نمای کارفرما'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="bossApp" x-cloak class="min-h-screen flex flex-col">

    <!-- هدر + نویگیشن بار دسکتاپ -->
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-sm shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                    </svg>
                </div>
                <div class="truncate">
                    <h1 class="text-sm sm:text-base font-bold text-slate-900 truncate">داشبورد پیگیری پروژه</h1>
                    <div class="flex items-center gap-1.5 text-xs text-slate-500">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse-soft"></span>
                        <span>آپدیت زنده</span>
                        <span class="hidden sm:inline text-slate-300">•</span>
                        <span class="hidden sm:inline" x-text="todayLabel"></span>
                    </div>
                </div>
            </div>

            <!-- نویگیشن بار دسکتاپ -->
            <nav class="hidden md:flex items-center gap-1 bg-slate-100/90 p-1 rounded-2xl border border-slate-200/70">
                <button @click="scrollToSection('tasks')"
                        :class="activeSection === 'tasks' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">تسک‌ها</button>
                <button @click="scrollToSection('issues')"
                        :class="activeSection === 'issues' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition flex items-center gap-1.5">
                    <span>مشکلات مشتریان</span>
                    <span x-show="unresolvedIssuesCount > 0" class="px-1.5 py-0.2 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold" x-text="unresolvedIssuesCount"></span>
                </button>
                <button @click="scrollToSection('reports')"
                        :class="activeSection === 'reports' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">گزارش هفتگی</button>
                <?php if($brandViewable ?? true): ?>
                <a href="<?php echo e(route('brand-policies.index')); ?>"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition text-slate-600 hover:text-slate-900 hover:bg-white/70">سیاست برند</a>
                <?php endif; ?>
                <a href="<?php echo e(route('access-levels.index')); ?>"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition text-slate-600 hover:text-slate-900 hover:bg-white/70">سطوح دسترسی</a>
                <button @click="scrollToSection('history')"
                        :class="activeSection === 'history' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">تاریخچه</button>
            </nav>

            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-slate-100 text-slate-700 text-xs font-semibold shrink-0">
                <span>پیشرفت کل:</span>
                <span class="font-extrabold text-slate-900 tabular-nums" x-text="overallProgress + '٪'"></span>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-24 md:pb-12 space-y-10">

        <!-- نوار خوش‌آمدگویی و دکمه‌های ثبت سریع -->
        <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
            <div class="space-y-2">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">وضعیت زنده پروژه‌ها و تسک‌ها</h2>
                <p class="text-sm text-slate-500 max-w-xl leading-relaxed">
                    ابعاد هر کارت بر اساس <strong class="text-slate-700 font-semibold">میزان اهمیت و اولویت</strong> آن تنظیم شده است. می‌توانید تسک یا ایده جدیدی ثبت کنید تا مستقیماً وارد صف اجرا شود.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <button @click="openModal('task')" class="group flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 active:scale-95 transition-all shadow-sm">
                    <span class="w-5 h-5 rounded-lg bg-white/15 flex items-center justify-center group-hover:rotate-90 transition-transform duration-300">+</span>
                    <span>تسک جدید</span>
                </button>
                <button @click="openModal('idea')" class="group flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-amber-50 text-amber-900 border border-amber-200/80 text-sm font-semibold hover:bg-amber-100/80 active:scale-95 transition-all">
                    <span class="w-5 h-5 rounded-lg bg-amber-200/70 flex items-center justify-center">💡</span>
                    <span>+ ایده جدید</span>
                </button>
            </div>
        </section>

        <!-- بخش ۱: تسک‌های در حال اجرا -->
        <section id="tasks" class="scroll-mt-24 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="inline-flex items-center gap-1 bg-slate-100 p-1 rounded-2xl self-start">
                    <button type="button" @click="taskTab = 'active'"
                            :class="taskTab === 'active' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition">
                        <span>تسک‌های در حال اجرا</span>
                        <span class="px-1.5 py-0.5 rounded-full bg-slate-200/80 text-slate-700 text-[10px] tabular-nums" x-text="activeTasks.length"></span>
                    </button>
                    <button type="button" @click="taskTab = 'done'"
                            :class="taskTab === 'done' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition">
                        <span>تسک‌های انجام شده</span>
                        <span class="px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] tabular-nums" x-text="completedTasks.length"></span>
                    </button>
                </div>
                <div class="hidden sm:flex items-center gap-4 text-xs text-slate-400">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-900"></span>حیاتی (بزرگ)</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>مهم (متوسط)</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>عادی (کوچک)</span>
                </div>
            </div>

            <div x-show="taskTab === 'active'" class="space-y-4">
            <template x-if="activeTasks.length === 0">
                <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center space-y-2">
                    <p class="text-slate-600 font-semibold">در حال حاضر تمام تسک‌ها تکمیل شده‌اند!</p>
                    <p class="text-xs text-slate-400">از دکمه «+ تسک جدید» برای ثبت مورد جدید استفاده کنید.</p>
                </div>
            </template>

            <div class="grid grid-cols-1 md:grid-cols-6 grid-flow-dense gap-4 sm:gap-5 items-start">
                <template x-for="task in sortedActiveTasks" :key="task.id">
                    <article
                        :class="{
                            'md:col-span-3 md:row-span-2 p-6 sm:p-8 bg-white border-slate-200/90 shadow-sm hover:shadow-md': task.size === 'large',
                            'md:col-span-3 p-5 sm:p-6 bg-white border-slate-200/80 shadow-sm hover:shadow-md': task.size === 'medium',
                            'md:col-span-2 p-4 sm:p-5 bg-white/90 border-slate-200/70 hover:bg-white hover:shadow-sm': task.size === 'small'
                        }"
                        class="group rounded-3xl border transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between animate-fade-up relative overflow-hidden">

                        <div class="absolute top-0 inset-x-0 h-1"
                             :class="{'bg-slate-900': task.size === 'large', 'bg-indigo-500': task.size === 'medium', 'bg-emerald-500': task.size === 'small'}"></div>

                        <div class="flex items-start justify-between gap-2 mb-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold" :class="sizeBadgeClass(task.size)">
                                <span class="w-1.5 h-1.5 rounded-full" :class="sizeDotClass(task.size)"></span>
                                <span x-text="sizeLabel(task.size)"></span>
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium" x-text="task.updatedAt"></span>
                        </div>

                        <div :class="task.size === 'large' ? 'flex-col sm:flex-row items-start sm:items-center gap-6 my-3' : 'flex-row items-center gap-4 my-1'"
                             class="flex justify-between">
                            <div class="space-y-1.5 flex-1 min-w-0">
                                <h4 :class="{'text-xl sm:text-2xl font-extrabold': task.size === 'large', 'text-base sm:text-lg font-bold': task.size === 'medium', 'text-sm font-bold': task.size === 'small'}"
                                    class="text-slate-900 leading-snug" x-text="task.title"></h4>
                                <p x-show="task.description" class="text-xs text-slate-500 leading-relaxed line-clamp-2" x-text="task.description"></p>
                            </div>

                            <div class="relative shrink-0 flex items-center justify-center" :style="`width:${ringSize(task.size)}px;height:${ringSize(task.size)}px`">
                                <svg :width="ringSize(task.size)" :height="ringSize(task.size)">
                                    <circle :cx="ringSize(task.size)/2" :cy="ringSize(task.size)/2" :r="ringRadius(task.size)"
                                            fill="transparent" stroke="#E2E8F0" :stroke-width="ringStroke(task.size)" />
                                    <circle class="progress-ring-circle"
                                            :cx="ringSize(task.size)/2" :cy="ringSize(task.size)/2" :r="ringRadius(task.size)"
                                            fill="transparent" :stroke="progressColor(task.progress, task.size)"
                                            :stroke-width="ringStroke(task.size)" stroke-linecap="round"
                                            :stroke-dasharray="ringCircumference(task.size)"
                                            :stroke-dashoffset="ringOffset(task.size, task.progress)" />
                                </svg>
                                <span :class="task.size === 'large' ? 'text-xl font-extrabold' : (task.size === 'medium' ? 'text-sm font-bold' : 'text-xs font-bold')"
                                      class="absolute text-slate-900 tabular-nums" x-text="task.progress + '٪'"></span>
                            </div>
                        </div>

                        <!-- نوار پیشرفت + زیرتسک‌های آکاردئونی -->
                        <div class="mt-4 pt-3.5 border-t border-slate-100 space-y-2.5">
                            <div class="flex items-center justify-between gap-2.5">
                                <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-700"
                                         :style="`width:${task.progress}%;background-color:${progressColor(task.progress, task.size)}`"></div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <!-- دکمه آکاردئون زیرتسک‌ها -->
                                    <button type="button"
                                            x-show="task.subtasks && task.subtasks.length"
                                            @click="toggleSubtasksAccordion(task.id)"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-[11px] font-semibold text-slate-600 transition">
                                        <span class="tabular-nums" x-text="completedSubtasksCount(task) + '/' + task.subtasks.length + ' زیرتسک'"></span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="isSubtasksOpen(task.id) ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                        </svg>
                                    </button>
                                    <button type="button" @click="toggleSubtaskBox(task.id)" title="افزودن زیرتسک"
                                            :class="openSubtaskTaskId === task.id ? 'bg-slate-900 text-white rotate-45' : 'bg-slate-100 text-slate-600 hover:bg-slate-900 hover:text-white'"
                                            class="w-7 h-7 rounded-xl flex items-center justify-center text-sm font-bold transition-all">+</button>
                                </div>
                            </div>

                            <form x-show="openSubtaskTaskId === task.id" x-transition @submit.prevent="addSubtask(task)" class="flex items-center gap-2">
                                <input type="text" x-model="subtaskInputs[task.id]" placeholder="عنوان تسک ریز جدید..."
                                       class="flex-1 min-w-0 rounded-xl bg-slate-50 border border-slate-200 px-3 py-1.5 text-xs focus:bg-white focus:border-slate-900 focus:outline-none">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 shrink-0">ثبت</button>
                            </form>

                            <!-- لیست آکاردئونی زیرتسک‌ها (به‌صورت پیش‌فرض بسته) -->
                            <div x-show="isSubtasksOpen(task.id) && task.subtasks && task.subtasks.length"
                                 x-transition
                                 class="space-y-1.5 pt-1 max-h-48 overflow-y-auto pl-1">
                                <template x-for="sub in task.subtasks" :key="sub.id">
                                    <div class="flex items-center gap-2 text-xs bg-slate-50/80 px-2.5 py-1.5 rounded-xl border border-slate-100">
                                        <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] shrink-0"
                                              :class="sub.isDone ? 'bg-emerald-100 text-emerald-700 font-bold' : 'bg-white border border-slate-300 text-transparent'">✓</span>
                                        <span class="truncate" :class="sub.isDone ? 'line-through text-slate-400' : 'text-slate-700'" x-text="sub.title"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <?php echo $__env->make('partials.task-update', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </article>
                </template>
            </div>
            </div>

            <!-- تب تسک‌های انجام شده + فیلتر زمانی -->
            <div x-show="taskTab === 'done'" x-cloak class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="inline-flex items-center gap-1 bg-slate-100 p-1 rounded-2xl self-start">
                        <button type="button" @click="doneRange = 'today'"
                                :class="doneRange === 'today' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">امروز</button>
                        <button type="button" @click="doneRange = 'week'"
                                :class="doneRange === 'week' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">این هفته</button>
                        <button type="button" @click="doneRange = 'month'"
                                :class="doneRange === 'month' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition">این ماه</button>
                    </div>
                    <p class="text-[11px] text-slate-400">
                        فیلتر بر اساس <span class="font-semibold text-slate-600">زمان تکمیل تسک</span>
                    </p>
                </div>

                <template x-if="sortedCompletedTasks.length === 0">
                    <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center space-y-2">
                        <p class="text-slate-600 font-semibold">در این بازه تسک انجام‌شده‌ای ثبت نشده است.</p>
                        <p class="text-xs text-slate-400">بازه زمانی دیگری را انتخاب کنید.</p>
                    </div>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5 items-start">
                    <template x-for="task in sortedCompletedTasks" :key="task.id">
                        <article class="group rounded-3xl border border-emerald-200/70 bg-white p-5 sm:p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 relative overflow-hidden">
                            <div class="absolute top-0 inset-x-0 h-1 bg-emerald-500"></div>

                            <div class="flex items-start justify-between gap-2 mb-3">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    انجام شده
                                </span>
                                <span class="text-[11px] text-slate-400 font-medium tabular-nums" x-text="'تکمیل: ' + formatDateTime(task.completedAt)"></span>
                            </div>

                            <h4 class="text-base font-bold text-slate-700 leading-snug" x-text="task.title"></h4>
                            <p x-show="task.description" class="text-xs text-slate-500 leading-relaxed mt-1.5 line-clamp-2" x-text="task.description"></p>

                            <div class="mt-3 flex items-center gap-2">
                                <div class="flex-1 h-1.5 bg-emerald-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500" style="width:100%"></div>
                                </div>
                                <span class="text-[11px] font-bold text-emerald-700">۱۰۰٪</span>
                                <button type="button" x-show="task.subtasks && task.subtasks.length"
                                        @click="toggleSubtasksAccordion(task.id)"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-[10px] font-semibold text-slate-600 transition">
                                    <span x-text="completedSubtasksCount(task) + '/' + task.subtasks.length + ' زیرتسک'"></span>
                                    <svg class="w-3 h-3 transition-transform duration-200" :class="isSubtasksOpen(task.id) ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                            </div>

                            <div x-show="isSubtasksOpen(task.id) && task.subtasks && task.subtasks.length"
                                 x-transition
                                 class="space-y-1.5 pt-2 max-h-40 overflow-y-auto">
                                <template x-for="sub in task.subtasks" :key="sub.id">
                                    <div class="flex items-center gap-2 text-[11px] bg-slate-50/80 px-2.5 py-1.5 rounded-xl border border-slate-100">
                                        <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] shrink-0"
                                              :class="sub.isDone ? 'bg-emerald-100 text-emerald-700 font-bold' : 'bg-white border border-slate-300 text-transparent'">✓</span>
                                        <span class="truncate" :class="sub.isDone ? 'line-through text-slate-400' : 'text-slate-700'" x-text="sub.title"></span>
                                    </div>
                                </template>
                            </div>

                            <?php echo $__env->make('partials.task-update', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </article>
                    </template>
                </div>
            </div>
        </section>

        <!-- بخش ۲: پیگیری مشکلات مشتریان -->
        <section id="issues" class="scroll-mt-24 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">📞</div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900">پیگیری مشکلات و تماس‌های مشتریان</h3>
                            <span x-show="unresolvedIssuesCount > 0" class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold"
                                  x-text="unresolvedIssuesCount + ' مورد باز'"></span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">لیست مشتریانی که بابت خطا یا مشکل در کار با سایت تماس گرفته‌اند</p>
                    </div>
                </div>
                <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-2xl self-start sm:self-auto">
                    <button @click="issuesFilter = 'all'" :class="issuesFilter === 'all' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">همه</button>
                    <button @click="issuesFilter = 'open'" :class="issuesFilter === 'open' ? 'bg-white text-rose-700 shadow-sm' : 'text-slate-500'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">در حال بررسی</button>
                    <button @click="issuesFilter = 'resolved'" :class="issuesFilter === 'resolved' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">برطرف شده</button>
                </div>
            </div>

            <template x-if="filteredIssues.length === 0">
                <div class="py-8 text-center text-xs text-slate-400">موردی در این بخش ثبت نشده است.</div>
            </template>

            <div class="divide-y divide-slate-100">
                <template x-for="item in filteredIssues" :key="item.id">
                    <div class="py-1">
                        <button type="button" @click="toggleIssue(item.id)"
                                class="w-full flex items-center justify-between gap-3 py-3 hover:bg-slate-50/80 -mx-3 px-3 rounded-2xl transition text-right">
                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0"
                                      :class="item.isResolved ? 'bg-emerald-500' : (item.severity === 'high' ? 'bg-rose-500 animate-pulse-soft' : 'bg-amber-400')"></span>
                                <div class="flex items-center gap-2 min-w-0 flex-1">
                                    <span class="text-sm font-bold text-slate-900 shrink-0" x-text="item.customerName"></span>
                                    <span x-show="item.phone" class="hidden sm:inline text-[11px] text-slate-400 font-medium shrink-0" dir="ltr" x-text="item.phone"></span>
                                    <span class="hidden sm:inline text-slate-300">|</span>
                                    <p class="text-xs sm:text-sm text-slate-600 truncate" x-text="item.issue"></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="hidden sm:inline text-[11px] text-slate-400" x-text="item.date"></span>
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold"
                                      :class="item.isResolved ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : (item.severity === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-200/60' : 'bg-amber-50 text-amber-700 border border-amber-200/60')"
                                      x-text="item.isResolved ? 'برطرف شده' : (item.severity === 'high' ? 'فوری • در حال بررسی' : 'در حال بررسی')"></span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="expandedIssues[item.id] ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </div>
                        </button>

                        <!-- جزئیات کامل مورد (بازشونده) -->
                        <div x-show="expandedIssues[item.id]" x-transition class="-mx-3 px-3 pb-4">
                            <div class="bg-slate-50/80 border border-slate-100 rounded-2xl p-4 space-y-3">
                                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[11px] text-slate-500">
                                    <span>تاریخ ثبت: <strong class="text-slate-700" x-text="item.date"></strong></span>
                                    <span x-show="item.phone">شماره تماس: <strong class="text-slate-700" dir="ltr" x-text="item.phone"></strong></span>
                                    <span>اولویت:
                                        <strong :class="item.severity === 'high' ? 'text-rose-600' : 'text-amber-600'"
                                                x-text="item.severity === 'high' ? 'فوری' : 'عادی'"></strong>
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed" x-text="item.issue"></p>
                                <div class="pt-2 border-t border-slate-200/70 flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-slate-500">وضعیت پیگیری</span>
                                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold"
                                          :class="item.isResolved ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : (item.severity === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-200/60' : 'bg-amber-50 text-amber-700 border border-amber-200/60')"
                                          x-text="item.isResolved ? 'برطرف شده' : (item.severity === 'high' ? 'فوری • در حال بررسی' : 'در حال بررسی')"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <!-- بخش ۳: گزارش هفتگی + آرشیو -->
        <section id="reports" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">گزارش هفتگی</h3>
                        <p class="text-xs text-slate-500" x-text="selectedReport ? selectedReport.weekTitle : 'گزارشی ثبت نشده'"></p>
                    </div>
                    <template x-if="selectedReport">
                        <div class="flex items-center gap-2">
                            <span class="px-3.5 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold" x-text="'تاریخ: ' + selectedReport.date"></span>
                            <button @click="printReport(selectedReport)" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                                <span>چاپ / PDF</span>
                            </button>
                            <button @click="openFullscreenReport(selectedReport)" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/>
                                </svg>
                                <span>نمایش تمام صفحه</span>
                            </button>
                        </div>
                    </template>
                </div>

                <template x-if="selectedReport">
                    <div class="space-y-5" :key="selectedReport.id">
                        <p class="text-sm sm:text-base text-slate-700 leading-8" x-text="selectedReport.summary"></p>
                        <div x-show="selectedReport.highlights && selectedReport.highlights.length" class="space-y-2.5">
                            <h4 class="text-xs font-bold text-slate-400">مهم‌ترین کارهای انجام شده</h4>
                            <ul class="space-y-2">
                                <template x-for="(item, idx) in selectedReport.highlights" :key="idx">
                                    <li class="flex items-start gap-2.5 text-sm text-slate-700 bg-slate-50/80 p-3 rounded-2xl border border-slate-100">
                                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                        <span x-text="item"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </template>
            </div>

            <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-bold text-slate-900">گزارش‌های گذشته</h4>
                    <span class="text-xs text-slate-400" x-text="reports.length + ' گزارش'"></span>
                </div>
                <div class="space-y-2 max-h-80 overflow-y-auto pl-1">
                    <template x-for="rep in reports" :key="rep.id">
                        <div @click="selectedReportId = rep.id"
                             :class="selectedReportId === rep.id ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'"
                             class="w-full text-right p-3.5 rounded-2xl transition flex items-center justify-between gap-2 cursor-pointer">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold truncate" x-text="rep.weekTitle"></p>
                                <p class="text-[11px] mt-0.5 opacity-70" x-text="rep.date"></p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" @click.stop="openFullscreenReport(rep)" title="نمایش تمام صفحه"
                                        :class="selectedReportId === rep.id ? 'bg-white/15 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                        class="w-7 h-7 rounded-xl text-[12px] font-semibold flex items-center justify-center shrink-0">⤢</button>
                                <button type="button" @click.stop="printReport(rep)" title="چاپ / PDF"
                                        :class="selectedReportId === rep.id ? 'bg-white/15 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                        class="px-2.5 py-1 rounded-xl text-[11px] font-semibold shrink-0">PDF</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- نمایش تمام‌صفحه مقاله‌ی گزارش -->
        <div x-show="fullscreenReport" x-cloak x-transition.opacity @keydown.escape.window="closeFullscreenReport()"
             class="fixed inset-0 z-[70] bg-slate-950/70 backdrop-blur-sm p-2 sm:p-6 overflow-y-auto">
            <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-2xl min-h-[80vh] flex flex-col overflow-hidden">
                <header class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-slate-100 px-5 sm:px-8 py-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 truncate" x-text="fullscreenReport?.weekTitle"></h3>
                        <p class="text-[11px] text-slate-400 mt-0.5" x-text="'تاریخ گزارش: ' + (fullscreenReport?.date || '')"></p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button @click="printReport(fullscreenReport)" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                            چاپ / PDF
                        </button>
                        <button @click="closeFullscreenReport()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">
                            بستن ✕
                        </button>
                    </div>
                </header>

                <div class="flex-1 px-5 sm:px-10 py-7 sm:py-10 space-y-7">
                    <div class="report-rich" x-html="fullscreenReport?.content || ('<p>' + (fullscreenReport?.summary || '') + '</p>')"></div>

                    <div x-show="fullscreenReport?.highlights?.length" class="space-y-3">
                        <h4 class="text-sm font-bold text-slate-900">کارهای انجام شده</h4>
                        <ul class="space-y-2">
                            <template x-for="(item, idx) in (fullscreenReport?.highlights || [])" :key="idx">
                                <li class="flex items-start gap-2.5 text-sm text-slate-700 bg-slate-50/80 p-3 rounded-2xl border border-slate-100">
                                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div class="pt-5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                        <span>متن کامل گزارش</span>
                        <button @click="closeFullscreenReport()" class="text-indigo-600 font-semibold hover:text-indigo-800">بازگشت به داشبورد</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- بخش ۴: تاریخچه با دراپ‌داون زیرتسک‌ها + صفحه‌بندی (Pagination) -->
        <section id="history" class="scroll-mt-24 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">تاریخچه تسک‌ها و ایده‌ها</h3>
                    <p class="text-xs text-slate-500 mt-1">وضعیت تمام درخواست‌ها، ایده‌ها و زیرتسک‌های انجام‌شده</p>
                </div>
                <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-2xl self-start sm:self-auto">
                    <button @click="setHistoryFilter('all')" :class="historyFilter === 'all' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">همه</button>
                    <button @click="setHistoryFilter('task')" :class="historyFilter === 'task' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">تسک‌ها</button>
                    <button @click="setHistoryFilter('idea')" :class="historyFilter === 'idea' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">ایده‌ها</button>
                    <button @click="setHistoryFilter('done')" :class="historyFilter === 'done' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">انجام‌شده‌ها</button>
                </div>
            </div>

            <template x-if="paginatedHistory.length === 0">
                <div class="py-8 text-center text-xs text-slate-400">موردی در تاریخچه وجود ندارد.</div>
            </template>

            <div class="divide-y divide-slate-100">
                <template x-for="item in paginatedHistory" :key="item.uid">
                    <div class="py-4 space-y-2.5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 -mx-3 px-3 py-1 rounded-2xl transition">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="w-9 h-9 rounded-2xl flex items-center justify-center shrink-0 mt-0.5 text-sm"
                                     :class="item.isDone ? 'bg-emerald-50 text-emerald-600' : (item.type === 'idea' ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-600')"
                                     x-text="item.isDone ? '✓' : (item.type === 'idea' ? '💡' : '⏱')"></div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold" :class="item.isDone ? 'line-through text-slate-400' : 'text-slate-900'" x-text="item.title"></span>
                                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-semibold"
                                              :class="item.type === 'idea' ? 'bg-amber-100/80 text-amber-800' : 'bg-indigo-50 text-indigo-700'"
                                              x-text="item.type === 'idea' ? 'ایده' : 'تسک'"></span>
                                    </div>
                                    <p x-show="item.description" class="text-xs text-slate-500 mt-1 line-clamp-1" x-text="item.description"></p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between sm:justify-end gap-2.5 shrink-0 pr-12 sm:pr-0">
                                <!-- دراپ‌داون نمایش زیرتسک‌ها در تاریخچه -->
                                <button type="button"
                                        x-show="item.type === 'task' && item.subtasks && item.subtasks.length"
                                        @click="toggleHistorySubtasks(item.uid)"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-[11px] font-semibold text-slate-700 transition">
                                    <span x-text="'زیرتسک‌ها (' + item.subtasks.length + ')'"></span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="expandedHistory[item.uid] ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>

                                <span class="text-[11px] text-slate-400" x-text="item.date"></span>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold"
                                      :class="item.isDone ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-slate-100 text-slate-600'"
                                      x-text="item.isDone ? 'انجام شده' : (item.type === 'task' ? item.progress + '٪ در جریان' : 'در حال بررسی')"></span>
                            </div>
                        </div>

                        <!-- پنل بازشونده زیرتسک‌ها داخل تاریخچه -->
                        <div x-show="expandedHistory[item.uid] && item.subtasks && item.subtasks.length"
                             x-transition
                             class="mr-12 bg-slate-50/90 border border-slate-200/70 rounded-2xl p-3 space-y-1.5">
                            <template x-for="sub in item.subtasks" :key="sub.id">
                                <div class="flex items-center gap-2 text-xs text-slate-700">
                                    <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] shrink-0"
                                          :class="sub.isDone ? 'bg-emerald-100 text-emerald-700 font-bold' : 'bg-white border border-slate-300 text-transparent'">✓</span>
                                    <span :class="sub.isDone ? 'line-through text-slate-400' : 'text-slate-700'" x-text="sub.title"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <!-- صفحه‌بندی (Pagination) تاریخچه -->
            <div x-show="historyTotalPages > 1" class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <span class="text-xs text-slate-500">
                    صفحه <strong class="text-slate-800" x-text="historyPage"></strong> از <strong class="text-slate-800" x-text="historyTotalPages"></strong>
                    (<span x-text="filteredHistory.length"></span> مورد)
                </span>
                <div class="flex items-center gap-1.5">
                    <button type="button" @click="if (historyPage > 1) historyPage--" :disabled="historyPage === 1"
                            class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40 transition">قبلی</button>
                    <template x-for="p in historyTotalPages" :key="p">
                        <button type="button" @click="historyPage = p"
                                :class="historyPage === p ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100'"
                                class="w-8 h-8 rounded-xl border text-xs font-bold transition tabular-nums" x-text="p"></button>
                    </template>
                    <button type="button" @click="if (historyPage < historyTotalPages) historyPage++" :disabled="historyPage === historyTotalPages"
                            class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40 transition">بعدی</button>
                </div>
            </div>
        </section>
    </main>

    <!-- نویگیشن بار پایین مخصوص موبایل -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200/80 px-2 py-2">
        <div class="grid grid-cols-6 gap-1 max-w-lg mx-auto">
            <button @click="scrollToSection('tasks')"
                    :class="activeSection === 'tasks' ? 'bg-slate-900 text-white' : 'text-slate-500'"
                    class="flex flex-col items-center justify-center py-1.5 rounded-2xl text-[11px] font-semibold transition">
                <span>📋</span><span>تسک‌ها</span>
            </button>
            <button @click="scrollToSection('issues')"
                    :class="activeSection === 'issues' ? 'bg-slate-900 text-white' : 'text-slate-500'"
                    class="relative flex flex-col items-center justify-center py-1.5 rounded-2xl text-[11px] font-semibold transition">
                <span>📞</span><span>مشتریان</span>
                <span x-show="unresolvedIssuesCount > 0" class="absolute top-1 left-2.5 w-2 h-2 rounded-full bg-rose-500"></span>
            </button>
            <button @click="scrollToSection('reports')"
                    :class="activeSection === 'reports' ? 'bg-slate-900 text-white' : 'text-slate-500'"
                    class="flex flex-col items-center justify-center py-1.5 rounded-2xl text-[11px] font-semibold transition">
                <span>📊</span><span>گزارش‌ها</span>
            </button>
            <?php if($brandViewable ?? true): ?>
            <a href="<?php echo e(route('brand-policies.index')); ?>"
               class="flex flex-col items-center justify-center py-1.5 rounded-2xl text-[11px] font-semibold transition text-slate-500 hover:text-slate-900">
                <span>🏷</span><span>سیاست برند</span>
            </a>
            <?php endif; ?>
            <a href="<?php echo e(route('access-levels.index')); ?>"
               class="flex flex-col items-center justify-center py-1.5 rounded-2xl text-[11px] font-semibold transition text-slate-500 hover:text-slate-900">
                <span>🔐</span><span>دسترسی‌ها</span>
            </a>
            <button @click="scrollToSection('history')"
                    :class="activeSection === 'history' ? 'bg-slate-900 text-white' : 'text-slate-500'"
                    class="flex flex-col items-center justify-center py-1.5 rounded-2xl text-[11px] font-semibold transition">
                <span>🕒</span><span>تاریخچه</span>
            </button>
        </div>
    </nav>

    <?php echo $__env->make('partials.modal-toast', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\boss.blade.php ENDPATH**/ ?>