<div dir="rtl">

<p align="center">
  <img src="public/images/logo.svg" width="96" height="96" alt="لوگوی نوش‌جان" />
</p>

<h1 align="center">نوش‌جان (Nooshjan)</h1>

<p align="center">بازارگاه آنلاین غذای خانگی؛ آشپزها غذای امروزشان را می‌گذارند، همسایه‌ها سفارش می‌دهند و حضوری یا با پیک تحویل می‌گیرند.</p>

<p align="center">
  <a href="README.en.md">English</a> ·
  <a href="#install">نصب</a> ·
  <a href="#demo-accounts">حساب‌های نمایشی</a> ·
  <a href="#screenshots">تصاویر</a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel%2013-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13" />
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-38BDF8?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4" />
  <img src="https://img.shields.io/badge/Alpine.js-3-8BC0D0?logo=alpinedotjs&logoColor=black" alt="Alpine.js 3" />
  <img src="https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white" alt="Vite 8" />
  <img src="https://img.shields.io/badge/language-Persian%20(RTL)-8B5CF6" alt="Persian RTL" />
</p>

> **مثال:** خانم مریم (آشپز) وارد حسابش می‌شود و برای امروز «۳ پرس قورمه‌سبزی با گوشت» را با قیمت دلخواه، عکس و توضیح ثبت می‌کند؛ آماده از ساعت ۱۳:۰۰ تا ۱۶:۰۰. همسایه‌ها غذا را در «غذاهای امروز» می‌بینند و سفارش می‌دهند و تحویل حضوری یا ارسال با پیک و پرداخت نقدی، کیف پول یا آنلاین را انتخاب می‌کنند. مدیر هم کل فرایند را می‌بیند و روش‌های پرداخت و ارسال را محدود می‌کند.

## فهرست

- [قابلیت‌ها](#features)
- [تصاویر](#screenshots)
- [فناوری‌ها](#stack)
- [پیش‌نیازها](#requirements)
- [نصب و راه‌اندازی](#install)
- [حساب‌های نمایشی](#demo-accounts)
- [پیکربندی](#configuration)
- [چرخهٔ سفارش](#order-lifecycle)
- [تست‌ها](#tests)
- [ساختار پروژه](#structure)
- [راهنمای توسعه](#development)
- [نکات امنیتی](#security)

<a id="features"></a>

## قابلیت‌ها

### بازدیدکنندگان و مشتریان

- مرور غذاهای امروز و روزهای آینده با تعداد پرس باقی‌مانده و بازهٔ آماده‌شدن
- جست‌وجو و فیلتر بر اساس دسته‌بندی، شهر، آشپزخانه، زمان آماده‌شدن (ناهار یا شام)، روش تحویل، برچسب غذایی (گیاهی، بدون گلوتن و…)، بازهٔ قیمت و مرتب‌سازی
- صفحهٔ کامل غذا: عکس‌ها، مواد اولیه، هشدار آلرژن‌ها، درجهٔ تندی، کالری، کارت آشپزخانه و نظرات مشتریان
- سبد خرید مهمان که پس از ورود به حساب به آن منتقل می‌شود
- تسویهٔ حساب با انتخاب روش تحویل (حضوری یا پیک) و روش پرداخت (نقدی، کیف پول یا آنلاین) برای هر آشپزخانه، به‌همراه دفترچهٔ آدرس با مختصات، یادداشت سفارش و کد تخفیف
- پرداخت آنلاین با درگاه شبیه‌سازی‌شده و نقطهٔ اتصال آماده برای زرین‌پال
- پیگیری سفارش با خط زمانی وضعیت‌ها و به‌روزرسانی خودکار صفحه، لغو پیش از شروع آماده‌سازی، تأیید تحویل و سفارش مجدد با یک کلیک
- نظرات با امتیاز ستاره‌ای جداگانه برای غذا، بسته‌بندی و ارسال، همراه با پاسخ آشپز
- کیف پول (شارژ، بازپرداخت خودکار سفارش‌های لغوشده و تنظیم توسط مدیر) و امتیاز وفاداری قابل تبدیل به اعتبار
- دنبال‌کردن آشپزخانه‌ها و لیست علاقه‌مندی‌ها، اعلان درون‌برنامه‌ای و پیامک، تیکت پشتیبانی و گزارش محتوای نامناسب
- دستور پخت‌ها، مقاله‌ها و اطلاعیه‌ها

### آشپزها

- درخواست آشپز شدن با اطلاعات آشپزخانه، کد ملی و شماره شبا؛ آشپزخانه پس از تأیید مدیر فعال می‌شود
- کاتالوگ غذا با عکس، مواد اولیه، آلرژن‌ها و برچسب‌های غذایی (با بررسی مدیر پیش از انتشار)
- برنامه‌ریزی منو: تعداد پرس برای هر روز، بازهٔ آماده‌شدن، قیمت ویژهٔ آن روز، عکس و یادداشت روز، و منوی هفتگی تکرارشونده
- صندوق سفارش‌ها با به‌روزرسانی خودکار: تأیید، رد، شروع آماده‌سازی، آمادهٔ تحویل، تحویل به پیک و لغو با ذکر دلیل
- انتخاب روش‌های تحویل و روش‌های پرداخت مجاز برای هر آشپزخانه، در محدودهٔ آنچه مدیر فعال کرده است
- هزینهٔ ارسال، آستانهٔ ارسال رایگان، شعاع ارسال، حداقل سفارش، زمان آماده‌سازی و تأیید خودکار سفارش
- داشبورد درآمد، نظرات و پاسخ به آن‌ها، و درخواست تسویه با احتساب کمیسیون هر سفارش
- بستن و بازکردن موقت آشپزخانه

### پیک‌ها

- درخواست پیک شدن و تأیید مدیر؛ روشن و خاموش‌کردن حالت آماده‌به‌کاری همراه با به‌روزرسانی موقعیت
- مأموریت‌های در دسترس در همان شهر: پذیرش، تحویل گرفتن («در راهم»)، تحویل دادن و یادآوری وصول وجه نقدی
- لینک مسیر در Google Maps، تاریخچهٔ ارسال‌ها و درآمد هر ارسال

### مدیران

- داشبورد با شاخص‌های کلیدی، نمودار فروش ۱۴ روز، سفارش‌ها بر اساس وضعیت، پرفروش‌ترین غذاها و آشپزخانه‌ها و موارد در انتظار بررسی
- مدیریت کاربران (تعلیق، تنظیم کیف پول، نقش‌ها)، آشپزخانه‌ها (تأیید، رد، تعلیق و کمیسیون اختصاصی) و پیک‌ها
- بررسی غذاها پیش از انتشار و مدیریت دسته‌بندی‌ها و شهرها
- سفارش‌ها: فهرست و فیلتر، تغییر وضعیت دستی، اختصاص پیک و ثبت وصول وجه نقدی
- تنظیمات پلتفرم: درصد کمیسیون، **روش‌های پرداخت فعال**، **روش‌های تحویل فعال**، هزینه‌های ارسال، لغو خودکار، تکمیل خودکار، افق منو، قواعد امتیاز وفاداری، بررسی نظرات، راه‌های ارتباطی و متن صفحات ثابت
- کدهای تخفیف، انتشار محتوا (دستور پخت، مقاله و اطلاعیه با ویرایشگر غنی)، بنرها، نظرات، گزارش‌ها، درخواست‌های تسویه، تیکت‌ها و لاگ حسابرسی عملیات مدیران

### زیرساخت

- تقویم جلالی بدون وابستگی به کتابخانهٔ خارجی، اعداد فارسی، فونت وزیرمتن و چیدمان راست‌به‌چپ
- رابط کاربری واکنش‌گرا برای موبایل با نوار پایین شبیه اپلیکیشن
- ماشین وضعیت سفارش با گذارهای کنترل‌شده، بازپرداخت خودکار هنگام لغو و جلوگیری از فروش بیش از تعداد پرس
- کارهای زمان‌بندی‌شده: لغو خودکار سفارش‌های بی‌پاسخ، تکمیل خودکار سفارش‌های تحویل‌شده، انتشار منوهای تکرارشونده و بستن منوهای منقضی
- ورود و ثبت‌نام با رمز یک‌بارمصرف پیامکی، ورود با رمز عبور و بازیابی رمز
- ۱۹ تست خودکار برای مسیرهای حیاتی سیستم

<a id="screenshots"></a>

## تصاویر

<p align="center">
  <img src="docs/screenshots/home.jpg" alt="صفحهٔ اصلی" />
</p>

| غذاهای امروز | صفحهٔ غذا |
|---|---|
| <img src="docs/screenshots/explore.jpg" alt="صفحهٔ غذاهای امروز" /> | <img src="docs/screenshots/dish.jpg" alt="صفحهٔ غذا" /> |

| داشبورد آشپز | داشبورد مدیر |
|---|---|
| <img src="docs/screenshots/cook-dashboard.jpg" alt="داشبورد آشپز" /> | <img src="docs/screenshots/admin-dashboard.jpg" alt="داشبورد مدیر" /> |

| تنظیمات پلتفرم | نمای موبایل |
|---|---|
| <img src="docs/screenshots/admin-settings.jpg" alt="تنظیمات پلتفرم" /> | <img src="docs/screenshots/mobile-home.jpg" width="320" alt="نمای موبایل صفحهٔ اصلی" /> |

<details>
<summary>نماهای کامل‌صفحه را ببینید</summary>

| صفحهٔ اصلی | غذاهای امروز |
|---|---|
| <img src="docs/screenshots/full/home.jpg" alt="صفحهٔ اصلی (کامل)" /> | <img src="docs/screenshots/full/explore.jpg" alt="غذاهای امروز (کامل)" /> |

| صفحهٔ غذا | داشبورد آشپز |
|---|---|
| <img src="docs/screenshots/full/dish.jpg" alt="صفحهٔ غذا (کامل)" /> | <img src="docs/screenshots/full/cook-dashboard.jpg" alt="داشبورد آشپز (کامل)" /> |

| داشبورد مدیر | تنظیمات پلتفرم |
|---|---|
| <img src="docs/screenshots/full/admin-dashboard.jpg" alt="داشبورد مدیر (کامل)" /> | <img src="docs/screenshots/full/admin-settings.jpg" alt="تنظیمات پلتفرم (کامل)" /> |

</details>

<a id="stack"></a>

## فناوری‌ها

| بخش | فناوری |
|---|---|
| فریم‌ورک سمت سرور | Laravel 13 |
| زبان سمت سرور | PHP 8.3 به بالا |
| پایگاه داده | SQLite یا MySQL 8 به بالا |
| فریم‌ورک CSS | Tailwind CSS 4 |
| تعاملات سمت کاربر | Alpine.js 3 |
| ابزار ساخت فایل‌های رابط کاربری | Vite 8 |
| ویرایشگر غنی متن | TipTap 3 |
| نمودارها | Chart.js 4 |
| پردازش تصویر | Intervention Image 3 |
| فونت | وزیرمتن (Vazirmatn) |
| تست | PHPUnit 12 |

<a id="requirements"></a>

## پیش‌نیازها

- PHP نسخهٔ 8.3 به بالا، با افزونه‌های `gd`، `mbstring`، `openssl`، `zip` و `curl` و یکی از دو افزونهٔ `pdo_sqlite` یا `pdo_mysql`
- Composer نسخهٔ ۲
- Node.js نسخهٔ ۲۰ به بالا و npm

<a id="install"></a>

## نصب و راه‌اندازی

**۱.** پروژه را دریافت و وابستگی‌ها را نصب کنید:

<div dir="ltr">

```bash
git clone https://github.com/<your-username>/nooshjan.git
cd nooshjan
composer install
npm install
```

</div>

**۲.** فایل تنظیمات و کلید برنامه را بسازید:

<div dir="ltr">

```bash
cp .env.example .env
php artisan key:generate
```

</div>

**۳.** پایگاه داده را بسازید و جداول و داده‌های نمایشی را بارگذاری کنید. برای SQLite کافی است یک فایل خالی با دستور `touch` بسازید؛ اگر از MySQL استفاده می‌کنید، ابتدا اطلاعات آن را در `.env` وارد کنید و دستور `touch` را حذف کنید:

<div dir="ltr">

```bash
touch database/database.sqlite
php artisan migrate --seed
```

</div>

**۴.** فایل‌های رابط کاربری را کامپایل کنید و لینک فضای ذخیره‌سازی را بسازید:

<div dir="ltr">

```bash
npm run build
php artisan storage:link
```

</div>

**۵.** سرور محلی را اجرا کنید و به <http://localhost:8000> بروید:

<div dir="ltr">

```bash
php artisan serve
```

</div>

با اجرای `php artisan migrate --seed` یک نمونهٔ کامل ساخته می‌شود: ۶ آشپز تأییدشده، ۳۲ غذا با عکس، منوی امروز و فردا، سفارش‌هایی در همهٔ وضعیت‌ها، نظرات، کدهای تخفیف، دستور پخت و بنر.

> **نکته:** منوی نمایشی به زمان نصب حساس است. اگر هنگام نصب بازهٔ آماده‌شدن یک غذا گذشته باشد (مثلاً غذاهای ناهار در عصر)، آن غذا برای روز بعد ثبت می‌شود تا فروشگاه همیشه غذای قابل سفارش داشته باشد.

### زمان‌بندی و صف

برای اجرای خودکار لغو سفارش‌ها، تکمیل سفارش‌های تحویل‌شده و انتشار منوهای تکرارشونده، این خط را در Cron سرور قرار دهید:

<div dir="ltr">

```cron
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

</div>

در محیط تولید، `QUEUE_CONNECTION` را روی `database` یا `redis` بگذارید و یک worker صف را با دستور زیر اجرا کنید:

<div dir="ltr">

```bash
php artisan queue:work
```

</div>

<a id="demo-accounts"></a>

## حساب‌های نمایشی

رمز عبور همهٔ حساب‌ها `password` است.

| نقش | نام | شمارهٔ موبایل |
|---|---|---|
| مدیر | مدیر نوش‌جان | `09120000001` |
| آشپز | مریم (آشپزخانهٔ مریم، ۳ پرس قورمه‌سبزی از ساعت ۱۳ تا ۱۶) | `09120000002` |
| آشپز | نرگس | `09120000003` |
| آشپز | زهرا | `09120000004` |
| پیک | رضا (در حال کار) | `09120000008` |
| مشتری | سارا (کیف پول ۴۵۰٬۰۰۰ تومانی و سفارش‌های در جریان) | `09120000010` |
| مشتری | علی | `09120000011` |
| درخواست آشپز در انتظار تأیید | کاوه | `09120000012` |

در حالت توسعه (`OTP_DEV_SHOW=true`) رمزهای یک‌بارمصرف روی صفحه نمایش داده می‌شوند. در محیط تولید این رمزها با پیامک ارسال می‌شوند.

<a id="configuration"></a>

## پیکربندی

| کلید | مقدار پیش‌فرض | توضیح |
|---|---|---|
| `APP_LOCALE` | `fa` | زبان برنامه |
| `APP_TIMEZONE` | `Asia/Tehran` | منطقهٔ زمانی برنامه |
| `PAYMENT_DRIVER` | `sandbox` | `sandbox` (شبیه‌ساز داخلی) یا `zarinpal` |
| `ZARINPAL_MERCHANT` | خالی | کلید درگاه زرین‌پال؛ فقط با `PAYMENT_DRIVER=zarinpal` لازم است |
| `SMS_DRIVER` | `log` | `log` (نوشتن در `storage/logs/sms.log`) یا `kavenegar` |
| `KAVENEGAR_API_KEY` | خالی | کلید سرویس کاوه‌نگار |
| `SMS_SENDER` | خالی | شمارهٔ فرستندهٔ پیامک |
| `OTP_DEV_SHOW` | `true` | نمایش رمز یک‌بارمصرف روی صفحه؛ در محیط تولید روی `false` بگذارید |
| `QUEUE_CONNECTION` | `sync` | در محیط تولید از `database` یا `redis` استفاده کنید |

قواعد پلتفرم مانند کمیسیون، روش‌های پرداخت فعال و هزینهٔ ارسال در پایگاه داده ذخیره می‌شوند و از صفحهٔ `/admin/settings` قابل تغییر هستند. مقدار اولیهٔ آن‌ها در `config/nooshjan.php` تعریف شده است.

<a id="order-lifecycle"></a>

## چرخهٔ سفارش

هر سفارش از وضعیت `pending` شروع می‌شود و فقط گذارهای مجاز انجام می‌شوند. سفارش‌های لغوشده به‌طور خودکار بازپرداخت می‌شوند و پرس‌های آن‌ها به منو برمی‌گردد.

| وضعیت | عنوان | وضعیت‌های بعدی |
|---|---|---|
| `pending` | در انتظار تأیید آشپز | `accepted`، `rejected`، `cancelled` |
| `accepted` | تأیید شد | `preparing`، `ready`، `cancelled` |
| `preparing` | در حال آماده‌سازی | `ready`، `cancelled` |
| `ready` | آمادهٔ تحویل | `on_the_way`، `delivered`، `completed`، `cancelled` |
| `on_the_way` | در مسیر ارسال | `delivered`، `cancelled` |
| `delivered` | تحویل شد | `completed` |
| `completed` | تکمیل شد | پایان |
| `cancelled` | لغو شد | پایان |
| `rejected` | رد شد | پایان |

<a id="tests"></a>

## تست‌ها

<div dir="ltr">

```bash
php artisan test
```

</div>

تست‌ها شامل مسیرهای حیاتی هستند: صفحه‌های عمومی، ورود و ثبت‌نام، خرید از سبد خرید تا پرداخت، و پنل‌های مدیر و آشپز.

<a id="structure"></a>

## ساختار پروژه

<div dir="ltr">

```
nooshjan/
├── app/
│   ├── Enums/OrderStatus.php        order lifecycle and allowed transitions
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                password and OTP login, registration
│   │   │   ├── Customer/            storefront, cart, checkout, payments, orders, wallet
│   │   │   ├── Cook/                cook panel
│   │   │   ├── Courier/             courier panel
│   │   │   └── Admin/               admin panel
│   │   └── Middleware/              role, approval and activity guards
│   ├── Models/                      27 Eloquent models
│   ├── Policies/                    authorization for orders, dishes, menus, payments
│   ├── Services/
│   │   ├── Gateways/                PaymentGateway interface, sandbox and Zarinpal
│   │   ├── OrderService.php         checkout and courier assignment
│   │   ├── OrderStateMachine.php    guarded transitions and their side effects
│   │   └── …                        wallet, payout, points, coupons, delivery fee, SMS, images
│   └── Support/Jalali.php           Jalali (Solar Hijri) calendar
├── config/nooshjan.php              roles, payment methods, delivery modes, default settings
├── database/
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php   full Persian demo data
├── docs/screenshots/
├── resources/
│   ├── views/                       86 Blade views (RTL)
│   ├── css/  js/
│   └── svg/                         icon set
├── routes/
│   ├── web.php                      157 routes
│   └── console.php                  scheduled tasks
└── tests/
```

</div>

<a id="development"></a>

## راهنمای توسعه

- **افزودن درگاه پرداخت:** کلاسی بسازید که `App\Services\Gateways\PaymentGateway` را پیاده کند و انتخاب آن را در `App\Http\Controllers\Customer\PaymentController` اضافه کنید.
- **افزودن تنظیم پلتفرم:** کلید جدید را به `default_settings` در `config/nooshjan.php` اضافه کنید و فیلد مربوط به آن را در `resources/views/admin/settings.blade.php` و `Admin\SettingController` کامل کنید.
- **تغییر قواعد گذار سفارش:** آرایهٔ گذارها در `App\Enums\OrderStatus::canTransitionTo()` و عوارض جانبی هر گذار در `App\Services\OrderStateMachine` تعریف شده‌اند.
- **دادهٔ نمایشی:** عکس‌های نمونه در `storage/app/public/seed` قرار دارند. برای ساخت دوبارهٔ آن‌ها `scripts/generate-seed-images.sh` را اجرا و سپس `php scripts/convert-seed-images.php` را بزنید.
- **فرمت کد:** `vendor/bin/pint` را قبل از ارسال تغییرات اجرا کنید.

پیشنهادها و گزارش خطاها را از طریق Issues و Pull Request‌ها ارسال کنید.

<a id="security"></a>

## نکات امنیتی

- همهٔ مبالغ به‌صورت عدد صحیح و بر حسب تومان ذخیره می‌شوند.
- کاهش تعداد پرس داخل تراکنش و با قفل رکورد انجام می‌شود و سفارش‌های لغوشده پرس‌های خود را برمی‌گردانند.
- هر آشپز فقط به غذاها، منوها و سفارش‌های خودش دسترسی دارد، هر پیک فقط به مأموریت‌های خودش، و عملیات مدیران در لاگ حسابرسی ثبت می‌شود.
- تصاویر آپلودشده پس از بررسی نوع و حجم، بازسازی می‌شوند و کد یا دادهٔ اضافهٔ آن‌ها حذف می‌شود.
- فایل `.env` و پایگاه دادهٔ محلی در `.gitignore` قرار دارند و نباید در مخزن ثبت شوند.

</div>
