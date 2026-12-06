<?php $__env->startSection('title', 'پنل مدیریت CRM | مخصوص برنامه‌نویس'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="adminApp" x-cloak class="min-h-screen flex flex-col">

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">

        <!-- هدر اختصاصی پنل مدیریت -->
        <section class="bg-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-emerald-300 text-xs font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        پنل برنامه‌نویس
                    </span>
                    <span class="text-xs text-slate-400" x-text="todayLabel"></span>
                </div>
                <h1 class="text-2xl font-extrabold">مدیریت کامل داشبورد کارفرما</h1>
                <p class="text-xs sm:text-sm text-slate-300">هر تغییری در این پنل مستقیماً در دیتابیس ذخیره و در صفحه اصلی کارفرما نمایش داده می‌شود.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button @click="adminTab = 'tasks'" :class="adminTab === 'tasks' ? 'bg-white text-slate-900' : 'bg-white/10 text-slate-200 hover:bg-white/15'" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition">
                    تسک‌ها (<span x-text="tasks.length"></span>)
                </button>
                <button @click="adminTab = 'issues'" :class="adminTab === 'issues' ? 'bg-white text-slate-900' : 'bg-white/10 text-slate-200 hover:bg-white/15'" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition">
                    مشکلات مشتریان (<span x-text="customerIssues.length"></span>)
                </button>
                <button @click="adminTab = 'ideas'" :class="adminTab === 'ideas' ? 'bg-white text-slate-900' : 'bg-white/10 text-slate-200 hover:bg-white/15'" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition">
                    ایده‌ها (<span x-text="ideas.length"></span>)
                </button>
                <button @click="adminTab = 'reports'" :class="adminTab === 'reports' ? 'bg-white text-slate-900' : 'bg-white/10 text-slate-200 hover:bg-white/15'" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition">
                    گزارش‌ها (<span x-text="reports.length"></span>)
                </button>
                <?php if($brandViewable ?? true): ?>
                <a href="<?php echo e(route('brand-policies.index')); ?>" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition bg-white/10 text-slate-200 hover:bg-white/15">
                    سیاست برند
                </a>
                <?php endif; ?>
                <a href="<?php echo e(route('access-levels.index')); ?>" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition bg-white/10 text-slate-200 hover:bg-white/15">
                    سطوح دسترسی
                </a>
            </div>
        </section>

        <!-- تب ۱: مدیریت تسک‌ها -->
        <section x-show="adminTab === 'tasks'" class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <input type="text" x-model="taskSearch" placeholder="جستجو در تسک‌ها..."
                           class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-xs focus:border-slate-900 focus:outline-none w-52">
                    <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-2xl">
                        <button @click="taskFilter = 'all'" :class="taskFilter === 'all' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-3 py-1 rounded-xl text-xs font-semibold">همه</button>
                        <button @click="taskFilter = 'active'" :class="taskFilter === 'active' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-3 py-1 rounded-xl text-xs font-semibold">در حال اجرا</button>
                        <button @click="taskFilter = 'done'" :class="taskFilter === 'done' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500'" class="px-3 py-1 rounded-xl text-xs font-semibold">تکمیل‌شده</button>
                    </div>
                </div>
                <button @click="openModal('task')" class="px-4 py-2.5 rounded-2xl bg-slate-900 text-white text-xs sm:text-sm font-semibold hover:bg-slate-800 transition shrink-0">+ افزودن تسک</button>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <template x-for="task in filteredAdminTasks" :key="task.id">
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                        <div class="space-y-3 flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <input type="text" x-model="task.title" @change="updateTask(task)"
                                       class="text-base font-bold text-slate-900 bg-transparent border-b border-transparent hover:border-slate-200 focus:border-slate-900 focus:outline-none pb-0.5 flex-1">
                                <button @click="toggleTaskDone(task)"
                                        :class="task.isDone ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                        class="px-3 py-1 rounded-xl text-xs font-semibold transition shrink-0"
                                        x-text="task.isDone ? '✓ تکمیل شده' : 'در حال اجرا'"></button>
                            </div>

                            <input type="text" x-model="task.description" @change="updateTask(task)" placeholder="توضیح کوتاه تسک..."
                                   class="w-full text-xs text-slate-500 bg-slate-50/70 rounded-xl px-3 py-2 border border-transparent focus:border-slate-300 focus:bg-white focus:outline-none">

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="text-xs text-slate-400">سایز کارت:</span>
                                <template x-for="sz in ['large', 'medium', 'small']" :key="sz">
                                    <button @click="task.size = sz; updateTask(task)"
                                            :class="task.size === sz ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                            class="px-3 py-1 rounded-xl text-xs font-medium transition" x-text="sizeLabel(sz)"></button>
                                </template>
                            </div>

                            <!-- زیرتسک‌های آکاردئونی در پنل ادمین -->
                            <div class="pt-3 mt-2 border-t border-slate-100 space-y-2">
                                <button type="button" @click="toggleSubtasksAccordion(task.id)"
                                        class="w-full flex items-center justify-between text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 px-3 py-2 rounded-xl transition">
                                    <span>زیرتسک‌ها (<span x-text="completedSubtasksCount(task) + '/' + (task.subtasks || []).length"></span>)</span>
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="isSubtasksOpen(task.id) ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>

                                <div x-show="isSubtasksOpen(task.id)" x-transition class="space-y-2 pt-1">
                                    <div x-show="task.subtasks && task.subtasks.length" class="space-y-1.5 max-h-56 overflow-y-auto pl-1">
                                        <template x-for="sub in task.subtasks" :key="sub.id">
                                            <div class="flex items-center justify-between gap-2 bg-slate-50 rounded-xl px-3 py-1.5 border border-slate-100">
                                                <button type="button" @click="toggleSubtask(task, sub)" class="flex items-center gap-2 text-xs text-right flex-1 min-w-0">
                                                    <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] shrink-0"
                                                          :class="sub.isDone ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-300 text-transparent'">✓</span>
                                                    <span class="truncate" :class="sub.isDone ? 'line-through text-slate-400' : 'text-slate-700 font-medium'" x-text="sub.title"></span>
                                                </button>
                                                <button type="button" @click="deleteSubtask(task, sub.id)" class="text-[11px] text-rose-400 hover:text-rose-600 px-1.5">✕</button>
                                            </div>
                                        </template>
                                    </div>
                                    <form @submit.prevent="addSubtask(task)" class="flex items-center gap-2">
                                        <input type="text" x-model="subtaskInputs[task.id]" placeholder="+ افزودن زیرتسک جدید..."
                                               class="flex-1 min-w-0 text-xs bg-slate-50 rounded-xl px-3 py-2 border border-slate-200/80 focus:bg-white focus:border-slate-900 focus:outline-none">
                                        <button type="submit" class="px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 shrink-0">+ افزودن</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- اسلایدر درصد -->
                        <div class="lg:w-72 space-y-2 bg-slate-50 p-4 rounded-2xl border border-slate-100 shrink-0">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-600">درصد پیشرفت</span>
                                <span class="text-base font-extrabold text-slate-900 tabular-nums" x-text="task.progress + '٪'"></span>
                            </div>
                            <input type="range" min="0" max="100" step="1" x-model.number="task.progress" @change="syncTaskProgress(task)" class="w-full minimal-slider">
                            <div class="flex items-center justify-between pt-1">
                                <div class="flex gap-1.5">
                                    <button @click="task.progress = 25; syncTaskProgress(task)" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 text-[10px] font-semibold">۲۵٪</button>
                                    <button @click="task.progress = 50; syncTaskProgress(task)" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 text-[10px] font-semibold">۵۰٪</button>
                                    <button @click="task.progress = 100; syncTaskProgress(task)" class="px-2 py-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-semibold">۱۰۰٪</button>
                                </div>
                                <button @click="deleteTask(task.id)" class="text-xs text-rose-500 hover:bg-rose-50 font-medium px-2 py-1 rounded-lg">حذف</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <!-- تب ۲: مشکلات مشتریان -->
        <section x-show="adminTab === 'issues'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4 h-fit">
                <h2 class="text-base font-bold text-slate-900">ثبت تماس / مشکل جدید مشتری</h2>
                <form @submit.prevent="createIssue()" class="space-y-4">
                    <input type="text" x-model="newIssue.customerName" required placeholder="نام مشتری یا مجموعه"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                    <input type="text" x-model="newIssue.phone" placeholder="شماره تماس (اختیاری)"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                    <textarea rows="3" x-model="newIssue.issue" required placeholder="شرح مشکل گزارش‌شده..."
                              class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none"></textarea>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="newIssue.severity = 'high'" :class="newIssue.severity === 'high' ? 'bg-rose-600 text-white border-rose-600' : 'bg-slate-50 text-slate-600 border-slate-200'" class="py-2 rounded-2xl border text-xs font-semibold transition">فوری / حساس</button>
                        <button type="button" @click="newIssue.severity = 'normal'" :class="newIssue.severity === 'normal' ? 'bg-amber-500 text-white border-amber-500' : 'bg-slate-50 text-slate-600 border-slate-200'" class="py-2 rounded-2xl border text-xs font-semibold transition">عادی</button>
                    </div>
                    <button type="submit" class="w-full py-3 rounded-2xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">افزودن به لیست</button>
                </form>
            </div>
            <div class="lg:col-span-7 space-y-3">
                <template x-for="item in customerIssues" :key="item.id">
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full" :class="item.isResolved ? 'bg-emerald-500' : (item.severity === 'high' ? 'bg-rose-500' : 'bg-amber-400')"></span>
                                <h3 class="font-bold text-slate-900 text-sm" x-text="item.customerName"></h3>
                                <span x-show="item.phone" class="text-[11px] text-slate-400" dir="ltr" x-text="item.phone"></span>
                            </div>
                            <span class="text-[11px] text-slate-400" x-text="item.date"></span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed" x-text="item.issue"></p>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <button @click="toggleIssueResolved(item)" :class="item.isResolved ? 'bg-slate-100 text-slate-700' : 'bg-emerald-600 text-white'" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition"
                                    x-text="item.isResolved ? 'بازگشایی مجدد' : '✓ برطرف شد'"></button>
                            <button @click="deleteIssue(item.id)" class="text-xs text-rose-500 hover:bg-rose-50 px-3 py-1.5 rounded-xl">حذف</button>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <!-- تب ۳: ایده‌ها -->
        <section x-show="adminTab === 'ideas'" class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">ایده‌های ثبت‌شده</h2>
                <button @click="openModal('idea')" class="px-4 py-2.5 rounded-2xl bg-amber-100 text-amber-900 text-xs sm:text-sm font-semibold hover:bg-amber-200/70 transition">+ ثبت ایده</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="idea in ideas" :key="idea.id">
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base" x-text="idea.title"></h3>
                                <span class="px-2.5 py-1 rounded-xl text-[11px] font-semibold shrink-0" :class="idea.isDone ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" x-text="idea.isDone ? 'انجام شده' : 'در انتظار'"></span>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed" x-text="idea.description || 'بدون توضیحات'"></p>
                            <p class="text-[11px] text-slate-400" x-text="idea.date"></p>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100">
                            <div class="flex items-center gap-2">
                                <button @click="toggleIdeaDone(idea)" :class="idea.isDone ? 'bg-slate-100 text-slate-700' : 'bg-emerald-600 text-white'" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition"
                                        x-text="idea.isDone ? 'در انتظار' : 'انجام شده'"></button>
                                <button x-show="!idea.isDone" @click="convertIdeaToTask(idea)" class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100 transition">تبدیل به تسک</button>
                            </div>
                            <button @click="deleteIdea(idea.id)" class="text-xs text-rose-500 px-2 py-1">حذف</button>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <!-- تب ۴: گزارش‌های هفتگی -->
        <section x-show="adminTab === 'reports'" x-init="$nextTick(() => initReportEditor())" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4 h-fit">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900" x-text="newReport.id ? 'ویرایش گزارش هفتگی' : 'انتشار گزارش هفتگی جدید'"></h2>
                    <button type="button" x-show="newReport.id" @click="resetReportForm()" class="text-[11px] font-semibold text-rose-500 hover:text-rose-700">لغو ویرایش ✕</button>
                </div>
                <form @submit.prevent="saveReport()" class="space-y-4">
                    <input type="text" x-model="newReport.weekTitle" required placeholder="عنوان هفته (مثلاً: گزارش هفته اول آذر)"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none">
                    <input type="text" x-model="newReport.date" required placeholder="تاریخ گزارش (مثلاً: ۱۴۰۵/۰۹/۰۳)"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none">

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-semibold text-slate-500">خلاصه کوتاه مقاله (روی کارت نمای کارفرما نمایش داده می‌شود)</label>
                        <textarea rows="3" x-model="newReport.summary" required placeholder="خلاصه وضعیت هفته..."
                                  class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none"></textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-semibold text-slate-500">متن کامل مقاله (ویرایشگر حرفه‌ای — مخصوص حالت تمام‌صفحه)</label>
                        <div x-ref="reportEditor" class="bg-white rounded-2xl"></div>
                        <p class="text-[10px] text-slate-400">با نوار ابزار می‌توانید تیتر، لیست، بولد، ایتالیک، لینک و نقل‌قول اضافه کنید.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-semibold text-slate-500">دستاوردهای کلیدی (هر مورد در یک خط)</label>
                        <textarea rows="3" x-model="newReport.highlightsText" placeholder="دستاوردهای کلیدی (هر مورد در یک خط)"
                                  class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-2xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition"
                            x-text="newReport.id ? 'ذخیره تغییرات گزارش' : 'انتشار در نمای کارفرما'"></button>
                </form>
            </div>
            <div class="lg:col-span-7 space-y-3">
                <template x-for="rep in reports" :key="rep.id">
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="font-bold text-slate-900 text-sm" x-text="rep.weekTitle"></h3>
                                <span class="text-[11px] text-slate-400" x-text="rep.date"></span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button @click="editReport(rep)" class="text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-xl transition">ویرایش</button>
                                <button @click="deleteReport(rep.id)" class="text-xs text-rose-500 hover:bg-rose-50 px-3 py-1.5 rounded-xl">حذف</button>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-2" x-text="rep.summary"></p>
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] text-slate-400">
                            <span x-text="(rep.highlights || []).length + ' دستاورد'"></span>
                            <span>•</span>
                            <span :class="rep.content ? 'text-emerald-600 font-semibold' : ''" x-text="rep.content ? 'دارای متن کامل (تمام‌صفحه)' : 'بدون متن کامل'"></span>
                        </div>
                    </div>
                </template>
            </div>
        </section>

    </main>

    <?php echo $__env->make('partials.modal-toast', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\admin.blade.php ENDPATH**/ ?>