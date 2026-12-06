<?php

/*
|--------------------------------------------------------------------------
| جدول سطوح دسترسی کارشناسان
|--------------------------------------------------------------------------
| ساختار «گروه -> زیرماژول -> اکشن» برای همه‌ی ماژول‌های همین CRM.
| فقط صاحب‌کار (owner) می‌تواند سطح دسترسی بسازد/ویرایش کند؛ بقیه نقش‌ها
| فقط مشاهده دارند. این فایل منبع واحد ماژول‌ها برای UI و اعتبارسنجی سرور است.
*/

return [
    'roles' => [
        'owner' => 'صاحب‌کار',
        'expert' => 'کارشناس',
    ],

    'role_badges' => [
        'owner' => 'bg-amber-50 text-amber-800 border-amber-200/70',
        'expert' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
        'guest' => 'bg-slate-100 text-slate-500 border-slate-200',
    ],

    'groups' => [
        [
            'key' => 'sales',
            'label' => 'فروش و برندها',
            'icon' => '🏷',
            'description' => 'سیاست تخفیف، شرایط فروش و مدیریت برندها',
            'modules' => [
                [
                    'key' => 'brand-policy',
                    'label' => 'جدول سیاست فروش برندها',
                    'description' => 'مشاهده، ویرایش، عملیات گروهی، کپی سیاست و بازگردانی نسخه',
                    'actions' => [
                        'view' => 'مشاهده و جستجو',
                        'edit' => 'ثبت و ویرایش',
                        'bulk' => 'عملیات گروهی',
                        'copy' => 'کپی سیاست',
                        'revert' => 'بازگردانی نسخه',
                    ],
                ],
            ],
        ],
        [
            'key' => 'project',
            'label' => 'مدیریت پروژه',
            'icon' => '📋',
            'description' => 'تسک‌ها، زیرتسک‌ها و ایده‌های بهبود',
            'modules' => [
                [
                    'key' => 'tasks',
                    'label' => 'تسک‌ها',
                    'description' => 'ثبت، پیگیری پیشرفت و تکمیل تسک‌ها',
                    'actions' => [
                        'view' => 'مشاهده و جستجو',
                        'create' => 'ثبت تسک',
                        'edit' => 'ویرایش و تغییر وضعیت',
                        'delete' => 'حذف و بازیابی',
                    ],
                ],
                [
                    'key' => 'ideas',
                    'label' => 'ایده‌ها',
                    'description' => 'ثبت و بررسی ایده‌های تیم',
                    'actions' => [
                        'view' => 'مشاهده',
                        'create' => 'ثبت ایده',
                        'edit' => 'ویرایش',
                        'delete' => 'حذف',
                    ],
                ],
            ],
        ],
        [
            'key' => 'reports',
            'label' => 'گزارش‌ها',
            'icon' => '📊',
            'description' => 'گزارش‌های هفتگی و خروجی چاپی',
            'modules' => [
                [
                    'key' => 'reports',
                    'label' => 'گزارش‌های هفتگی',
                    'description' => 'مشاهده، ثبت، ویرایش و چاپ گزارش',
                    'actions' => [
                        'view' => 'مشاهده',
                        'create' => 'ثبت گزارش',
                        'edit' => 'ویرایش',
                        'delete' => 'حذف',
                        'print' => 'چاپ و PDF',
                    ],
                ],
            ],
        ],
        [
            'key' => 'support',
            'label' => 'پشتیبانی مشتریان',
            'icon' => '📞',
            'description' => 'مشکلات و درخواست‌های مشتریان',
            'modules' => [
                [
                    'key' => 'customer-issues',
                    'label' => 'مشکلات مشتریان',
                    'description' => 'ثبت، پیگیری و رفع مشکلات مشتریان',
                    'actions' => [
                        'view' => 'مشاهده و جستجو',
                        'create' => 'ثبت مشکل',
                        'edit' => 'ویرایش و رفع',
                        'delete' => 'حذف',
                    ],
                ],
            ],
        ],
        [
            'key' => 'system',
            'label' => 'مدیریت سیستم',
            'icon' => '⚙️',
            'description' => 'پنل مدیریت و کنترل دسترسی‌ها',
            'modules' => [
                [
                    'key' => 'admin-panel',
                    'label' => 'پنل مدیریت CRM',
                    'description' => 'دسترسی به پنل مدیریت برنامه‌نویس',
                    'actions' => [
                        'view' => 'مشاهده پنل',
                    ],
                ],
                [
                    'key' => 'access-control',
                    'label' => 'سطوح دسترسی کارشناسان',
                    'description' => 'مدیریت کارشناسان، سطوح دسترسی و لاگ تغییرات',
                    'owner_only' => true,
                    'actions' => [
                        'view' => 'مشاهده',
                        'create' => 'ایجاد',
                        'edit' => 'ویرایش',
                        'delete' => 'حذف',
                        'assign' => 'تخصیص به کارشناس',
                    ],
                ],
            ],
        ],
    ],

    // نقش‌های صفحه‌ی سیاست برند (سیستم سبک قبلی) برای سازگاری با صفحه‌ی دسترسی
    'legacy_brand_permissions' => [
        'modir' => ['brand-policy' => ['view', 'edit', 'bulk', 'copy', 'revert']],
        'sabekar' => ['brand-policy' => ['view', 'edit', 'bulk', 'copy', 'revert']],
        'karshenas' => ['brand-policy' => ['view']],
    ],

    // حساب‌های نمایشی فقط برای محیط لوکال؛ در محیط عملیاتی از دیتابیس استفاده می‌شود.
    'demo' => [
        'owner' => [
            'username' => 'sahebkar',
            'password' => 'sahebkar123',
        ],
        'experts' => [
            ['username' => 'karshenas1', 'password' => 'karshenas123'],
            ['username' => 'karshenas2', 'password' => 'karshenas123'],
            ['username' => 'karshenas3', 'password' => 'karshenas123'],
        ],
    ],
];
