import axios from 'axios';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

const bpApi = axios.create({
    baseURL: '/brand-policies/api',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Cache-Control': 'no-cache',
    },
});

if (csrfToken) {
    bpApi.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

const PAYMENT_LABELS = {
    cash: 'فقط نقدی',
    cheque: 'فقط چکی',
    both: 'نقدی و چکی',
};

const OCCASION_STATUS = {
    active: { label: 'فعال', class: 'bg-emerald-50 text-emerald-700 border-emerald-200/70' },
    upcoming: { label: 'پیش‌رو', class: 'bg-sky-50 text-sky-700 border-sky-200/70' },
    expired: { label: 'منقضی', class: 'bg-slate-100 text-slate-500 border-slate-200' },
    disabled: { label: 'غیرفعال', class: 'bg-rose-50 text-rose-600 border-rose-200/70' },
};

const ACTION_CLASS = {
    create: 'bg-emerald-50 text-emerald-700',
    save: 'bg-indigo-50 text-indigo-700',
    bulk: 'bg-amber-50 text-amber-800',
    copy: 'bg-sky-50 text-sky-700',
    revert: 'bg-rose-50 text-rose-700',
    expire: 'bg-slate-100 text-slate-600',
};

const ROLE_CLASS = {
    owner: 'bg-amber-50 text-amber-800 border-amber-200/70',
    expert: 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
    modir: 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
    sabekar: 'bg-violet-50 text-violet-700 border-violet-200/70',
    karshenas: 'bg-slate-100 text-slate-600 border-slate-200',
    system: 'bg-amber-50 text-amber-800 border-amber-200/70',
};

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

const clone = (value) => JSON.parse(JSON.stringify(value));

export function brandPolicyApp(initial = {}) {
    const abilities = initial.abilities || {};

    return {
        canEdit: !!initial.canEdit,
        canBulk: abilities.bulk !== undefined ? !!abilities.bulk : !!initial.canEdit,
        canCopy: abilities.copy !== undefined ? !!abilities.copy : !!initial.canEdit,
        canRevert: abilities.revert !== undefined ? !!abilities.revert : !!initial.canEdit,
        canView: abilities.view !== undefined ? !!abilities.view : true,
        actor: initial.actor || { name: 'مهمان', role: 'karshenas', roleLabel: 'کارشناس (مهمان)' },
        brands: [],
        logs: [],
        today: initial.today || '',
        loading: true,

        viewMode: 'cards',
        tab: 'brands',
        search: '',
        paymentFilter: 'all',
        occasionFilter: 'all',
        selected: [],

        modal: null,
        readOnlyDetail: false,
        draft: null,
        original: null,

        confirming: false,
        confirmBox: {
            open: false,
            title: '',
            action: null,
            payload: null,
            groups: [],
            returnModal: null,
        },

        copySource: null,
        copyTargets: [],
        copyParts: { discounts: true, terms: true, occasions: true },
        copySearch: '',

        bulkMode: 'discount',
        bulkDiscount: { cash: '', cheque: '', special: '', price: '' },
        bulkOccasion: { title: '', percent: '', starts: '', ends: '' },

        versionsBrand: null,
        versions: [],
        versionsLoading: false,
        compareVersionId: null,

        logSearch: '',
        logAction: 'all',
        expandedLogs: {},

        toast: { show: false, message: '', timer: null },

        async init() {
            this.viewMode = localStorage.getItem('bp_view') || 'cards';
            await this.loadData();
        },

        async loadData() {
            this.loading = true;
            try {
                const { data } = await bpApi.get('/data', { params: { _t: Date.now() } });
                this.brands = data.brands || [];
                this.logs = data.logs || [];
                this.today = data.today || '';
                this.canEdit = !!data.canEdit;
                if (data.abilities) {
                    this.canView = data.abilities.view !== false;
                    this.canBulk = !!data.abilities.bulk;
                    this.canCopy = !!data.abilities.copy;
                    this.canRevert = !!data.abilities.revert;
                }
                this.actor = data.actor || this.actor;
                this.selected = this.selected.filter((id) => this.brands.some((b) => b.id === id));
            } catch {
                this.notify('خطا در دریافت اطلاعات برندها');
            } finally {
                this.loading = false;
            }
        },

        notify(message) {
            this.toast.message = message;
            this.toast.show = true;
            clearTimeout(this.toast.timer);
            this.toast.timer = setTimeout(() => {
                this.toast.show = false;
            }, 3200);
        },

        // ------------------------------------------------------------------
        // Helpers نمایشی
        // ------------------------------------------------------------------
        faNum(value) {
            return String(value ?? '').replace(/\d/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
        },
        normalizeDigits(value) {
            return String(value ?? '')
                .replace(/[۰-۹]/g, (d) => String('۰۱۲۳۴۵۶۷۸۹'.indexOf(d)))
                .replace(/[٠-٩]/g, (d) => String('٠١٢٣٤٥٦٧٨٩'.indexOf(d)));
        },
        num(value, fallback = 0) {
            const n = parseFloat(this.normalizeDigits(value));
            return Number.isFinite(n) ? n : fallback;
        },
        numberText(value) {
            const n = Number(value);
            if (!Number.isFinite(n)) return '۰';
            return this.faNum(n.toLocaleString('en-US', { maximumFractionDigits: 2 }));
        },
        pct(value) {
            return this.numberText(value || 0) + '٪';
        },
        signedPct(value) {
            const n = Number(value) || 0;
            const sign = n > 0 ? '+' : n < 0 ? '−' : '';
            return sign + this.numberText(Math.abs(n)) + '٪';
        },
        money(value) {
            return this.numberText(value || 0) + ' تومان';
        },
        moneyCompact(value) {
            const n = Number(value) || 0;
            if (n >= 1_000_000_000) return this.numberText(n / 1_000_000_000) + ' میلیارد';
            if (n >= 1_000_000) return this.numberText(n / 1_000_000) + ' میلیون';
            return this.numberText(n);
        },
        ladderText(ladder) {
            if (!Array.isArray(ladder) || ladder.length === 0) return 'بدون پله';
            return ladder
                .map((step) => `${this.moneyCompact(step.from)} تا ${this.moneyCompact(step.to)}: ${this.pct(step.percent)}`)
                .join(' | ');
        },
        occasionText(occasion) {
            let text = this.pct(occasion.discountPercent ?? occasion.discount_percent ?? 0);
            const starts = occasion.startsAt ?? occasion.starts_at ?? '';
            const ends = occasion.endsAt ?? occasion.ends_at ?? '';
            if (starts || ends) {
                text += ` | ${starts ? this.dateFa(starts) : '—'} تا ${ends ? this.dateFa(ends) : '—'}`;
            }
            if (occasion.isActive === false || occasion.is_active === false) text += ' (غیرفعال)';
            return text;
        },
        dateFa(value) {
            return value ? this.faNum(value) : '—';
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
        paymentLabel(type) {
            return PAYMENT_LABELS[type] || type || '—';
        },
        paymentClass(type) {
            return {
                cash: 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
                cheque: 'bg-amber-50 text-amber-800 border-amber-200/70',
                both: 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
            }[type] || 'bg-slate-100 text-slate-600 border-slate-200';
        },
        roleClass(role) {
            return ROLE_CLASS[role] || ROLE_CLASS.karshenas;
        },
        actionClass(action) {
            return ACTION_CLASS[action] || 'bg-slate-100 text-slate-600';
        },
        occasionStatus(occasion) {
            return OCCASION_STATUS[occasion.status] || OCCASION_STATUS.disabled;
        },
        avatarStyle(brand) {
            const [from, to] = AVATAR_COLORS[(Number(brand.id) || 0) % AVATAR_COLORS.length];
            return `background: linear-gradient(135deg, ${from}, ${to})`;
        },
        brandInitial(name) {
            return String(name || '?').trim().charAt(0);
        },
        activeOccasion(brand) {
            return (brand.occasions || []).find((occasion) => occasion.status === 'active') || null;
        },

        // ------------------------------------------------------------------
        // فیلترها و انتخاب گروهی
        // ------------------------------------------------------------------
        get filteredBrands() {
            const query = this.search.trim().toLowerCase();

            return this.brands.filter((brand) => {
                if (query && !`${brand.name} ${brand.orgCode}`.toLowerCase().includes(query)) {
                    return false;
                }
                if (this.paymentFilter !== 'all' && brand.paymentType !== this.paymentFilter) {
                    return false;
                }

                const occasions = brand.occasions || [];
                if (this.occasionFilter === 'active' && !occasions.some((o) => o.status === 'active')) return false;
                if (this.occasionFilter === 'expired' && !occasions.some((o) => o.status === 'expired')) return false;
                if (this.occasionFilter === 'none' && occasions.length > 0) return false;

                return true;
            });
        },
        get selectedCount() {
            return this.selected.length;
        },
        get totalOccasions() {
            return this.brands.reduce((sum, brand) => sum + (brand.occasions || []).length, 0);
        },
        get activeOccasionCount() {
            return this.brands.reduce(
                (sum, brand) => sum + (brand.occasions || []).filter((occasion) => occasion.status === 'active').length,
                0
            );
        },
        get allFilteredSelected() {
            const ids = this.filteredBrands.map((brand) => brand.id);
            return ids.length > 0 && ids.every((id) => this.selected.includes(id));
        },
        get selectedBrands() {
            return this.brands.filter((brand) => this.selected.includes(brand.id));
        },
        get filteredCopyTargets() {
            const query = this.copySearch.trim().toLowerCase();
            return this.brands
                .filter((brand) => brand.id !== this.copySource?.id)
                .filter((brand) => !query || `${brand.name} ${brand.orgCode}`.toLowerCase().includes(query));
        },
        toggleSelect(id) {
            this.selected = this.selected.includes(id)
                ? this.selected.filter((item) => item !== id)
                : [...this.selected, id];
        },
        toggleSelectAll() {
            const ids = this.filteredBrands.map((brand) => brand.id);
            this.selected = this.allFilteredSelected
                ? this.selected.filter((id) => !ids.includes(id))
                : [...new Set([...this.selected, ...ids])];
        },
        clearSelection() {
            this.selected = [];
        },
        toggleCopyTarget(id) {
            this.copyTargets = this.copyTargets.includes(id)
                ? this.copyTargets.filter((item) => item !== id)
                : [...this.copyTargets, id];
        },
        toggleAllCopyTargets() {
            const ids = this.filteredCopyTargets.map((brand) => brand.id);
            const allSelected = ids.length > 0 && ids.every((id) => this.copyTargets.includes(id));
            this.copyTargets = allSelected
                ? this.copyTargets.filter((id) => !ids.includes(id))
                : [...new Set([...this.copyTargets, ...ids])];
        },
        setView(mode) {
            this.viewMode = mode;
            localStorage.setItem('bp_view', mode);
        },

        // ------------------------------------------------------------------
        // ویرایش / مشاهده
        // ------------------------------------------------------------------
        emptyDraft() {
            return {
                id: null,
                name: '',
                orgCode: '',
                logo: '',
                paymentType: 'both',
                cashDiscount: 0,
                chequeDiscount: 0,
                priceChangePercent: 0,
                specialDiscount: 0,
                monthlyTerms: { minPurchase: 0, creditCeiling: 0, discountLadder: [] },
                chequeTerms: { durationDays: 30, minPurchase: 0, creditCeiling: 0, discountLadder: [] },
                occasions: [],
            };
        },
        brandToDraft(brand) {
            const data = clone(brand);
            let counter = 0;

            return {
                id: data.id,
                name: data.name || '',
                orgCode: data.orgCode || '',
                logo: data.logo || '',
                paymentType: data.paymentType || 'both',
                cashDiscount: Number(data.cashDiscount || 0),
                chequeDiscount: Number(data.chequeDiscount || 0),
                priceChangePercent: Number(data.priceChangePercent || 0),
                specialDiscount: Number(data.specialDiscount || 0),
                monthlyTerms: {
                    minPurchase: Number(data.monthlyTerms?.minPurchase || 0),
                    creditCeiling: Number(data.monthlyTerms?.creditCeiling || 0),
                    discountLadder: (data.monthlyTerms?.discountLadder || []).map((step) => ({
                        from: Number(step.from || 0),
                        to: Number(step.to || 0),
                        percent: Number(step.percent || 0),
                    })),
                },
                chequeTerms: {
                    durationDays: Number(data.chequeTerms?.durationDays || 30),
                    minPurchase: Number(data.chequeTerms?.minPurchase || 0),
                    creditCeiling: Number(data.chequeTerms?.creditCeiling || 0),
                    discountLadder: (data.chequeTerms?.discountLadder || []).map((step) => ({
                        from: Number(step.from || 0),
                        to: Number(step.to || 0),
                        percent: Number(step.percent || 0),
                    })),
                },
                occasions: (data.occasions || []).map((occasion) => ({
                    _key: 'existing-' + occasion.id,
                    id: occasion.id,
                    title: occasion.title || '',
                    discountPercent: Number(occasion.discountPercent || 0),
                    startsAt: occasion.startsAt || '',
                    endsAt: occasion.endsAt || '',
                    isActive: occasion.isActive !== false,
                    status: occasion.status,
                })),
            };
        },
        snapshotToDraft(data) {
            return {
                id: data.id ?? null,
                name: data.name || '',
                orgCode: data.orgCode ?? data.org_code ?? '',
                logo: data.logo || '',
                paymentType: data.paymentType ?? data.payment_type ?? 'both',
                cashDiscount: Number(data.cashDiscount ?? data.cash_discount ?? 0),
                chequeDiscount: Number(data.chequeDiscount ?? data.cheque_discount ?? 0),
                priceChangePercent: Number(data.priceChangePercent ?? data.price_change_percent ?? 0),
                specialDiscount: Number(data.specialDiscount ?? data.special_discount ?? 0),
                monthlyTerms: {
                    minPurchase: Number((data.monthlyTerms ?? data.monthly_terms)?.minPurchase ?? (data.monthlyTerms ?? data.monthly_terms)?.min_purchase ?? 0),
                    creditCeiling: Number((data.monthlyTerms ?? data.monthly_terms)?.creditCeiling ?? (data.monthlyTerms ?? data.monthly_terms)?.credit_ceiling ?? 0),
                    discountLadder: ((data.monthlyTerms ?? data.monthly_terms)?.discountLadder ?? (data.monthlyTerms ?? data.monthly_terms)?.discount_ladder ?? []).map((step) => ({
                        from: Number(step.from || 0),
                        to: Number(step.to || 0),
                        percent: Number(step.percent || 0),
                    })),
                },
                chequeTerms: {
                    durationDays: Number((data.chequeTerms ?? data.cheque_terms)?.durationDays ?? (data.chequeTerms ?? data.cheque_terms)?.duration_days ?? 30),
                    minPurchase: Number((data.chequeTerms ?? data.cheque_terms)?.minPurchase ?? (data.chequeTerms ?? data.cheque_terms)?.min_purchase ?? 0),
                    creditCeiling: Number((data.chequeTerms ?? data.cheque_terms)?.creditCeiling ?? (data.chequeTerms ?? data.cheque_terms)?.credit_ceiling ?? 0),
                    discountLadder: ((data.chequeTerms ?? data.cheque_terms)?.discountLadder ?? (data.chequeTerms ?? data.cheque_terms)?.discount_ladder ?? []).map((step) => ({
                        from: Number(step.from || 0),
                        to: Number(step.to || 0),
                        percent: Number(step.percent || 0),
                    })),
                },
                occasions: (data.occasions || []).map((occasion) => ({
                    _key: occasion.id ? 'existing-' + occasion.id : 'new-' + (occasion._key || occasion.title || Math.random()),
                    id: occasion.id ?? null,
                    title: occasion.title || '',
                    discountPercent: Number(occasion.discountPercent ?? occasion.discount_percent ?? 0),
                    startsAt: occasion.startsAt ?? occasion.starts_at ?? '',
                    endsAt: occasion.endsAt ?? occasion.ends_at ?? '',
                    isActive: (occasion.isActive ?? occasion.is_active) !== false,
                    status: occasion.status,
                })),
            };
        },
        openView(brand) {
            this.draft = this.brandToDraft(brand);
            this.original = clone(this.draft);
            this.readOnlyDetail = true;
            this.modal = 'edit';
        },
        openEdit(brand) {
            if (!this.canEdit) {
                this.notify('فقط نقش مدیر یا برنامه‌نویس اجازه ویرایش دارد.');
                return;
            }
            this.draft = this.brandToDraft(brand);
            this.original = clone(this.draft);
            this.readOnlyDetail = false;
            this.modal = 'edit';
        },
        openCreate() {
            if (!this.canEdit) {
                this.notify('فقط نقش مدیر یا برنامه‌نویس اجازه ایجاد برند دارد.');
                return;
            }
            this.draft = this.emptyDraft();
            this.original = clone(this.draft);
            this.readOnlyDetail = false;
            this.modal = 'edit';
        },
        closeModal() {
            this.modal = null;
            this.draft = null;
            this.original = null;
            this.compareVersionId = null;
        },
        onEscape() {
            if (this.confirmBox.open) {
                this.cancelConfirm();
                return;
            }
            if (this.modal) {
                this.closeModal();
            }
        },
        onPaymentTypeChange() {
            if (!this.draft) return;
            if (this.draft.paymentType === 'cash') this.draft.chequeDiscount = 0;
            if (this.draft.paymentType === 'cheque') this.draft.cashDiscount = 0;
        },
        addLadder(kind) {
            this.draft[kind].discountLadder.push({ from: 0, to: 0, percent: 0 });
        },
        removeLadder(kind, index) {
            this.draft[kind].discountLadder.splice(index, 1);
        },
        addOccasion() {
            this.draft.occasions.push({
                _key: 'new-' + Date.now() + '-' + Math.round(Math.random() * 1000),
                id: null,
                title: '',
                discountPercent: 0,
                startsAt: '',
                endsAt: '',
                isActive: true,
            });
        },
        removeOccasion(index) {
            this.draft.occasions.splice(index, 1);
        },
        handleLogo(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                this.notify('حجم لوگو باید کمتر از ۲ مگابایت باشد.');
                event.target.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = () => {
                this.draft.logo = reader.result;
            };
            reader.readAsDataURL(file);
        },
        removeLogo() {
            this.draft.logo = '';
        },

        // ------------------------------------------------------------------
        // اعتبارسنجی و ساخت Payload
        // ------------------------------------------------------------------
        normalizeJalali(value) {
            if (value === null || value === undefined) return null;
            let text = this.normalizeDigits(String(value)).trim();
            if (text === '') return null;
            text = text.replace(/[-. ]/g, '/');
            const match = text.match(/^(\d{4})\/(\d{1,2})\/(\d{1,2})$/);
            if (!match) return null;
            const year = Number(match[1]);
            const month = Number(match[2]);
            const day = Number(match[3]);
            if (year < 1200 || year > 1700 || month < 1 || month > 12 || day < 1 || day > 31) return null;
            return `${match[1]}/${String(month).padStart(2, '0')}/${String(day).padStart(2, '0')}`;
        },
        validateLadder(ladder, label) {
            for (const step of ladder) {
                const from = Number(step.from);
                const to = Number(step.to);
                const percent = Number(step.percent);
                if (!Number.isFinite(from) || from < 0 || !Number.isFinite(to) || to < 0) {
                    this.notify(`مقادیر ${label} باید عددی و مثبت باشند.`);
                    return false;
                }
                if (to < from) {
                    this.notify(`در ${label}، پایان هر بازه نباید کمتر از شروع آن باشد.`);
                    return false;
                }
                if (!Number.isFinite(percent) || percent < 0 || percent > 100) {
                    this.notify(`درصد ${label} باید بین ۰ تا ۱۰۰ باشد.`);
                    return false;
                }
            }
            return true;
        },
        buildPayload() {
            const draft = this.draft;

            if (!draft.name.trim() || !draft.orgCode.trim()) {
                this.notify('نام برند و کد سازمانی را وارد کنید.');
                return null;
            }

            const cashDiscount = this.num(draft.cashDiscount);
            const chequeDiscount = this.num(draft.chequeDiscount);
            const priceChange = this.num(draft.priceChangePercent);
            const specialDiscount = this.num(draft.specialDiscount);

            if (cashDiscount < 0 || cashDiscount > 100 || chequeDiscount < 0 || chequeDiscount > 100) {
                this.notify('درصد تخفیف نقدی/چکی باید بین ۰ تا ۱۰۰ باشد.');
                return null;
            }
            if (priceChange < -100 || priceChange > 1000) {
                this.notify('درصد تغییر قیمت باید بین ۱۰۰- تا ۱۰۰۰ باشد.');
                return null;
            }
            if (specialDiscount < 0 || specialDiscount > 100) {
                this.notify('درصد تخفیف ویژه باید بین ۰ تا ۱۰۰ باشد.');
                return null;
            }

            const monthlyLadder = draft.monthlyTerms.discountLadder.map((step) => ({
                from: this.num(step.from),
                to: this.num(step.to),
                percent: this.num(step.percent),
            }));
            const chequeLadder = draft.chequeTerms.discountLadder.map((step) => ({
                from: this.num(step.from),
                to: this.num(step.to),
                percent: this.num(step.percent),
            }));

            if (!this.validateLadder(monthlyLadder, 'پلکان ماهانه')) return null;
            if (!this.validateLadder(chequeLadder, 'پلکان چکی')) return null;

            const duration = this.num(draft.chequeTerms.durationDays, 30);
            if (duration < 1 || duration > 3650) {
                this.notify('مدت چک باید بین ۱ تا ۳۶۵۰ روز باشد.');
                return null;
            }

            const occasions = [];
            for (const occasion of draft.occasions) {
                const title = (occasion.title || '').trim();
                if (!title) {
                    this.notify('عنوان همه مناسبت‌ها را وارد کنید.');
                    return null;
                }
                const starts = this.normalizeJalali(occasion.startsAt);
                const ends = this.normalizeJalali(occasion.endsAt);
                if ((occasion.startsAt || '').trim() && !starts) {
                    this.notify(`تاریخ شروع مناسبت «${title}» معتبر نیست.`);
                    return null;
                }
                if ((occasion.endsAt || '').trim() && !ends) {
                    this.notify(`تاریخ پایان مناسبت «${title}» معتبر نیست.`);
                    return null;
                }
                if (starts && ends && ends < starts) {
                    this.notify(`در مناسبت «${title}»، تاریخ پایان باید بعد از شروع باشد.`);
                    return null;
                }
                const percent = this.num(occasion.discountPercent);
                if (percent < 0 || percent > 100) {
                    this.notify(`درصد مناسبت «${title}» باید بین ۰ تا ۱۰۰ باشد.`);
                    return null;
                }
                occasions.push({
                    _key: occasion._key,
                    id: occasion.id || null,
                    title,
                    discountPercent: percent,
                    startsAt: starts || '',
                    endsAt: ends || '',
                    isActive: occasion.isActive !== false,
                });
            }

            monthlyLadder.sort((a, b) => a.from - b.from);
            chequeLadder.sort((a, b) => a.from - b.from);

            return {
                name: draft.name.trim(),
                orgCode: draft.orgCode.trim(),
                logo: draft.logo || null,
                paymentType: draft.paymentType,
                cashDiscount: draft.paymentType === 'cheque' ? 0 : cashDiscount,
                chequeDiscount: draft.paymentType === 'cash' ? 0 : chequeDiscount,
                priceChangePercent: priceChange,
                specialDiscount,
                monthlyTerms: {
                    minPurchase: this.num(draft.monthlyTerms.minPurchase),
                    creditCeiling: this.num(draft.monthlyTerms.creditCeiling),
                    discountLadder: monthlyLadder,
                },
                chequeTerms: {
                    durationDays: duration,
                    minPurchase: this.num(draft.chequeTerms.minPurchase),
                    creditCeiling: this.num(draft.chequeTerms.creditCeiling),
                    discountLadder: chequeLadder,
                },
                occasions,
            };
        },

        // ------------------------------------------------------------------
        // مقایسه (Diff) سمت کلاینت
        // ------------------------------------------------------------------
        scalarKey(value) {
            if (Array.isArray(value) || (value && typeof value === 'object')) return JSON.stringify(value);
            if (typeof value === 'boolean') return value ? '1' : '0';
            if (typeof value === 'number') return String(value);
            return String(value ?? '');
        },
        logoLabel(value) {
            if (!value) return 'ندارد';
            if (String(value).startsWith('data:')) return 'دارد (فایل جدید)';
            const name = String(value).split('/').filter(Boolean).pop();
            return name ? `دارد (${name})` : 'دارد';
        },
        computeDiff(before, after) {
            const changes = [];
            const add = (label, oldValue, newValue, format) => {
                if (this.scalarKey(oldValue) !== this.scalarKey(newValue)) {
                    changes.push({
                        label,
                        before: format ? format(oldValue) : String(oldValue ?? '—'),
                        after: format ? format(newValue) : String(newValue ?? '—'),
                    });
                }
            };

            add('نام برند', before.name, after.name);
            add('کد سازمانی', before.orgCode, after.orgCode);
            add('لوگو', before.logo || '', after.logo || '', (v) => this.logoLabel(v));
            add('نوع پرداخت', before.paymentType, after.paymentType, (v) => this.paymentLabel(v));
            add('تخفیف نقدی', before.cashDiscount, after.cashDiscount, (v) => this.pct(v));
            add('تخفیف چکی', before.chequeDiscount, after.chequeDiscount, (v) => this.pct(v));
            add('تغییر قیمت لیست', before.priceChangePercent, after.priceChangePercent, (v) => this.signedPct(v));
            add('تخفیف ویژه', before.specialDiscount, after.specialDiscount, (v) => this.pct(v));

            add('حداقل خرید ماهانه', before.monthlyTerms?.minPurchase, after.monthlyTerms?.minPurchase, (v) => this.money(v));
            add('سقف اعتبار ماهانه', before.monthlyTerms?.creditCeiling, after.monthlyTerms?.creditCeiling, (v) => this.money(v));
            add('پلکان تخفیف ماهانه', before.monthlyTerms?.discountLadder, after.monthlyTerms?.discountLadder, (v) => this.ladderText(v));

            add('مدت چک', before.chequeTerms?.durationDays, after.chequeTerms?.durationDays, (v) => this.faNum(v || 0) + ' روز');
            add('حداقل خرید چکی', before.chequeTerms?.minPurchase, after.chequeTerms?.minPurchase, (v) => this.money(v));
            add('سقف اعتبار چکی', before.chequeTerms?.creditCeiling, after.chequeTerms?.creditCeiling, (v) => this.money(v));
            add('پلکان تخفیف چکی', before.chequeTerms?.discountLadder, after.chequeTerms?.discountLadder, (v) => this.ladderText(v));

            // مناسبت‌ها
            const beforeOccasions = before.occasions || [];
            const afterOccasions = after.occasions || [];
            const keyOf = (occasion, index) => {
                if (occasion.id) return 'id:' + occasion.id;
                return 'key:' + (occasion._key || `${occasion.title}|${occasion.startsAt || ''}|${occasion.endsAt || ''}` || index);
            };

            const oldMap = new Map(beforeOccasions.map((o, i) => [keyOf(o, i), o]));
            const newMap = new Map(afterOccasions.map((o, i) => [keyOf(o, i), o]));

            for (const [key, oldOccasion] of oldMap) {
                if (!newMap.has(key)) {
                    changes.push({
                        label: `مناسبت «${oldOccasion.title}»`,
                        before: this.occasionText(oldOccasion),
                        after: 'حذف شد',
                    });
                }
            }

            for (const [key, newOccasion] of newMap) {
                if (!oldMap.has(key)) {
                    changes.push({
                        label: `مناسبت «${newOccasion.title}»`,
                        before: '—',
                        after: this.occasionText(newOccasion),
                    });
                    continue;
                }

                const oldOccasion = oldMap.get(key);
                const parts = [];
                if ((oldOccasion.title || '') !== (newOccasion.title || '')) {
                    parts.push(`عنوان: ${oldOccasion.title || '—'} → ${newOccasion.title || '—'}`);
                }
                if (Number(oldOccasion.discountPercent) !== Number(newOccasion.discountPercent)) {
                    parts.push(`تخفیف: ${this.pct(oldOccasion.discountPercent)} → ${this.pct(newOccasion.discountPercent)}`);
                }
                if ((oldOccasion.startsAt || '') !== (newOccasion.startsAt || '')) {
                    parts.push(`شروع: ${this.dateFa(oldOccasion.startsAt)} → ${this.dateFa(newOccasion.startsAt)}`);
                }
                if ((oldOccasion.endsAt || '') !== (newOccasion.endsAt || '')) {
                    parts.push(`پایان: ${this.dateFa(oldOccasion.endsAt)} → ${this.dateFa(newOccasion.endsAt)}`);
                }
                if ((oldOccasion.isActive !== false) !== (newOccasion.isActive !== false)) {
                    parts.push(`وضعیت: ${oldOccasion.isActive !== false ? 'فعال' : 'غیرفعال'} → ${newOccasion.isActive !== false ? 'فعال' : 'غیرفعال'}`);
                }
                if (parts.length) {
                    changes.push({
                        label: `مناسبت «${oldOccasion.title}»`,
                        before: this.occasionText(oldOccasion),
                        after: parts.join('؛ '),
                    });
                }
            }

            return changes;
        },

        // ------------------------------------------------------------------
        // ذخیره با تایید
        // ------------------------------------------------------------------
        requestSave() {
            if (!this.canEdit || this.readOnlyDetail) return;

            const isCreate = !this.draft.id;
            const payload = this.buildPayload();
            if (!payload) return;

            if (
                isCreate &&
                this.brands.some((brand) => brand.orgCode.trim().toLowerCase() === payload.orgCode.toLowerCase())
            ) {
                this.notify('این کد سازمانی قبلاً استفاده شده است.');
                return;
            }

            const diff = isCreate
                ? [{ label: 'برند جدید', before: '—', after: payload.name }]
                : this.computeDiff(this.original, payload);

            if (!isCreate && diff.length === 0) {
                this.notify('تغییری برای ذخیره وجود ندارد.');
                return;
            }

            this.openConfirm({
                title: isCreate ? 'تأیید ایجاد برند جدید' : `تأیید ویرایش سیاست «${payload.name}»`,
                action: isCreate ? 'create' : 'update',
                payload,
                brandId: isCreate ? null : this.draft.id,
                groups: [{ title: isCreate ? 'خلاصه ایجاد' : 'خلاصه تغییرات', changes: diff }],
                returnModal: 'edit',
            });
        },

        // ------------------------------------------------------------------
        // کپی سیاست
        // ------------------------------------------------------------------
        openCopy(brand) {
            if (!this.canCopy) {
                this.notify('سطح دسترسی شما اجازه کپی سیاست را ندارد.');
                return;
            }
            this.copySource = clone(brand);
            this.copyTargets = [];
            this.copyParts = { discounts: true, terms: true, occasions: true };
            this.copySearch = '';
            this.modal = 'copy';
        },
        requestCopy() {
            if (!this.copySource || this.copyTargets.length === 0) {
                this.notify('حداقل یک برند مقصد انتخاب کنید.');
                return;
            }
            const parts = Object.keys(this.copyParts).filter((key) => this.copyParts[key]);
            if (parts.length === 0) {
                this.notify('حداقل یکی از بخش‌های سیاست را برای کپی انتخاب کنید.');
                return;
            }

            const source = this.brandToDraft(this.copySource);
            const groups = [];

            for (const targetId of this.copyTargets) {
                const brand = this.brands.find((item) => item.id === targetId);
                if (!brand) continue;
                const before = this.brandToDraft(brand);
                const after = clone(before);

                if (parts.includes('discounts')) {
                    after.paymentType = source.paymentType;
                    after.cashDiscount = source.cashDiscount;
                    after.chequeDiscount = source.chequeDiscount;
                    after.priceChangePercent = source.priceChangePercent;
                    after.specialDiscount = source.specialDiscount;
                }
                if (parts.includes('terms')) {
                    after.monthlyTerms = clone(source.monthlyTerms);
                    after.chequeTerms = clone(source.chequeTerms);
                }
                if (parts.includes('occasions')) {
                    after.occasions = (source.occasions || []).map((occasion, index) => ({
                        ...clone(occasion),
                        _key: 'copy-' + targetId + '-' + index,
                        id: null,
                    }));
                }

                const changes = this.computeDiff(before, after);
                if (changes.length) groups.push({ title: brand.name, changes });
            }

            if (groups.length === 0) {
                this.notify('با این انتخاب‌ها تغییری ایجاد نمی‌شود.');
                return;
            }

            this.openConfirm({
                title: `تأیید کپی سیاست «${this.copySource.name}»`,
                action: 'copy',
                payload: { targetIds: this.copyTargets, parts },
                brandId: this.copySource.id,
                groups,
                returnModal: 'copy',
            });
        },

        // ------------------------------------------------------------------
        // عملیات گروهی
        // ------------------------------------------------------------------
        openBulk() {
            if (!this.canBulk) {
                this.notify('سطح دسترسی شما اجازه عملیات گروهی را ندارد.');
                return;
            }
            if (this.selected.length === 0) {
                this.notify('ابتدا برندها را انتخاب کنید.');
                return;
            }
            this.bulkMode = 'discount';
            this.bulkDiscount = { cash: '', cheque: '', special: '', price: '' };
            this.bulkOccasion = { title: '', percent: '', starts: '', ends: '' };
            this.modal = 'bulk';
        },
        bulkDiscountPayload() {
            const discount = {};
            if (this.bulkDiscount.cash !== '') discount.cashDiscount = this.num(this.bulkDiscount.cash);
            if (this.bulkDiscount.cheque !== '') discount.chequeDiscount = this.num(this.bulkDiscount.cheque);
            if (this.bulkDiscount.special !== '') discount.specialDiscount = this.num(this.bulkDiscount.special);
            if (this.bulkDiscount.price !== '') discount.priceChangePercent = this.num(this.bulkDiscount.price);
            return discount;
        },
        requestBulk() {
            if (this.selected.length === 0) {
                this.notify('برندی انتخاب نشده است.');
                return;
            }

            const groups = [];
            let payload;

            if (this.bulkMode === 'discount') {
                const discount = this.bulkDiscountPayload();
                if (Object.keys(discount).length === 0) {
                    this.notify('حداقل یکی از فیلدهای تخفیف را وارد کنید.');
                    return;
                }
                for (const [key, value] of Object.entries(discount)) {
                    if (['cashDiscount', 'chequeDiscount', 'specialDiscount'].includes(key) && (value < 0 || value > 100)) {
                        this.notify('درصد تخفیف باید بین ۰ تا ۱۰۰ باشد.');
                        return;
                    }
                    if (key === 'priceChangePercent' && (value < -100 || value > 1000)) {
                        this.notify('درصد تغییر قیمت باید بین ۱۰۰- تا ۱۰۰۰ باشد.');
                        return;
                    }
                }

                for (const brand of this.selectedBrands) {
                    const before = this.brandToDraft(brand);
                    const after = clone(before);
                    if ('cashDiscount' in discount) after.cashDiscount = discount.cashDiscount;
                    if ('chequeDiscount' in discount) after.chequeDiscount = discount.chequeDiscount;
                    if ('specialDiscount' in discount) after.specialDiscount = discount.specialDiscount;
                    if ('priceChangePercent' in discount) after.priceChangePercent = discount.priceChangePercent;
                    const changes = this.computeDiff(before, after);
                    if (changes.length) groups.push({ title: brand.name, changes });
                }

                payload = { brandIds: [...this.selected], operation: 'discount', discount };
            } else {
                const title = this.bulkOccasion.title.trim();
                if (!title) {
                    this.notify('عنوان مناسبت را وارد کنید.');
                    return;
                }
                const percent = this.num(this.bulkOccasion.percent);
                if (percent < 0 || percent > 100) {
                    this.notify('درصد مناسبت باید بین ۰ تا ۱۰۰ باشد.');
                    return;
                }
                const starts = this.normalizeJalali(this.bulkOccasion.starts);
                const ends = this.normalizeJalali(this.bulkOccasion.ends);
                if (this.bulkOccasion.starts.trim() && !starts) {
                    this.notify('تاریخ شروع مناسبت معتبر نیست.');
                    return;
                }
                if (this.bulkOccasion.ends.trim() && !ends) {
                    this.notify('تاریخ پایان مناسبت معتبر نیست.');
                    return;
                }
                if (starts && ends && ends < starts) {
                    this.notify('تاریخ پایان باید بعد از شروع باشد.');
                    return;
                }

                const occasionText = `${title} | ${this.pct(percent)} | ${starts ? this.dateFa(starts) : '—'} تا ${ends ? this.dateFa(ends) : '—'}`;
                for (const brand of this.selectedBrands) {
                    groups.push({
                        title: brand.name,
                        changes: [{ label: 'افزودن مناسبت', before: '—', after: occasionText }],
                    });
                }

                payload = {
                    brandIds: [...this.selected],
                    operation: 'occasion',
                    occasion: {
                        title,
                        discountPercent: percent,
                        startsAt: starts || '',
                        endsAt: ends || '',
                        isActive: true,
                    },
                };
            }

            if (groups.length === 0) {
                this.notify('با این مقادیر تغییری ایجاد نمی‌شود.');
                return;
            }

            this.openConfirm({
                title: `تأیید عملیات گروهی روی ${this.selected.length} برند`,
                action: 'bulk',
                payload,
                groups,
                returnModal: 'bulk',
            });
        },

        // ------------------------------------------------------------------
        // نسخه‌ها و بازگشت
        // ------------------------------------------------------------------
        async openVersions(brand) {
            this.versionsBrand = clone(brand);
            this.versions = [];
            this.compareVersionId = null;
            this.versionsLoading = true;
            this.modal = 'versions';

            try {
                const { data } = await bpApi.get(`/brands/${brand.id}/versions`);
                this.versions = data.versions || [];
            } catch {
                this.notify('خطا در دریافت تاریخچه نسخه‌ها');
            } finally {
                this.versionsLoading = false;
            }
        },
        toggleCompare(version) {
            this.compareVersionId = this.compareVersionId === version.id ? null : version.id;
        },
        requestRevert(version) {
            if (!this.canRevert) {
                this.notify('سطح دسترسی شما اجازه بازگشت به نسخه را ندارد.');
                return;
            }

            const current = this.brandToDraft(this.versionsBrand);
            const target = this.snapshotToDraft(version.data || {});
            const changes = this.computeDiff(current, target);

            if (changes.length === 0) {
                this.notify('این نسخه با وضعیت فعلی یکسان است.');
                return;
            }

            this.openConfirm({
                title: `تأیید بازگشت «${this.versionsBrand.name}» به نسخه ${this.faNum(version.version)}`,
                action: 'revert',
                payload: { brandId: this.versionsBrand.id, version: version.version },
                groups: [{ title: 'تغییرات بازگشت', changes }],
                returnModal: 'versions',
            });
        },

        // ------------------------------------------------------------------
        // تایید نهایی
        // ------------------------------------------------------------------
        openConfirm({ title, action, payload, brandId = null, groups = [], returnModal = null }) {
            this.confirmBox = {
                open: true,
                title,
                action,
                payload,
                brandId,
                groups,
                returnModal,
                busy: false,
            };
        },
        cancelConfirm() {
            this.confirmBox.open = false;
        },
        async runConfirm() {
            if (this.confirmBox.busy) return;
            this.confirmBox.busy = true;
            this.confirming = true;

            const box = this.confirmBox;

            try {
                if (box.action === 'create') {
                    await bpApi.post('/brands', box.payload);
                } else if (box.action === 'update') {
                    await bpApi.put(`/brands/${box.brandId}`, box.payload);
                } else if (box.action === 'bulk') {
                    await bpApi.post('/bulk', box.payload);
                } else if (box.action === 'copy') {
                    await bpApi.post(`/brands/${box.brandId}/copy`, box.payload);
                } else if (box.action === 'revert') {
                    await bpApi.post(`/brands/${box.payload.brandId}/revert/${box.payload.version}`);
                }

                await this.loadData();
                this.confirmBox.open = false;
                this.closeModal();
                this.selected = [];

                const messages = {
                    create: 'برند جدید ایجاد شد و نسخه اول ثبت شد.',
                    update: 'تغییرات ذخیره شد و نسخه جدید ساخته شد.',
                    bulk: 'عملیات گروهی با موفقیت اعمال شد.',
                    copy: 'سیاست برند با موفقیت کپی شد.',
                    revert: 'برند به نسخه انتخاب‌شده بازگردانده شد.',
                };
                this.notify(messages[box.action] || 'ذخیره شد.');
            } catch (error) {
                this.notify(this.errorMessage(error));
            } finally {
                this.confirmBox.busy = false;
                this.confirming = false;
            }
        },
        errorMessage(error) {
            const response = error?.response;
            if (response?.data?.errors) {
                const first = Object.values(response.data.errors)[0];
                return Array.isArray(first) ? first[0] : String(first);
            }
            if (response?.data?.message) return response.data.message;
            if (response?.status === 403) return 'دسترسی ویرایش ندارید.';
            if (response?.status === 419) return 'نشست منقضی شده است؛ صفحه را دوباره بارگذاری کنید.';
            return 'خطا در ذخیره اطلاعات. دوباره تلاش کنید.';
        },

        // ------------------------------------------------------------------
        // لاگ‌ها
        // ------------------------------------------------------------------
        openLogs() {
            this.tab = 'logs';
            this.loadLogs();
        },
        async loadLogs() {
            try {
                const { data } = await bpApi.get('/logs', { params: { _t: Date.now() } });
                this.logs = data.logs || [];
            } catch {
                this.notify('خطا در دریافت لاگ تغییرات');
            }
        },
        get filteredLogs() {
            const query = this.logSearch.trim().toLowerCase();
            return this.logs.filter((log) => {
                if (this.logAction !== 'all' && log.action !== this.logAction) return false;
                if (!query) return true;
                return `${log.brandName || ''} ${log.actorName || ''} ${log.note || ''}`
                    .toLowerCase()
                    .includes(query);
            });
        },
        toggleLog(id) {
            this.expandedLogs[id] = !this.expandedLogs[id];
        },
    };
}
