import axios from 'axios';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

const acApi = axios.create({
    baseURL: '/access-levels/api',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Cache-Control': 'no-cache',
    },
});

if (csrfToken) {
    acApi.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

const clone = (value) => JSON.parse(JSON.stringify(value));

const AVATAR_COLORS = [
    ['#4f46e5', '#818cf8'],
    ['#0f766e', '#2dd4bf'],
    ['#b45309', '#fbbf24'],
    ['#be123c', '#fb7185'],
    ['#0369a1', '#38bdf8'],
    ['#7e22ce', '#c084fc'],
    ['#166534', '#4ade80'],
    ['#9a3412', '#fb923c'],
];

const ACTION_CLASS = {
    seed: 'bg-slate-100 text-slate-600',
    create: 'bg-emerald-50 text-emerald-700',
    save: 'bg-indigo-50 text-indigo-700',
    status: 'bg-amber-50 text-amber-800',
    assign: 'bg-sky-50 text-sky-700',
    copy: 'bg-violet-50 text-violet-700',
    delete: 'bg-rose-50 text-rose-700',
};

const ROLE_CLASS = {
    owner: 'bg-amber-50 text-amber-800 border-amber-200/70',
    expert: 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
    guest: 'bg-slate-100 text-slate-500 border-slate-200',
};

export function accessControlApp(initial = {}) {
    return {
        canManage: !!initial.canManage,
        actor: initial.actor || { id: null, name: 'مهمان', role: 'guest', roleLabel: 'مهمان' },
        today: initial.today || '',
        catalog: initial.catalog || [],
        catalogStats: initial.catalogStats || { groups: 0, modules: 0, actions: 0 },
        roles: initial.roles || {},

        experts: [],
        levels: [],
        logs: [],
        stats: { experts: 0, activeExperts: 0, owners: 0, levels: 0 },
        loading: true,

        tab: 'experts',
        search: '',
        statusFilter: 'all',
        levelFilter: 'all',
        roleFilter: 'all',
        levelSearch: '',
        viewMode: 'cards',

        catalogSearch: '',
        catalogModal: false,
        catalogType: 'group',
        catalogCreating: true,
        catalogDraft: null,
        catalogOriginal: null,

        panelExpertId: null,

        expertModal: false,
        expertEditMode: false,
        expertCreating: false,
        expertDraft: null,
        expertOriginal: null,

        levelModal: false,
        levelEditMode: false,
        levelCreating: false,
        levelDraft: null,
        levelOriginal: null,
        levelCopySourceName: '',

        confirmBox: {
            open: false,
            title: '',
            action: '',
            payload: null,
            changes: [],
            saving: false,
            note: '',
        },

        logSearch: '',
        logAction: 'all',
        logTarget: 'all',
        expandedLogs: {},

        toast: { show: false, message: '', timer: null },

        async init() {
            this.viewMode = localStorage.getItem('ac_view') || 'cards';
            await this.loadData();

            if (!this.canSeeLogs && this.tab === 'logs') {
                this.tab = 'experts';
            }
        },

        async loadData() {
            this.loading = true;

            try {
                const { data } = await acApi.get('/data', { params: { _t: Date.now() } });
                this.experts = data.experts || [];
                this.levels = data.levels || [];
                this.logs = data.logs || [];
                this.stats = data.stats || this.stats;
                this.catalog = data.catalog || this.catalog;
                this.catalogStats = data.catalogStats || this.catalogStats;
                this.roles = data.roles || this.roles;
                this.actor = data.actor || this.actor;
                this.canManage = !!data.canManage;
                this.today = data.today || this.today;

                if (this.panelExpertId && !this.experts.some((expert) => expert.id === this.panelExpertId)) {
                    this.panelExpertId = null;
                }
            } catch (error) {
                this.notify(error?.response?.data?.message || 'خطا در دریافت اطلاعات دسترسی‌ها');
            } finally {
                this.loading = false;
            }
        },

        async loadLogs() {
            try {
                const { data } = await acApi.get('/logs', { params: { _t: Date.now() } });
                this.logs = data.logs || [];
            } catch {
                this.notify('خطا در دریافت لاگ تغییرات');
            }
        },

        notify(message) {
            this.toast.message = message;
            this.toast.show = true;
            clearTimeout(this.toast.timer);
            this.toast.timer = setTimeout(() => {
                this.toast.show = false;
            }, 3400);
        },

        // ------------------------------------------------------------------
        // Helpers نمایشی
        // ------------------------------------------------------------------
        faNum(value) {
            return String(value ?? '').replace(/\d/g, (digit) => '۰۱۲۳۴۵۶۷۸۹'[digit]);
        },
        formatDateTime(iso) {
            if (!iso) return '';
            try {
                return new Intl.DateTimeFormat('fa-IR', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(iso));
            } catch {
                return '';
            }
        },
        relativeTime(iso) {
            if (!iso) return '—';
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
        roleLabel(role) {
            return this.roles[role] || (role === 'guest' ? 'مهمان' : role || '—');
        },
        roleClass(role) {
            return ROLE_CLASS[role] || ROLE_CLASS.guest;
        },
        statusLabel(active) {
            return active ? 'فعال' : 'غیرفعال';
        },
        statusClass(active) {
            return active
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200/70'
                : 'bg-slate-100 text-slate-500 border-slate-200';
        },
        statusDotClass(active) {
            return active ? 'bg-emerald-500' : 'bg-slate-400';
        },
        initials(name) {
            const parts = String(name || '?').trim().split(/\s+/);
            if (parts.length === 1) return parts[0].charAt(0);
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0));
        },
        avatarStyle(expert) {
            const [from, to] = AVATAR_COLORS[(Number(expert?.id) || 0) % AVATAR_COLORS.length];
            return `background: linear-gradient(135deg, ${from}, ${to})`;
        },
        levelNameById(id) {
            return this.levels.find((level) => String(level.id) === String(id))?.name || '—';
        },

        // ------------------------------------------------------------------
        // فیلترها و انتخاب نمایش
        // ------------------------------------------------------------------
        get canSeeLogs() {
            return this.canManage;
        },
        get filteredExperts() {
            const query = this.search.trim().toLowerCase();

            return this.experts.filter((expert) => {
                const haystack = `${expert.name} ${expert.mobile} ${expert.username} ${expert.position} ${expert.accessLevelName || ''}`.toLowerCase();

                if (query && !haystack.includes(query)) return false;
                if (this.statusFilter === 'active' && !expert.isActive) return false;
                if (this.statusFilter === 'inactive' && expert.isActive) return false;
                if (this.levelFilter !== 'all' && String(expert.accessLevelId || '') !== String(this.levelFilter)) return false;
                if (this.roleFilter === 'owner' && expert.role !== 'owner') return false;
                if (this.roleFilter === 'expert' && expert.role !== 'expert') return false;

                return true;
            });
        },
        get filteredLevels() {
            const query = this.levelSearch.trim().toLowerCase();

            return this.levels.filter((level) => {
                if (!query) return true;
                return `${level.name} ${level.description || ''}`.toLowerCase().includes(query);
            });
        },
        get filteredCatalogGroups() {
            const query = this.catalogSearch.trim().toLowerCase();

            return this.catalog
                .map((group) => {
                    if (!query) return group;

                    const groupMatches = `${group.label} ${group.key || ''} ${group.description || ''}`.toLowerCase().includes(query);

                    const modules = (group.modules || []).filter((module) => {
                        if (groupMatches) return true;
                        const moduleMatches = `${module.label} ${module.key || ''} ${module.description || ''}`.toLowerCase().includes(query);
                        const actionMatches = Object.values(module.actions || {}).some((label) => String(label).toLowerCase().includes(query));
                        return moduleMatches || actionMatches;
                    });

                    return { ...group, modules };
                })
                .filter((group) => {
                    if (!query) return true;
                    const groupMatches = `${group.label} ${group.key || ''} ${group.description || ''}`.toLowerCase().includes(query);
                    return groupMatches || (group.modules || []).length > 0;
                });
        },
        get filteredLogs() {
            const query = this.logSearch.trim().toLowerCase();

            return this.logs.filter((log) => {
                if (this.logAction !== 'all' && log.action !== this.logAction) return false;
                if (this.logTarget !== 'all' && log.targetType !== this.logTarget) return false;
                if (query) {
                    const haystack = `${log.actorName || ''} ${log.targetName || ''} ${log.note || ''} ${log.actionLabel || ''}`.toLowerCase();
                    if (!haystack.includes(query)) return false;
                }
                return true;
            });
        },
        get expertCount() {
            return this.experts.length;
        },
        get activeExpertsCount() {
            return this.experts.filter((expert) => expert.isActive).length;
        },
        get ownersCount() {
            return this.experts.filter((expert) => expert.role === 'owner').length;
        },
        setView(mode) {
            this.viewMode = mode;
            localStorage.setItem('ac_view', mode);
        },
        setTab(tab) {
            this.tab = tab;
            if (tab === 'logs' && this.canSeeLogs) {
                this.loadLogs();
            }
        },

        // ------------------------------------------------------------------
        // پنل کناری کارشناس
        // ------------------------------------------------------------------
        get panelExpert() {
            return this.experts.find((expert) => expert.id === this.panelExpertId) || null;
        },
        get panelLevel() {
            const expert = this.panelExpert;
            if (!expert) return null;
            return expert.accessLevel || this.levels.find((level) => level.id === expert.accessLevelId) || null;
        },
        get panelGroups() {
            const expert = this.panelExpert;
            if (!expert) return [];

            const isOwner = expert.role === 'owner';
            const permissions = isOwner ? null : (this.panelLevel?.permissions || {});

            return this.catalog
                .map((group) => {
                    const modules = (group.modules || [])
                        .filter((module) => {
                            if (module.owner_only) return isOwner;
                            const actions = isOwner ? Object.keys(module.actions || {}) : (permissions[module.key] || []);
                            return actions.length > 0;
                        })
                        .map((module) => ({
                            ...module,
                            activeActions: isOwner ? Object.keys(module.actions || {}) : (permissions[module.key] || []),
                        }));

                    return { ...group, modules };
                })
                .filter((group) => group.modules.length > 0);
        },
        panelActionLabels(module) {
            return (module.activeActions || []).map((action) => module.actions?.[action] || action);
        },
        openPanel(expert) {
            this.panelExpertId = expert.id;
        },
        closePanel() {
            this.panelExpertId = null;
        },

        // ------------------------------------------------------------------
        // ویرایش کارشناس
        // ------------------------------------------------------------------
        emptyExpertDraft() {
            return {
                id: null,
                name: '',
                mobile: '',
                username: '',
                password: '',
                position: '',
                role: 'expert',
                accessLevelId: this.levels[0]?.id || null,
                isActive: true,
            };
        },
        expertToDraft(expert) {
            return {
                id: expert.id,
                name: expert.name || '',
                mobile: expert.mobile || '',
                username: expert.username || '',
                password: '',
                position: expert.position || '',
                role: expert.role || 'expert',
                accessLevelId: expert.accessLevelId || null,
                isActive: !!expert.isActive,
            };
        },
        openExpert(expert) {
            this.expertDraft = this.expertToDraft(expert);
            this.expertOriginal = clone(this.expertDraft);
            this.expertCreating = false;
            this.expertEditMode = false;
            this.expertModal = true;
        },
        openCreateExpert() {
            if (!this.canManage) return;
            this.expertDraft = this.emptyExpertDraft();
            this.expertOriginal = clone(this.expertDraft);
            this.expertCreating = true;
            this.expertEditMode = true;
            this.expertModal = true;
        },
        closeExpert() {
            this.expertModal = false;
            this.expertDraft = null;
            this.expertOriginal = null;
            this.expertEditMode = false;
            this.expertCreating = false;
        },
        startExpertEdit() {
            if (!this.canManage) return;
            this.expertEditMode = true;
        },
        cancelExpertEdit() {
            if (this.expertCreating) {
                this.closeExpert();
                return;
            }
            this.expertDraft = clone(this.expertOriginal);
            this.expertEditMode = false;
        },
        onRoleChange() {
            if (!this.expertDraft) return;
            if (this.expertDraft.role === 'owner') {
                this.expertDraft.accessLevelId = null;
            } else if (!this.expertDraft.accessLevelId) {
                this.expertDraft.accessLevelId = this.levels[0]?.id || null;
            }
        },
        expertDiff(before, after) {
            const changes = [];
            const add = (label, oldValue, newValue) => {
                if (String(oldValue ?? '') === String(newValue ?? '')) return;
                changes.push({
                    label,
                    before: oldValue === '' || oldValue === null || oldValue === undefined ? '—' : oldValue,
                    after: newValue === '' || newValue === null || newValue === undefined ? '—' : newValue,
                });
            };

            add('نام', before.name, after.name);
            add('موبایل', before.mobile, after.mobile);
            add('نام کاربری', before.username, after.username);
            add('سِمَت', before.position, after.position);
            add('نقش', this.roleLabel(before.role), this.roleLabel(after.role));

            const beforeLevel = before.role === 'owner' ? 'دسترسی کامل' : this.levelNameById(before.accessLevelId);
            const afterLevel = after.role === 'owner' ? 'دسترسی کامل' : this.levelNameById(after.accessLevelId);
            add('سطح دسترسی', beforeLevel, afterLevel);

            add('وضعیت', before.isActive ? 'فعال' : 'غیرفعال', after.isActive ? 'فعال' : 'غیرفعال');

            if (after.password) {
                changes.push({ label: 'رمز عبور', before: '•••', after: 'تغییر کرد' });
            }

            return changes;
        },
        requestSaveExpert() {
            if (!this.canManage) return;

            const draft = this.expertDraft;

            if (!draft.name.trim() || !draft.mobile.trim() || !draft.username.trim() || !draft.position.trim()) {
                this.notify('نام، موبایل، نام کاربری و سِمَت الزامی است.');
                return;
            }
            if (this.expertCreating && !draft.password) {
                this.notify('رمز عبور برای کارشناس جدید الزامی است.');
                return;
            }
            if (draft.role === 'expert' && !draft.accessLevelId) {
                this.notify('برای کارشناس انتخاب سطح دسترسی الزامی است.');
                return;
            }

            const changes = this.expertDiff(this.expertOriginal, draft);

            if (!this.expertCreating && changes.length === 0) {
                this.notify('تغییری برای ذخیره وجود ندارد.');
                return;
            }

            this.confirmBox = {
                open: true,
                title: this.expertCreating ? 'تأیید ایجاد کارشناس' : 'تأیید ویرایش کارشناس',
                action: this.expertCreating ? 'expert-create' : 'expert-update',
                payload: clone(draft),
                changes,
                saving: false,
                note: this.expertCreating ? 'کارشناس جدید' : draft.name,
            };
        },
        confirmExpertStatus(expert) {
            if (!this.canManage) return;

            const next = !expert.isActive;

            this.confirmBox = {
                open: true,
                title: next ? 'تأیید فعال‌سازی کارشناس' : 'تأیید غیرفعال‌سازی کارشناس',
                action: 'expert-status',
                payload: { id: expert.id, isActive: next },
                changes: [{
                    label: 'وضعیت',
                    before: expert.isActive ? 'فعال' : 'غیرفعال',
                    after: next ? 'فعال' : 'غیرفعال',
                }],
                saving: false,
                note: expert.name,
            };
        },

        // ------------------------------------------------------------------
        // ویرایش سطح دسترسی
        // ------------------------------------------------------------------
        emptyLevelDraft() {
            return { id: null, name: '', description: '', permissions: {}, isActive: true };
        },
        levelToDraft(level) {
            return {
                id: level.id,
                name: level.name || '',
                description: level.description || '',
                permissions: clone(level.permissions || {}),
                isActive: !!level.isActive,
            };
        },
        openLevel(level) {
            this.levelDraft = this.levelToDraft(level);
            this.levelOriginal = clone(this.levelDraft);
            this.levelCreating = false;
            this.levelEditMode = false;
            this.levelCopySourceName = '';
            this.levelModal = true;
        },
        openCreateLevel() {
            if (!this.canManage) return;
            this.levelDraft = this.emptyLevelDraft();
            this.levelOriginal = clone(this.levelDraft);
            this.levelCreating = true;
            this.levelEditMode = true;
            this.levelCopySourceName = '';
            this.levelModal = true;
        },
        openCopyLevel(level) {
            if (!this.canManage) return;
            this.levelDraft = {
                id: null,
                name: level.name + ' (کپی)',
                description: level.description || '',
                permissions: clone(level.permissions || {}),
                isActive: true,
            };
            this.levelOriginal = clone(this.levelDraft);
            this.levelCreating = true;
            this.levelEditMode = true;
            this.levelCopySourceName = level.name;
            this.levelModal = true;
        },
        closeLevel() {
            this.levelModal = false;
            this.levelDraft = null;
            this.levelOriginal = null;
            this.levelEditMode = false;
            this.levelCreating = false;
            this.levelCopySourceName = '';
        },
        startLevelEdit() {
            if (!this.canManage) return;
            this.levelEditMode = true;
        },
        cancelLevelEdit() {
            if (this.levelCreating) {
                this.closeLevel();
                return;
            }
            this.levelDraft = clone(this.levelOriginal);
            this.levelEditMode = false;
        },
        moduleActionEntries(module) {
            return Object.entries(module.actions || {}).map(([key, label]) => ({ key, label }));
        },
        moduleActionKeys(module) {
            return Object.keys(module.actions || {});
        },
        hasAction(moduleKey, action) {
            return (this.levelDraft?.permissions?.[moduleKey] || []).includes(action);
        },
        setModuleActions(moduleKey, actions) {
            if (!this.levelDraft) return;
            const permissions = { ...(this.levelDraft.permissions || {}) };
            if (actions.length === 0) {
                delete permissions[moduleKey];
            } else {
                permissions[moduleKey] = actions;
            }
            this.levelDraft.permissions = permissions;
        },
        toggleAction(moduleKey, action) {
            if (!this.levelEditMode) return;
            const current = this.levelDraft.permissions?.[moduleKey] || [];
            const next = current.includes(action)
                ? current.filter((item) => item !== action)
                : [...current, action];
            this.setModuleActions(moduleKey, next);
        },
        moduleSelectedCount(module) {
            return (this.levelDraft?.permissions?.[module.key] || []).length;
        },
        moduleAll(module) {
            const keys = this.moduleActionKeys(module);
            return keys.length > 0 && keys.every((key) => this.hasAction(module.key, key));
        },
        moduleSome(module) {
            const selected = this.moduleSelectedCount(module);
            return selected > 0 && !this.moduleAll(module);
        },
        toggleModule(module) {
            if (!this.levelEditMode) return;
            const keys = this.moduleActionKeys(module);
            this.setModuleActions(module.key, this.moduleAll(module) ? [] : keys);
        },
        groupModules(group) {
            return (group.modules || []).filter((module) => !module.owner_only);
        },
        groupActionCount(group) {
            return this.groupModules(group).reduce((sum, module) => sum + this.moduleActionKeys(module).length, 0);
        },
        groupSelectedCount(group) {
            return this.groupModules(group).reduce((sum, module) => sum + this.moduleSelectedCount(module), 0);
        },
        groupAll(group) {
            const total = this.groupActionCount(group);
            return total > 0 && this.groupSelectedCount(group) === total;
        },
        groupSome(group) {
            const selected = this.groupSelectedCount(group);
            return selected > 0 && !this.groupAll(group);
        },
        toggleGroup(group) {
            if (!this.levelEditMode) return;
            const all = this.groupAll(group);
            this.groupModules(group).forEach((module) => {
                this.setModuleActions(module.key, all ? [] : this.moduleActionKeys(module));
            });
        },
        get totalSelectedPermissions() {
            return this.catalog.reduce((sum, group) => sum + this.groupSelectedCount(group), 0);
        },
        levelDiff(before, after) {
            const changes = [];
            const add = (label, oldValue, newValue) => {
                if (String(oldValue ?? '') === String(newValue ?? '')) return;
                changes.push({
                    label,
                    before: oldValue === '' || oldValue === null || oldValue === undefined ? '—' : oldValue,
                    after: newValue === '' || newValue === null || newValue === undefined ? '—' : newValue,
                });
            };

            add('نام سطح', before.name, after.name);
            add('توضیحات', before.description, after.description);
            add('وضعیت', before.isActive ? 'فعال' : 'غیرفعال', after.isActive ? 'فعال' : 'غیرفعال');

            const beforePermissions = before.permissions || {};
            const afterPermissions = after.permissions || {};

            let beforeCount = 0;
            let afterCount = 0;
            Object.values(beforePermissions).forEach((actions) => {
                if (Array.isArray(actions)) beforeCount += actions.length;
            });
            Object.values(afterPermissions).forEach((actions) => {
                if (Array.isArray(actions)) afterCount += actions.length;
            });

            if (beforeCount !== afterCount) {
                changes.push({
                    label: 'تعداد دسترسی‌ها',
                    before: this.faNum(beforeCount) + ' مورد',
                    after: this.faNum(afterCount) + ' مورد',
                });
            }

            this.catalog.forEach((group) => {
                (group.modules || []).forEach((module) => {
                    if (module.owner_only) return;

                    const oldActions = [...(beforePermissions[module.key] || [])].sort();
                    const newActions = [...(afterPermissions[module.key] || [])].sort();

                    if (JSON.stringify(oldActions) === JSON.stringify(newActions)) return;

                    const label = (actions) => actions.length
                        ? actions.map((action) => module.actions?.[action] || action).join('، ')
                        : '—';

                    changes.push({
                        label: module.label,
                        before: label(oldActions),
                        after: label(newActions),
                    });
                });
            });

            return changes;
        },
        requestSaveLevel() {
            if (!this.canManage) return;

            const draft = this.levelDraft;

            if (!draft.name.trim()) {
                this.notify('نام سطح دسترسی الزامی است.');
                return;
            }

            const changes = this.levelDiff(this.levelOriginal, draft);

            if (!this.levelCreating && changes.length === 0) {
                this.notify('تغییری برای ذخیره وجود ندارد.');
                return;
            }

            const payload = {
                id: draft.id,
                name: draft.name,
                description: draft.description,
                permissions: clone(draft.permissions || {}),
                isActive: !!draft.isActive,
            };

            if (this.levelCopySourceName) {
                payload.sourceLevelId = this.levels.find((level) => level.name === this.levelCopySourceName)?.id || null;
            }

            this.confirmBox = {
                open: true,
                title: this.levelCreating
                    ? (this.levelCopySourceName ? 'تأیید کپی سطح دسترسی' : 'تأیید ایجاد سطح دسترسی')
                    : 'تأیید ویرایش سطح دسترسی',
                action: this.levelCreating ? 'level-create' : 'level-update',
                payload,
                changes,
                saving: false,
                note: draft.name,
            };
        },
        confirmDeleteLevel(level) {
            if (!this.canManage) return;

            if ((level.expertsCount || 0) > 0) {
                this.notify('این سطح به کارشناس تخصیص داده شده و قابل حذف نیست.');
                return;
            }

            this.confirmBox = {
                open: true,
                title: 'تأیید حذف سطح دسترسی',
                action: 'level-delete',
                payload: { id: level.id },
                changes: [{ label: 'سطح دسترسی', before: level.name, after: 'حذف شود' }],
                saving: false,
                note: level.name,
            };
        },

        // ------------------------------------------------------------------
        // ساختار دسترسی‌ها
        // ------------------------------------------------------------------
        catalogTypeLabel(type) {
            return { group: 'گروه', module: 'زیرماژول', action: 'اکشن' }[type] || '';
        },
        openCatalogGroup(group = null) {
            if (!this.canManage) return;

            this.catalogType = 'group';
            this.catalogCreating = !group;
            this.catalogDraft = group
                ? { id: group.id, key: group.key || '', label: group.label || '', icon: group.icon || '', description: group.description || '' }
                : { id: null, key: '', label: '', icon: '📁', description: '' };
            this.catalogOriginal = clone(this.catalogDraft);
            this.catalogModal = true;
        },
        openCatalogModule(group, module = null) {
            if (!this.canManage) return;

            this.catalogType = 'module';
            this.catalogCreating = !module;
            this.catalogDraft = module
                ? {
                    id: module.id,
                    key: module.key || '',
                    label: module.label || '',
                    description: module.description || '',
                    ownerOnly: !!module.owner_only,
                    groupId: group.id,
                    groupLabel: group.label,
                }
                : {
                    id: null,
                    key: '',
                    label: '',
                    description: '',
                    ownerOnly: false,
                    groupId: group.id,
                    groupLabel: group.label,
                };
            this.catalogOriginal = clone(this.catalogDraft);
            this.catalogModal = true;
        },
        openCatalogAction(group, module, action = null) {
            if (!this.canManage) return;

            this.catalogType = 'action';
            this.catalogCreating = !action;
            this.catalogDraft = action
                ? {
                    id: action.id,
                    key: action.key || '',
                    label: action.label || '',
                    moduleId: module.id,
                    moduleLabel: module.label,
                    groupLabel: group.label,
                }
                : {
                    id: null,
                    key: '',
                    label: '',
                    moduleId: module.id,
                    moduleLabel: module.label,
                    groupLabel: group.label,
                };
            this.catalogOriginal = clone(this.catalogDraft);
            this.catalogModal = true;
        },
        closeCatalog() {
            this.catalogModal = false;
            this.catalogDraft = null;
            this.catalogOriginal = null;
        },
        catalogDiff(before, after, type) {
            const changes = [];

            if (this.catalogCreating) {
                changes.push({
                    label: this.catalogTypeLabel(type),
                    before: '—',
                    after: after.label,
                });

                if (type === 'module' && after.ownerOnly) {
                    changes.push({ label: 'فقط صاحب‌کار', before: 'خیر', after: 'بله' });
                }

                return changes;
            }

            const add = (label, oldValue, newValue) => {
                if (String(oldValue ?? '') === String(newValue ?? '')) return;
                changes.push({
                    label,
                    before: oldValue === '' || oldValue === null || oldValue === undefined ? '—' : oldValue,
                    after: newValue === '' || newValue === null || newValue === undefined ? '—' : newValue,
                });
            };

            add('نام', before.label, after.label);

            if (type === 'group') {
                add('آیکون', before.icon, after.icon);
                add('توضیحات', before.description, after.description);
            }

            if (type === 'module') {
                add('توضیحات', before.description, after.description);
                add('گروه', before.groupLabel, after.groupLabel);
                add('فقط صاحب‌کار', before.ownerOnly ? 'بله' : 'خیر', after.ownerOnly ? 'بله' : 'خیر');
            }

            return changes;
        },
        requestSaveCatalog() {
            if (!this.canManage || !this.catalogDraft) return;

            const draft = this.catalogDraft;
            const type = this.catalogType;

            if (!draft.label || !draft.label.trim()) {
                this.notify('نام را وارد کنید.');
                return;
            }

            const changes = this.catalogDiff(this.catalogOriginal, draft, type);

            if (!this.catalogCreating && changes.length === 0) {
                this.notify('تغییری برای ذخیره وجود ندارد.');
                return;
            }

            this.confirmBox = {
                open: true,
                title: this.catalogCreating
                    ? 'تأیید ایجاد ' + this.catalogTypeLabel(type)
                    : 'تأیید ویرایش ' + this.catalogTypeLabel(type),
                action: 'catalog-save',
                payload: {
                    type,
                    id: draft.id,
                    key: draft.key,
                    label: draft.label,
                    icon: draft.icon,
                    description: draft.description,
                    ownerOnly: !!draft.ownerOnly,
                    groupId: draft.groupId,
                    moduleId: draft.moduleId,
                },
                changes,
                saving: false,
                note: draft.label,
            };
        },
        confirmDeleteCatalog(type, item, parent = null) {
            if (!this.canManage) return;

            if (type === 'group' && (item.modules || []).length > 0) {
                this.notify('ابتدا زیرماژول‌های این گروه را حذف کنید.');
                return;
            }

            const changes = [{
                label: this.catalogTypeLabel(type),
                before: item.label,
                after: 'حذف شود',
            }];

            if (parent) {
                changes.push({
                    label: type === 'action' ? 'زیرماژول' : 'گروه',
                    before: parent.label,
                    after: parent.label,
                });
            }

            this.confirmBox = {
                open: true,
                title: 'تأیید حذف ' + this.catalogTypeLabel(type),
                action: 'catalog-delete',
                payload: { type, id: item.id, label: item.label },
                changes,
                saving: false,
                note: item.label,
            };
        },

        // ------------------------------------------------------------------
        // تأیید و ذخیره
        // ------------------------------------------------------------------
        cancelConfirm() {
            if (this.confirmBox.saving) return;
            this.confirmBox.open = false;
        },
        async confirmSave() {
            const box = this.confirmBox;
            if (!box.open || box.saving) return;

            box.saving = true;

            try {
                const payload = box.payload || {};

                if (box.action === 'expert-create') {
                    await acApi.post('/experts', {
                        name: payload.name,
                        mobile: payload.mobile,
                        username: payload.username,
                        password: payload.password,
                        position: payload.position,
                        role: payload.role,
                        accessLevelId: payload.accessLevelId,
                        isActive: payload.isActive,
                    });
                } else if (box.action === 'expert-update') {
                    await acApi.put(`/experts/${payload.id}`, {
                        name: payload.name,
                        mobile: payload.mobile,
                        username: payload.username,
                        password: payload.password,
                        position: payload.position,
                        role: payload.role,
                        accessLevelId: payload.accessLevelId,
                        isActive: payload.isActive,
                    });
                } else if (box.action === 'expert-status') {
                    await acApi.post(`/experts/${payload.id}/status`, { isActive: payload.isActive });
                } else if (box.action === 'expert-delete') {
                    await acApi.delete(`/experts/${payload.id}`);
                } else if (box.action === 'level-create') {
                    const request = {
                        name: payload.name,
                        description: payload.description,
                        permissions: payload.permissions,
                        isActive: payload.isActive,
                    };
                    if (payload.sourceLevelId) request.sourceLevelId = payload.sourceLevelId;
                    await acApi.post('/levels', request);
                } else if (box.action === 'level-update') {
                    await acApi.put(`/levels/${payload.id}`, {
                        name: payload.name,
                        description: payload.description,
                        permissions: payload.permissions,
                        isActive: payload.isActive,
                    });
                } else if (box.action === 'level-delete') {
                    await acApi.delete(`/levels/${payload.id}`);
                } else if (box.action === 'catalog-save') {
                    if (payload.type === 'group') {
                        if (payload.id) {
                            await acApi.put(`/catalog/groups/${payload.id}`, {
                                label: payload.label,
                                icon: payload.icon,
                                description: payload.description,
                            });
                        } else {
                            await acApi.post('/catalog/groups', {
                                key: payload.key,
                                label: payload.label,
                                icon: payload.icon,
                                description: payload.description,
                            });
                        }
                    } else if (payload.type === 'module') {
                        if (payload.id) {
                            await acApi.put(`/catalog/modules/${payload.id}`, {
                                groupId: payload.groupId,
                                label: payload.label,
                                description: payload.description,
                                ownerOnly: payload.ownerOnly,
                            });
                        } else {
                            await acApi.post('/catalog/modules', {
                                groupId: payload.groupId,
                                key: payload.key,
                                label: payload.label,
                                description: payload.description,
                                ownerOnly: payload.ownerOnly,
                            });
                        }
                    } else if (payload.type === 'action') {
                        if (payload.id) {
                            await acApi.put(`/catalog/actions/${payload.id}`, {
                                label: payload.label,
                            });
                        } else {
                            await acApi.post(`/catalog/modules/${payload.moduleId}/actions`, {
                                key: payload.key,
                                label: payload.label,
                            });
                        }
                    }
                } else if (box.action === 'catalog-delete') {
                    if (payload.type === 'group') {
                        await acApi.delete(`/catalog/groups/${payload.id}`);
                    } else if (payload.type === 'module') {
                        await acApi.delete(`/catalog/modules/${payload.id}`);
                    } else if (payload.type === 'action') {
                        await acApi.delete(`/catalog/actions/${payload.id}`);
                    }
                }

                const messages = {
                    'expert-create': 'کارشناس جدید با موفقیت ایجاد شد.',
                    'expert-update': 'اطلاعات کارشناس ذخیره شد.',
                    'expert-status': 'وضعیت کارشناس تغییر کرد.',
                    'expert-delete': 'کارشناس حذف شد.',
                    'level-create': 'سطح دسترسی جدید ایجاد شد.',
                    'level-update': 'سطح دسترسی ذخیره شد.',
                    'level-delete': 'سطح دسترسی حذف شد.',
                    'catalog-save': 'ساختار دسترسی ذخیره شد.',
                    'catalog-delete': 'آیتم ساختار دسترسی حذف شد.',
                };

                this.confirmBox.open = false;
                this.expertModal = false;
                this.levelModal = false;
                this.catalogModal = false;
                this.panelExpertId = this.panelExpertId;

                await this.loadData();
                this.notify(messages[box.action] || 'با موفقیت ذخیره شد.');
            } catch (error) {
                const errors = error?.response?.data?.errors;
                const firstError = errors ? Object.values(errors)?.[0]?.[0] : null;
                this.notify(firstError || error?.response?.data?.message || 'خطا در ذخیره تغییرات');
            } finally {
                box.saving = false;
            }
        },
        onEscape() {
            if (this.confirmBox.open) {
                this.cancelConfirm();
                return;
            }
            if (this.expertModal) {
                this.closeExpert();
                return;
            }
            if (this.levelModal) {
                this.closeLevel();
                return;
            }
            if (this.catalogModal) {
                this.closeCatalog();
                return;
            }
            if (this.panelExpert) {
                this.closePanel();
            }
        },

        // ------------------------------------------------------------------
        // لاگ تغییرات
        // ------------------------------------------------------------------
        toggleLog(id) {
            this.expandedLogs[id] = !this.expandedLogs[id];
        },
        actionClass(action) {
            return ACTION_CLASS[action] || 'bg-slate-100 text-slate-600';
        },
        targetTypeLabel(type) {
            return { expert: 'کارشناس', level: 'سطح دسترسی', catalog: 'ساختار دسترسی' }[type] || type || '—';
        },
    };
}
