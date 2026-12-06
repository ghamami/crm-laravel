<?php

namespace Database\Seeders;

use App\Models\CustomerIssue;
use App\Models\Idea;
use App\Models\Report;
use App\Models\Task;
use App\Models\TaskUpdate;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Task::count() === 0) {
            Task::insert([
                [
                    'title' => 'راه‌اندازی کامل پنل فروش و فاکتور آنلاین',
                    'description' => 'اتصال درگاه پرداخت، صدور خودکار PDF فاکتور و ارسال لینک پرداخت در CRM.',
                    'size' => 'large',
                    'progress' => 78,
                    'is_done' => false,
                    'updated_label' => 'امروز، ۱۴:۲۰',
                    'display_date' => '۱۴۰۵/۰۹/۰۳',
                    'subtasks' => json_encode([
                        ['id' => 1011, 'title' => 'اتصال وب‌سرویس درگاه پرداخت زرین‌پال', 'isDone' => true],
                        ['id' => 1012, 'title' => 'طراحی قالب چاپی و PDF فاکتور رسمی', 'isDone' => true],
                        ['id' => 1013, 'title' => 'ارسال خودکار لینک پرداخت با پیامک', 'isDone' => false],
                    ], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'title' => 'اتصال وب‌هوک تلگرام و اعلان سرنخ‌های جدید',
                    'description' => 'به محض ثبت مشتری جدید در سایت، پیام فوری ارسال شود.',
                    'size' => 'medium',
                    'progress' => 62,
                    'is_done' => false,
                    'updated_label' => 'دیروز',
                    'display_date' => '۱۴۰۵/۰۹/۰۲',
                    'subtasks' => json_encode([
                        ['id' => 1021, 'title' => 'ساخت ربات و تنظیم توکن روی سرور', 'isDone' => true],
                        ['id' => 1022, 'title' => 'ارسال دکمه شیشه‌ای تماس سریع با مشتری', 'isDone' => false],
                    ], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'title' => 'بهینه‌سازی سرعت گزارش‌گیری ماهانه',
                    'description' => 'کش کردن کوئری‌های سنگین لاراول برای باز شدن زیر ۱ ثانیه.',
                    'size' => 'medium',
                    'progress' => 40,
                    'is_done' => false,
                    'updated_label' => '۲ روز پیش',
                    'display_date' => '۱۴۰۵/۰۹/۰۱',
                    'subtasks' => json_encode([], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'title' => 'اصلاح فونت چاپ فاکتورها',
                    'description' => 'یکدست‌سازی فونت فارسی در نسخه چاپی.',
                    'size' => 'small',
                    'progress' => 90,
                    'is_done' => false,
                    'updated_label' => 'امروز',
                    'display_date' => '۱۴۰۵/۰۹/۰۳',
                    'subtasks' => json_encode([
                        ['id' => 1041, 'title' => 'تست چاپ در مرورگر کروم و سافاری', 'isDone' => true],
                    ], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'title' => 'افزودن فیلتر تاریخ شمسی به لیست تماس‌ها',
                    'description' => 'امکان فیلتر بازه زمانی در تاریخچه تماس مشتریان.',
                    'size' => 'small',
                    'progress' => 35,
                    'is_done' => false,
                    'updated_label' => '۳ روز پیش',
                    'display_date' => '۱۴۰۵/۰۸/۳۰',
                    'subtasks' => json_encode([], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'title' => 'مهاجرت سرور به نسخه جدید PHP 8.3',
                    'description' => 'ارتقای امنیت و افزایش ۳۰ درصدی سرعت پاسخ‌دهی سرور.',
                    'size' => 'large',
                    'progress' => 100,
                    'is_done' => true,
                    'updated_label' => 'هفته گذشته',
                    'display_date' => '۱۴۰۵/۰۸/۲۵',
                    'subtasks' => json_encode([], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
            ]);
        }

        // تسک‌های انجام‌شده نمونه برای تست تب «انجام شده» و فیلترهای زمانی
        $demoDoneTitles = [
            'راه‌اندازی داشبورد گزارش فروش',
            'بهینه‌سازی کوئری‌های لیست مشتریان',
            'طراحی صفحه تنظیمات پروفایل کاربری',
        ];

        if (Task::whereIn('title', $demoDoneTitles)->count() === 0) {
            Task::insert([
                [
                    'title' => $demoDoneTitles[0],
                    'description' => 'ساخت نمودارهای فروش ماهانه و اتصال آن به داده‌های زنده CRM.',
                    'size' => 'medium',
                    'progress' => 100,
                    'is_done' => true,
                    'updated_label' => 'امروز',
                    'display_date' => '۱۴۰۵/۰۹/۱۴',
                    'subtasks' => json_encode([
                        ['id' => 2011, 'title' => 'طراحی کارت‌های KPI', 'isDone' => true],
                        ['id' => 2012, 'title' => 'اتصال به API فروش', 'isDone' => true],
                    ], JSON_UNESCAPED_UNICODE),
                    'completed_at' => now()->subMinutes(40),
                    'created_at' => now()->subDays(9),
                    'updated_at' => now()->subMinutes(40),
                ],
                [
                    'title' => $demoDoneTitles[1],
                    'description' => 'ایندکس‌گذاری و بازنویسی کوئری لیست مشتریان برای کاهش زمان بارگذاری.',
                    'size' => 'large',
                    'progress' => 100,
                    'is_done' => true,
                    'updated_label' => '۳ روز پیش',
                    'display_date' => '۱۴۰۵/۰۹/۱۱',
                    'subtasks' => json_encode([
                        ['id' => 2021, 'title' => 'تحلیل کوئری‌های کند', 'isDone' => true],
                        ['id' => 2022, 'title' => 'افزودن ایندکس‌های مرکب', 'isDone' => true],
                        ['id' => 2023, 'title' => 'تست سرعت با داده واقعی', 'isDone' => true],
                    ], JSON_UNESCAPED_UNICODE),
                    'completed_at' => now()->subDays(3),
                    'created_at' => now()->subDays(20),
                    'updated_at' => now()->subDays(3),
                ],
                [
                    'title' => $demoDoneTitles[2],
                    'description' => 'امکان ویرایش نام، شماره تماس و رمز عبور از پنل کاربری.',
                    'size' => 'small',
                    'progress' => 100,
                    'is_done' => true,
                    'updated_label' => 'هفته گذشته',
                    'display_date' => '۱۴۰۵/۰۹/۰۷',
                    'subtasks' => json_encode([
                        ['id' => 2031, 'title' => 'فرم ویرایش اطلاعات', 'isDone' => true],
                    ], JSON_UNESCAPED_UNICODE),
                    'completed_at' => now()->subDays(7),
                    'created_at' => now()->subDays(30),
                    'updated_at' => now()->subDays(7),
                ],
            ]);
        }

        if (Idea::count() === 0) {
            Idea::insert([
                [
                    'title' => 'ارسال خودکار پیامک تشکر بعد از خرید اول',
                    'description' => 'بعد از بسته شدن اولین معامله، پیامک اختصاصی با نام مشتری ارسال شود.',
                    'is_done' => false,
                    'display_date' => '۱۴۰۵/۰۹/۰۲',
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'title' => 'نمودار مقایسه عملکرد ماهانه کارشناسان',
                    'description' => 'اضافه شدن بخش رتبه‌بندی انگیزشی برای تیم فروش.',
                    'is_done' => true,
                    'display_date' => '۱۴۰۵/۰۸/۲۴',
                    'created_at' => now(), 'updated_at' => now(),
                ],
            ]);
        }

        if (Report::count() === 0) {
            Report::insert([
                [
                    'week_title' => 'گزارش هفته اول آذر',
                    'report_date' => '۱۴۰۵/۰۹/۰۳',
                    'summary' => 'این هفته تمرکز اصلی روی تکمیل زیرساخت فاکتور آنلاین و اتصال اعلان‌های لحظه‌ای بود. بخش عمده تست‌های امنیتی انجام شد و آماده فاز نهایی هستیم.',
                    'highlights' => json_encode([
                        'پیشرفت ماژول فاکتور آنلاین به ۷۸ درصد رسید.',
                        'سرعت بارگذاری داشبورد اصلی ۴۵ درصد بهبود پیدا کرد.',
                        'تمامی باگ‌های گزارش‌شده از طرف تیم فروش برطرف شد.',
                    ], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'week_title' => 'گزارش هفته چهارم آبان',
                    'report_date' => '۱۴۰۵/۰۸/۲۶',
                    'summary' => 'مهاجرت سرور با موفقیت و بدون قطعی انجام شد. همچنین ساختار دیتابیس برای نگهداری تاریخچه مشتریان بازطراحی شد.',
                    'highlights' => json_encode([
                        'ارتقای کامل سرور به PHP 8.3 و لاراول ۱۱.',
                        'پیاده‌سازی سیستم بکاپ‌گیری خودکار روزانه.',
                    ], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ],
            ]);
        }

        // متن کامل مقاله‌ی گزارش‌ها (برای حالت تمام‌صفحه در نمای کارفرما)
        $reportContents = [
            'گزارش هفته اول آذر' => '<h2>نگاه کلی به هفته</h2>'
                .'<p>این هفته تمرکز اصلی تیم روی <strong>تکمیل زیرساخت فاکتور آنلاین</strong> و اتصال اعلان‌های لحظه‌ای بود. بخش عمده تست‌های امنیتی انجام شد و آماده فاز نهایی هستیم.</p>'
                .'<h3>پیشرفت‌های کلیدی</h3>'
                .'<ul><li>پیشرفت ماژول فاکتور آنلاین به ۷۸ درصد رسید.</li><li>سرعت بارگذاری داشبورد اصلی ۴۵ درصد بهبود پیدا کرد.</li><li>تمامی باگ‌های گزارش‌شده از طرف تیم فروش برطرف شد.</li></ul>'
                .'<h3>قدم‌های بعدی</h3>'
                .'<ol><li>اتصال نهایی درگاه پرداخت و تست تراکنش واقعی.</li><li>اجرای تست پذیرش با تیم فروش.</li><li>انتشار نسخه آزمایشی برای چند مشتری منتخب.</li></ol>'
                .'<blockquote>مستندات فنی فاکتور آنلاین نیز به‌روزرسانی شده و در اختیار تیم پشتیبانی قرار گرفته است.</blockquote>',
            'گزارش هفته چهارم آبان' => '<h2>خلاصه هفته</h2>'
                .'<p>مهاجرت سرور با موفقیت و بدون قطعی انجام شد. همچنین ساختار دیتابیس برای نگهداری <strong>تاریخچه مشتریان</strong> بازطراحی شد.</p>'
                .'<h3>دستاوردها</h3>'
                .'<ul><li>ارتقای کامل سرور به PHP 8.3 و لاراول ۱۲.</li><li>پیاده‌سازی سیستم بکاپ‌گیری خودکار روزانه.</li><li>کاهش زمان پاسخ‌دهی سرور و پایداری بیشتر.</li></ul>'
                .'<p>در هفته پیش رو، پایش عملکرد سرور و بهینه‌سازی گزارش‌های سنگین در دستور کار قرار دارد.</p>',
        ];

        Report::where(function ($query) {
            $query->whereNull('content')->orWhere('content', '');
        })->get()->each(function (Report $report) use ($reportContents) {
            $report->content = $reportContents[$report->week_title] ?? '<p>'.e($report->summary).'</p>';
            $report->save();
        });

        if (CustomerIssue::count() === 0) {
            CustomerIssue::insert([
                [
                    'customer_name' => 'آقای کریمی (شرکت آریا)',
                    'phone' => '۰۹۱۲۴۴۵۸۹۱۰',
                    'issue' => 'عدم دریافت کد تایید پیامکی هنگام ورود با شماره همراه اول در نسخه موبایل.',
                    'severity' => 'high',
                    'is_resolved' => false,
                    'display_date' => 'امروز، ۱۱:۳۰',
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'customer_name' => 'خانم محمدی',
                    'phone' => '۰۹۳۵۷۱۲۳۰۴۵',
                    'issue' => 'کندی بارگذاری صفحه دانلود فاکتورهای سال گذشته در پنل کاربری.',
                    'severity' => 'normal',
                    'is_resolved' => false,
                    'display_date' => 'دیروز، ۱۶:۱۰',
                    'created_at' => now(), 'updated_at' => now(),
                ],
                [
                    'customer_name' => 'آقای شریفی',
                    'phone' => '۰۹۱۹۸۸۲۱۰۴۴',
                    'issue' => 'خطای بازگشت از درگاه پرداخت پس از تکمیل تراکنش (مبلغ در کیف پول ثبت شد).',
                    'severity' => 'high',
                    'is_resolved' => true,
                    'display_date' => '۱۴۰۵/۰۹/۰۱',
                    'created_at' => now(), 'updated_at' => now(),
                ],
            ]);
        }

        // برای هر تسکی که هنوز تاریخچه ندارد، حداقل رکورد «ایجاد» را ثبت کن
        Task::doesntHave('updates')->get()->each(function (Task $task) {
            $createdAt = $task->created_at ?? now();

            TaskUpdate::insert([
                'task_id' => $task->id,
                'type' => 'created',
                'label' => 'تسک ایجاد شد',
                'meta' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        });

        // تسک‌های انجام‌شده‌ای که رکورد تغییر وضعیت ندارند
        Task::where('is_done', true)
            ->whereDoesntHave('updates', fn ($query) => $query->where('type', 'status'))
            ->get()
            ->each(function (Task $task) {
                $at = $task->completed_at ?? $task->updated_at ?? now();

                TaskUpdate::insert([
                    'task_id' => $task->id,
                    'type' => 'status',
                    'label' => 'وضعیت به «انجام شده» تغییر کرد',
                    'meta' => json_encode(['is_done' => true], JSON_UNESCAPED_UNICODE),
                    'created_at' => $at,
                    'updated_at' => $at,
                ]);
            });

        $this->call(BrandPolicySeeder::class);
        $this->call(AccessControlSeeder::class);
    }
}
