<div x-show="modalOpen" x-transition.opacity
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div @click.outside="modalOpen = false" x-transition
         class="bg-white w-full max-w-md rounded-3xl p-6 sm:p-7 shadow-xl border border-slate-100 space-y-5">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-slate-900" x-text="modalType === 'task' ? 'ثبت تسک جدید' : 'ثبت ایده جدید 💡'"></h3>
            <button @click="modalOpen = false" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center transition">✕</button>
        </div>

        <form x-show="modalType === 'task'" @submit.prevent="submitNewTask()" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">عنوان تسک</label>
                <input type="text" x-model="formTask.title" required placeholder="مثلاً: طراحی صفحه گزارش فروش"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">سطح اهمیت (سایز کارت)</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" @click="formTask.size = 'large'"
                            :class="formTask.size === 'large' ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-600 border-slate-200'"
                            class="py-2.5 rounded-2xl border text-xs font-semibold transition">بزرگ (حیاتی)</button>
                    <button type="button" @click="formTask.size = 'medium'"
                            :class="formTask.size === 'medium' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 text-slate-600 border-slate-200'"
                            class="py-2.5 rounded-2xl border text-xs font-semibold transition">متوسط (مهم)</button>
                    <button type="button" @click="formTask.size = 'small'"
                            :class="formTask.size === 'small' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-50 text-slate-600 border-slate-200'"
                            class="py-2.5 rounded-2xl border text-xs font-semibold transition">کوچک (عادی)</button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">توضیحات (اختیاری)</label>
                <textarea rows="3" x-model="formTask.description" placeholder="جزئیات یا هدف این تسک..."
                          class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-2xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">ثبت تسک در سیستم</button>
        </form>

        <form x-show="modalType === 'idea'" @submit.prevent="submitNewIdea()" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">عنوان ایده</label>
                <input type="text" x-model="formIdea.title" required placeholder="مثلاً: پیامک خودکار تولد مشتریان"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-slate-900 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">توضیحات ایده</label>
                <textarea rows="3" x-model="formIdea.description" placeholder="چطور این ایده به بهبود سیستم کمک می‌کند؟"
                          class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-slate-900 focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-2xl bg-amber-500 text-white text-sm font-bold hover:bg-amber-600 transition">ثبت ایده در تاریخچه</button>
        </form>
    </div>
</div>

<div x-show="toast.show" x-transition
     class="fixed bottom-5 left-5 z-50 bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-lg text-xs sm:text-sm font-medium flex items-center gap-2.5">
    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
    <span x-text="toast.message"></span>
</div>
<?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\partials\modal-toast.blade.php ENDPATH**/ ?>