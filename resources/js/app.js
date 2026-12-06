import axios from 'axios';
import Alpine from 'alpinejs';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import { brandPolicyApp } from './brand-policy';
import { accessControlApp } from './access-control';

const api = axios.create({
    baseURL: '/api',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Cache-Control': 'no-cache',
    },
});

const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
if (csrf) api.defaults.headers.common['X-CSRF-TOKEN'] = csrf;

const todayFa = () => new Intl.DateTimeFormat('fa-IR', { dateStyle: 'full' }).format(new Date());
const shortDateFa = () => new Intl.DateTimeFormat('fa-IR').format(new Date());

function baseCrm() {
    return {
        todayLabel: todayFa(),
        tasks: [],
        ideas: [],
        reports: [],
        customerIssues: [],
        subtaskInputs: {},
        expandedSubtasks: {},
        expandedUpdates: {},
        modalOpen: false,
        modalType: 'task',
        formTask: { title: '', size: 'medium', description: '' },
        formIdea: { title: '', description: '' },
        toast: { show: false, message: '', timer: null },

        async loadAll() {
            try {
                const { data } = await api.get('/crm/bootstrap', { params: { _t: Date.now() } });
                this.tasks = (data.tasks || []).map(t => ({ ...t, subtasks: Array.isArray(t.subtasks) ? t.subtasks : [] }));
                this.ideas = data.ideas || [];
                this.reports = data.reports || [];
                this.customerIssues = data.customerIssues || [];
            } catch {
                this.notify('خطا در دریافت اطلاعات از سرور');
            }
        },

        notify(message) {
            this.toast.message = message;
            this.toast.show = true;
            clearTimeout(this.toast.timer);
            this.toast.timer = setTimeout(() => { this.toast.show = false; }, 2600);
        },

        // --- نمایش زمان و تاریخ شمسی (بدون وابستگی به پکیج اضافه) ---
        faNum(value) {
            return String(value).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
        },
        formatDateTime(iso) {
            if (!iso) return '';
            try {
                return new Intl.DateTimeFormat('fa-IR', { dateStyle: 'short', timeStyle: 'short' }).format(new Date(iso));
            } catch {
                return '';
            }
        },
        relativeTime(iso) {
            if (!iso) return '';
            const diff = Date.now() - new Date(iso).getTime();
            if (diff < 0) return 'همین حالا';
            const minutes = Math.floor(diff / 60000);
            if (minutes < 1) return 'همین حالا';
            if (minutes < 60) return this.faNum(minutes) + ' دقیقه پیش';
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return this.faNum(hours) + ' ساعت پیش';
            const days = Math.floor(hours / 24);
            if (days < 30) return this.faNum(days) + ' روز پیش';
            return this.formatDateTime(iso);
        },
        toggleUpdates(taskId) {
            this.expandedUpdates[taskId] = !this.expandedUpdates[taskId];
        },
        latestUpdateLabel(task) {
            return task?.lastUpdate?.label || 'هنوز تغییری ثبت نشده';
        },
        latestUpdateTime(task) {
            if (task?.lastUpdate?.at) return this.relativeTime(task.lastUpdate.at);
            return task?.updatedAt || '';
        },
        updateTypeClass(type) {
            return {
                created: 'bg-indigo-50 text-indigo-700 border-indigo-200/60',
                updated: 'bg-slate-100 text-slate-600 border-slate-200/60',
                status: 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
                progress: 'bg-blue-50 text-blue-700 border-blue-200/60',
                subtask: 'bg-amber-50 text-amber-800 border-amber-200/60',
                details: 'bg-slate-100 text-slate-700 border-slate-200/60',
            }[type] || 'bg-slate-100 text-slate-600 border-slate-200/60';
        },
        updateTypeDotClass(type) {
            return {
                created: 'bg-indigo-400',
                updated: 'bg-slate-400',
                status: 'bg-emerald-500',
                progress: 'bg-blue-500',
                subtask: 'bg-amber-400',
                details: 'bg-slate-400',
            }[type] || 'bg-slate-400';
        },

        openModal(type) {
            this.modalType = type;
            this.formTask = { title: '', size: 'medium', description: '' };
            this.formIdea = { title: '', description: '' };
            this.modalOpen = true;
        },

        toggleSubtasksAccordion(taskId) {
            this.expandedSubtasks[taskId] = !this.expandedSubtasks[taskId];
        },

        isSubtasksOpen(taskId) {
            return !!this.expandedSubtasks[taskId];
        },

        completedSubtasksCount: t => (t.subtasks || []).filter(s => s.isDone).length,
        sizeLabel: s => s === 'large' ? 'حیاتی (بزرگ)' : s === 'medium' ? 'مهم (متوسط)' : 'عادی (کوچک)',
        sizeBadgeClass: s => s === 'large' ? 'bg-slate-900 text-white' : s === 'medium' ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700',
        sizeDotClass: s => s === 'large' ? 'bg-emerald-400' : s === 'medium' ? 'bg-indigo-500' : 'bg-emerald-500',
        progressColor: (p, s) => p >= 85 ? '#10B981' : s === 'large' ? '#0F172A' : s === 'medium' ? '#6366F1' : '#10B981',

        async submitNewTask() {
            if (!this.formTask.title.trim()) return;
            try {
                const { data } = await api.post('/tasks', {
                    title: this.formTask.title.trim(),
                    size: this.formTask.size,
                    description: this.formTask.description.trim(),
                    progress: 0,
                    isDone: false,
                    date: shortDateFa(),
                    updatedAt: 'هم‌اکنون',
                    subtasks: [],
                });
                this.tasks = [{ ...data, subtasks: data.subtasks || [] }, ...this.tasks];
                this.modalOpen = false;
                this.notify('تسک جدید با موفقیت ثبت شد');
            } catch (e) {
                this.notify(e?.response?.data?.message || 'خطا در ثبت تسک');
            }
        },

        async submitNewIdea() {
            if (!this.formIdea.title.trim()) return;
            try {
                const { data } = await api.post('/ideas', {
                    title: this.formIdea.title.trim(),
                    description: this.formIdea.description.trim(),
                    date: shortDateFa(),
                });
                this.ideas = [data, ...this.ideas];
                this.modalOpen = false;
                this.notify('ایده جدید ثبت شد');
            } catch (e) {
                this.notify(e?.response?.data?.message || 'خطا در ثبت ایده');
            }
        },

        async addSubtask(task) {
            const text = (this.subtaskInputs[task.id] || '').trim();
            if (!text) return;
            try {
                task.subtasks = [...(task.subtasks || []), { id: Date.now(), title: text, isDone: false }];
                this.subtaskInputs[task.id] = '';
                task.updatedAt = 'هم‌اکنون';
                const { data } = await api.put(`/tasks/${task.id}`, task);
                Object.assign(task, data, { subtasks: Array.isArray(data.subtasks) ? data.subtasks : [] });
                this.expandedSubtasks[task.id] = true;
                this.notify('زیرتسک جدید اضافه شد');
            } catch {
                this.notify('خطا در ذخیره زیرتسک');
            }
        },
    };
}

// کامپوننت اختصاصی صفحه اصلی (صابکار)
Alpine.data('bossApp', () => ({
    ...baseCrm(),
    activeSection: 'tasks',
    taskTab: 'active',
    doneRange: 'week',
    historyFilter: 'all',
    historyPage: 1,
    historyPerPage: 6,
    expandedHistory: {},
    expandedIssues: {},
    issuesFilter: 'all',
    selectedReportId: null,
    fullscreenReportId: null,
    openSubtaskTaskId: null,

    async init() {
        await this.loadAll();
        if (this.reports.length) this.selectedReportId = this.reports[0].id;
    },

    scrollToSection(id) {
        this.activeSection = id;
        const el = document.getElementById(id);
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    },

    setHistoryFilter(filter) {
        this.historyFilter = filter;
        this.historyPage = 1;
    },

    toggleHistorySubtasks(uid) {
        this.expandedHistory[uid] = !this.expandedHistory[uid];
    },
    toggleIssue(id) {
        this.expandedIssues[id] = !this.expandedIssues[id];
    },
    openFullscreenReport(report) {
        if (!report) return;
        this.fullscreenReportId = report.id;
        document.body.style.overflow = 'hidden';
    },
    closeFullscreenReport() {
        this.fullscreenReportId = null;
        document.body.style.overflow = '';
    },

    get activeTasks() { return this.tasks.filter(t => !t.isDone); },
    get sortedActiveTasks() {
        const w = { large: 3, medium: 2, small: 1 };
        return [...this.activeTasks].sort((a, b) => (w[b.size] || 1) - (w[a.size] || 1));
    },
    get overallProgress() {
        if (!this.activeTasks.length) return 100;
        return Math.round(this.activeTasks.reduce((s, t) => s + Number(t.progress || 0), 0) / this.activeTasks.length);
    },
    get completedTasks() {
        return this.tasks.filter(t => t.isDone);
    },
    get sortedCompletedTasks() {
        const inRange = (iso) => {
            if (!iso) return false;
            if (this.doneRange === 'today') return this.isToday(iso);
            if (this.doneRange === 'week') return this.isThisWeek(iso);
            return this.isThisMonth(iso);
        };

        return this.completedTasks
            .filter(t => inRange(t.completedAt))
            .sort((a, b) => new Date(b.completedAt) - new Date(a.completedAt));
    },
    faDateParts(date) {
        const parts = new Intl.DateTimeFormat('fa-IR', {
            year: 'numeric', month: 'numeric', day: 'numeric', timeZone: 'Asia/Tehran',
        }).formatToParts(date);
        const get = (type) => (parts.find(p => p.type === type) || {}).value || '';
        return { year: get('year'), month: get('month'), day: get('day') };
    },
    isToday(iso) {
        const current = this.faDateParts(new Date());
        const target = this.faDateParts(new Date(iso));
        return current.year === target.year && current.month === target.month && current.day === target.day;
    },
    startOfWeek() {
        const now = new Date();
        const diff = (now.getDay() + 1) % 7; // هفته ایرانی از شنبه شروع می‌شود
        const start = new Date(now);
        start.setDate(now.getDate() - diff);
        start.setHours(0, 0, 0, 0);
        return start;
    },
    isThisWeek(iso) {
        return new Date(iso) >= this.startOfWeek();
    },
    isThisMonth(iso) {
        const current = this.faDateParts(new Date());
        const target = this.faDateParts(new Date(iso));
        return current.year === target.year && current.month === target.month;
    },
    get selectedReport() {
        return this.reports.find(r => r.id === this.selectedReportId) || this.reports[0] || null;
    },
    get fullscreenReport() {
        return this.reports.find(r => r.id === this.fullscreenReportId) || null;
    },
    get unresolvedIssuesCount() { return this.customerIssues.filter(i => !i.isResolved).length; },
    get filteredIssues() {
        if (this.issuesFilter === 'open') return this.customerIssues.filter(i => !i.isResolved);
        if (this.issuesFilter === 'resolved') return this.customerIssues.filter(i => i.isResolved);
        return this.customerIssues;
    },
    get filteredHistory() {
        const all = [
            ...this.tasks.map(t => ({
                uid: 't-' + t.id, type: 'task', title: t.title, description: t.description,
                isDone: t.isDone, progress: t.progress, date: t.date || t.updatedAt,
                subtasks: Array.isArray(t.subtasks) ? t.subtasks : [],
            })),
            ...this.ideas.map(i => ({
                uid: 'i-' + i.id, type: 'idea', title: i.title, description: i.description,
                isDone: i.isDone, progress: i.isDone ? 100 : 0, date: i.date,
                subtasks: [],
            })),
        ];
        if (this.historyFilter === 'task') return all.filter(x => x.type === 'task');
        if (this.historyFilter === 'idea') return all.filter(x => x.type === 'idea');
        if (this.historyFilter === 'done') return all.filter(x => x.isDone);
        return all;
    },
    get historyTotalPages() {
        return Math.max(1, Math.ceil(this.filteredHistory.length / this.historyPerPage));
    },
    get paginatedHistory() {
        if (this.historyPage > this.historyTotalPages) this.historyPage = this.historyTotalPages;
        const start = (this.historyPage - 1) * this.historyPerPage;
        return this.filteredHistory.slice(start, start + this.historyPerPage);
    },

    ringSize: s => s === 'large' ? 104 : s === 'medium' ? 74 : 56,
    ringStroke: s => s === 'large' ? 8 : s === 'medium' ? 6.5 : 5,
    ringRadius(s) { return (this.ringSize(s) - this.ringStroke(s)) / 2; },
    ringCircumference(s) { return 2 * Math.PI * this.ringRadius(s); },
    ringOffset(s, p) {
        const c = this.ringCircumference(s);
        return c - (Math.max(0, Math.min(100, Number(p || 0))) / 100) * c;
    },

    toggleSubtaskBox(id) { this.openSubtaskTaskId = this.openSubtaskTaskId === id ? null : id; },
    printReport(report) { if (report) window.open(`/reports/${report.id}/print`, '_blank'); },
}));

// کامپوننت اختصاصی پنل مدیریت (برنامه‌نویس)
Alpine.data('adminApp', () => ({
    ...baseCrm(),
    adminTab: 'tasks',
    taskFilter: 'all',
    taskSearch: '',
    quill: null,
    newIssue: { customerName: '', phone: '', issue: '', severity: 'high' },
    newReport: { id: null, weekTitle: '', date: shortDateFa(), summary: '', highlightsText: '', content: '' },

    async init() { await this.loadAll(); },

    get filteredAdminTasks() {
        const q = this.taskSearch.trim().toLowerCase();
        return this.tasks.filter(t => {
            if (this.taskFilter === 'active' && t.isDone) return false;
            if (this.taskFilter === 'done' && !t.isDone) return false;
            if (q && !`${t.title} ${t.description || ''}`.toLowerCase().includes(q)) return false;
            return true;
        });
    },

    async updateTask(task) {
        try {
            task.updatedAt = 'هم‌اکنون';
            const { data } = await api.put(`/tasks/${task.id}`, task);
            Object.assign(task, data, { subtasks: Array.isArray(data.subtasks) ? data.subtasks : [] });
            this.notify('تغییرات تسک ذخیره شد');
        } catch {
            this.notify('خطا در ذخیره تغییرات تسک');
        }
    },
    async syncTaskProgress(task) {
        task.progress = Math.max(0, Math.min(100, Number(task.progress)));
        task.isDone = task.progress === 100;
        await this.updateTask(task);
    },
    async toggleTaskDone(task) {
        task.isDone = !task.isDone;
        task.progress = task.isDone ? 100 : (task.progress === 100 ? 80 : task.progress);
        await this.updateTask(task);
    },
    async deleteTask(id) {
        try {
            await api.delete(`/tasks/${id}`);
            this.tasks = this.tasks.filter(t => t.id !== id);
            this.notify('تسک حذف شد');
        } catch {
            this.notify('خطا در حذف تسک');
        }
    },
    async toggleSubtask(task, sub) {
        sub.isDone = !sub.isDone;
        await this.updateTask(task);
    },
    async deleteSubtask(task, subId) {
        task.subtasks = (task.subtasks || []).filter(s => s.id !== subId);
        await this.updateTask(task);
    },

    async toggleIdeaDone(idea) {
        idea.isDone = !idea.isDone;
        await api.put(`/ideas/${idea.id}`, idea);
        this.notify('وضعیت ایده به‌روزرسانی شد');
    },
    async convertIdeaToTask(idea) {
        const { data } = await api.post('/tasks', {
            title: idea.title, description: idea.description, size: 'medium',
            progress: 10, isDone: false, date: shortDateFa(), updatedAt: 'هم‌اکنون', subtasks: [],
        });
        this.tasks = [{ ...data, subtasks: data.subtasks || [] }, ...this.tasks];
        idea.isDone = true;
        await api.put(`/ideas/${idea.id}`, idea);
        this.adminTab = 'tasks';
        this.notify('ایده به تسک فعال تبدیل شد');
    },
    async deleteIdea(id) {
        await api.delete(`/ideas/${id}`);
        this.ideas = this.ideas.filter(i => i.id !== id);
        this.notify('ایده حذف شد');
    },

    async createIssue() {
        if (!this.newIssue.customerName.trim() || !this.newIssue.issue.trim()) return;
        const { data } = await api.post('/issues', {
            customerName: this.newIssue.customerName.trim(),
            phone: this.newIssue.phone.trim(),
            issue: this.newIssue.issue.trim(),
            severity: this.newIssue.severity,
            date: 'هم‌اکنون',
        });
        this.customerIssues = [data, ...this.customerIssues];
        this.newIssue = { customerName: '', phone: '', issue: '', severity: 'high' };
        this.notify('مشکل مشتری ثبت شد');
    },
    async toggleIssueResolved(item) {
        item.isResolved = !item.isResolved;
        await api.put(`/issues/${item.id}`, item);
        this.notify('وضعیت مشکل به‌روزرسانی شد');
    },
    async deleteIssue(id) {
        await api.delete(`/issues/${id}`);
        this.customerIssues = this.customerIssues.filter(i => i.id !== id);
        this.notify('مورد حذف شد');
    },

    initReportEditor() {
        if (this.quill || !this.$refs.reportEditor) return;

        this.quill = new Quill(this.$refs.reportEditor, {
            theme: 'snow',
            placeholder: 'متن کامل گزارش را اینجا بنویسید...',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ align: [] }],
                    ['blockquote', 'link'],
                    ['clean'],
                ],
            },
        });

        this.quill.on('text-change', () => {
            this.newReport.content = this.quill.root.innerHTML;
        });
    },
    setEditorContent(html) {
        if (!this.quill) return;
        if (html) {
            this.quill.clipboard.dangerouslyPasteHTML(html);
        } else {
            this.quill.setText('');
        }
        this.newReport.content = this.quill.root.innerHTML;
    },
    editReport(report) {
        this.adminTab = 'reports';
        this.$nextTick(() => {
            this.initReportEditor();
            this.newReport = {
                id: report.id,
                weekTitle: report.weekTitle,
                date: report.date,
                summary: report.summary,
                highlightsText: (report.highlights || []).join('\n'),
                content: report.content || '',
            };
            this.setEditorContent(report.content || '');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    },
    resetReportForm() {
        this.newReport = { id: null, weekTitle: '', date: shortDateFa(), summary: '', highlightsText: '', content: '' };
        if (this.quill) this.quill.setText('');
    },
    async saveReport() {
        if (!this.newReport.weekTitle.trim() || !this.newReport.summary.trim()) {
            this.notify('عنوان و خلاصه گزارش الزامی است');
            return;
        }

        const highlights = this.newReport.highlightsText.split('\n').map(l => l.trim()).filter(Boolean);
        const payload = {
            weekTitle: this.newReport.weekTitle.trim(),
            date: this.newReport.date.trim() || shortDateFa(),
            summary: this.newReport.summary.trim(),
            highlights,
            content: this.newReport.content || '',
        };

        try {
            if (this.newReport.id) {
                const { data } = await api.put(`/reports/${this.newReport.id}`, payload);
                this.reports = this.reports.map(r => r.id === data.id ? data : r);
                this.notify('گزارش با موفقیت ویرایش شد');
            } else {
                const { data } = await api.post('/reports', payload);
                this.reports = [data, ...this.reports];
                this.notify('گزارش هفتگی منتشر شد');
            }
            this.resetReportForm();
        } catch (e) {
            this.notify(e?.response?.data?.message || 'خطا در ذخیره گزارش');
        }
    },
    async deleteReport(id) {
        await api.delete(`/reports/${id}`);
        this.reports = this.reports.filter(r => r.id !== id);
        if (this.newReport.id === id) this.resetReportForm();
        this.notify('گزارش حذف شد');
    },
}));

window.Alpine = Alpine;
Alpine.data('brandPolicyApp', brandPolicyApp);
Alpine.data('accessControlApp', accessControlApp);
Alpine.start();
