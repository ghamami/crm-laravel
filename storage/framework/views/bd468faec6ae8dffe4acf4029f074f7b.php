<div class="mt-3 pt-3 border-t border-slate-100">
    <button type="button" @click="toggleUpdates(task.id)"
            class="w-full flex items-center justify-between gap-2 text-right">
        <span class="inline-flex items-center gap-1.5 min-w-0 text-[11px]">
            <span class="w-6 h-6 rounded-xl flex items-center justify-center shrink-0 border text-[11px]"
                  :class="updateTypeClass(task.lastUpdate?.type)">⟳</span>
            <span class="font-semibold text-slate-500 shrink-0">آخرین به‌روزرسانی:</span>
            <span class="font-semibold text-slate-800 truncate" x-text="latestUpdateLabel(task)"></span>
        </span>
        <span class="flex items-center gap-1 text-[10px] text-slate-400 shrink-0">
            <span :title="task.lastUpdate?.at ? formatDateTime(task.lastUpdate.at) : ''"
                  x-text="latestUpdateTime(task)"></span>
            <svg class="w-3 h-3 transition-transform duration-200" :class="expandedUpdates[task.id] ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
            </svg>
        </span>
    </button>

    <div x-show="expandedUpdates[task.id]" x-transition
         class="mt-2.5 space-y-1.5 bg-slate-50/80 border border-slate-100 rounded-2xl p-2.5 max-h-40 overflow-y-auto">
        <template x-for="u in (task.updates && task.updates.length ? task.updates : (task.lastUpdate ? [task.lastUpdate] : []))" :key="u.id">
            <div class="flex items-start gap-2 text-[11px] leading-relaxed">
                <span class="w-1.5 h-1.5 rounded-full mt-1.5 shrink-0" :class="updateTypeDotClass(u.type)"></span>
                <span class="flex-1 text-slate-700" x-text="u.label"></span>
                <span class="text-slate-400 shrink-0 tabular-nums" :title="formatDateTime(u.at)" x-text="relativeTime(u.at)"></span>
            </div>
        </template>
        <p x-show="!task.updates || !task.updates.length" class="text-[11px] text-slate-400 text-center py-1">هنوز تغییری ثبت نشده است.</p>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\crm-laravel\resources\views\partials\task-update.blade.php ENDPATH**/ ?>