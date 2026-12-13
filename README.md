<p align="center">
  <img src="public/brand/logo.svg" alt="REPXO" height="90">
</p>

<p align="center"><b>Smart gym management system — QR check-in, memberships, billing, workouts & nutrition.</b><br>
نظام إدارة جيم ذكي — حضور QR، اشتراكات، مدفوعات، تمارين وتغذية.</p>

<p align="center">
  <img alt="Laravel 12" src="https://img.shields.io/badge/Laravel-12-B8F500?labelColor=0D0F0D">
  <img alt="PHP 8.2+" src="https://img.shields.io/badge/PHP-8.2%2B-B8F500?labelColor=0D0F0D">
  <img alt="EN / AR" src="https://img.shields.io/badge/EN%20%2F%20AR-bilingual-B8F500?labelColor=0D0F0D">
  <img alt="License MIT" src="https://img.shields.io/badge/license-MIT-B8F500?labelColor=0D0F0D">
</p>

---

## What is REPXO?

REPXO is a free, open-source, self-hosted gym management system built with **Laravel 12**. Reception scans a member's QR code at the door, the system tracks subscriptions and payments, coaches build video workout plans, nutritionists generate diet plans from body measurements, and members follow everything from their phone.

**English is the default language**; Arabic (RTL) is one click away on every page.

## Features

| Module | What it does |
|---|---|
| Dashboard | Active members, expiring subscriptions, attendance and revenue charts |
| QR check-in / out | Unique unguessable QR per member; 1st scan = in, 2nd = out + visit duration |
| Members & plans | Profiles, plans, subscriptions, printable QR cards |
| Classes & coaches | Group classes with bookings, private sessions, coach fees |
| Billing | Cash / card / wallet payments and history |
| Workouts | Exercise library with video, day-by-day plans, member workout player |
| Nutrition | BMI, body fat, BMR/TDEE, ideal weight, body avatar, auto workout & diet plans |
| Pro shop | Products, orders, sales reports per product / member |
| Member portal | `/my` — QR card, workouts, classes, diet and body analysis |

## Quick start

```bash
composer install
composer gym        # .env, key, SQLite, migrations and demo data
php artisan serve   # http://127.0.0.1:8000
```

Requirements: PHP 8.2+ and Composer (works on PHP 8.2; no PHP 8.3-only dev tools required).

| Role | Username | Password | Area |
|---|---|---|---|
| Admin | `admin` | `admin123` | `/admin` |
| Reception | `reception` | `reception123` | `/admin` |
| Member | `01000000001` | `123456` | `/my` |

> Change these passwords before going live.

## Public pages

| Page | EN | AR |
|---|---|---|
| Home (landing) | `/` | `/?lang=ar` |
| About | `/about` | `/about?lang=ar` |
| Contact | `/contact` | `/contact?lang=ar` |

The home page explains the system and how to use it; the FAQ is an accordion where only one answer is open at a time (the first by default). A floating WhatsApp button (+20 122 544 7438) is on every public page, and the contact form hands the message over to WhatsApp or email without storing anything.
It ships with full SEO and GEO: meta description, canonical + hreflang, Open Graph / Twitter cards, JSON-LD
(Organization, WebSite, SoftwareApplication, FAQPage), geo meta tags (Cairo, Egypt), `robots.txt`, `/sitemap.xml`,
a web manifest and `public/llms.txt` for AI search engines. Copy lives in `lang/en/landing.php` and `lang/ar/landing.php`.
Set `APP_URL` in `.env` to your real domain so canonical, sitemap and social links are correct.

## Brand

Brand assets are in `public/brand/` (SVG logo, symbol, wordmark, icons, OG image); the full sheet is `docs/brand-sheet.jpg`.

| Token | Value |
|---|---|
| Lime | `#B8F500` |
| Ink | `#0D0F0D` |
| Graphite | `#1F2421` |
| White | `#FFFFFF` |
| Display font | Exo 2 (italic, heavy) |
| Body font | Inter (Tajawal for Arabic) |

<p align="center"><img src="docs/brand-sheet.jpg" alt="REPXO brand sheet" width="480"></p>

## Credits

Design by [abdullah tallat](https://abdullahtallat.com/).

## License

MIT

---

# التوثيق التفصيلي (عربي)

### التشغيل (3 أوامر)
```bash
composer install
composer gym
php artisan serve
```
افتح: http://127.0.0.1:8000

`composer gym` بيعمل لوحده: نسخ .env ← مفتاح التطبيق ← قاعدة SQLite ← الجداول ← بيانات تجريبية.
(المتطلبات: PHP 8.2+ و Composer)

## لو كنت شغّلت نسخة قديمة
شغّل: `php artisan migrate` (بيضيف جداول التغذية وتقييم الجسم وأعمدة الحركة) ثم `php artisan db:seed --class=NutritionSeeder`. أو `composer gym` لإعادة البناء من الصفر (يمسح البيانات!).

## الدخول
- مدير: `admin` / `admin123`
- استقبال: `reception` / `reception123`
- مشترك: `01000000001` / `123456`  (بوابة المشترك /my)

## للتحويل إلى MySQL
عدّل في `.env`: DB_CONNECTION=mysql و DB_DATABASE و DB_USERNAME و DB_PASSWORD ثم `php artisan migrate:fresh --seed`

الشرح التفصيلي للمديولات: ملف `GUIDE.md`

## التغذية وتحليل الجسم (جديد)
- **أخصائيو التغذية (الدكاترة):** من القائمة الجانبية. تربط كل مشترك بأخصائي.
- **تقييم الجسم:** أدخل الطول والوزن والمحيطات (رقبة، كتف، صدر، خصر، أرداف، ذراع، فخذ، سمانة…) وهدف المشترك ومستواه وأيام التمرين.
  السيستم يحسب تلقائيًا: BMI، نسبة الدهون (من القياسات إن لم تُدخل)، الكتلة الخالية من الدهون، BMR وTDEE، الوزن المثالي، نسب الخصر، شكل V، نوع الجسم.
- **رسم الجسم:** يُرسم جسم المشترك من قياساته (SVG) ومعه خط أخضر متقطع للجسم المثالي لنفس الطول، وتتلون الأجزاء الضعيفة أو الزائدة.
- **توصيات التمارين:** العضلات ذات الأولوية (الأضعف أولًا)، تقسيم الأسبوع بحسب عدد الأيام، التمارين المناسبة من المكتبة، المجموعات والتكرار والراحة والإيقاع ونصائح التنفيذ. زر «إنشاء جدول تمرين» ينشئه للمشترك فورًا ويظهر في بوابته بالفيديو/المجسّم.
- **برامج التغذية:** زر «إنشاء برنامج تغذية» يحسب السعرات والماكروز والماء ويوزّعها على 5 وجبات، ويقدر الأخصائي يعدّل الوجبات ويضيف ويطبع. المشترك يشوفها في تبويب «التغذية».
- **بوابة المشترك:** تبويبان جديدان «التغذية» و«جسمي» (رسم جسمه ونتائج تحليله).
- التحليل تقديري للإرشاد وليس تشخيصًا طبيًا.

## فيديو التمارين (بدل الـ3D)
- من **مكتبة التمارين ← تعديل**: ارفع فيديو من جهازك (mp4/webm حتى 100 ميجا) أو الصق رابط يوتيوب / mp4.
- الفيديوهات المرفوعة تُحفظ في `public/uploads/videos`. لو الرفع فشل زوّد `upload_max_filesize` و`post_max_size` في php.ini.
- المشترك يشوف الفيديو + الخطوات والنصائح داخل مشغّل التمرين.

## الحضور والانصراف + QR
- كل مشترك له كود QR **عشوائي فريد** (`GP-` + 16 حرف، 80 بت، عمود unique) لا يتكرر ولا يمكن تخمينه.
- بطاقة المشترك: من صفحته زر «بطاقة QR» (طباعة)، أو «بطاقات QR» من القائمة لطباعة الكل. المشترك يشوف كوده في بوابته (تبويب «كودي»). زر «كود جديد» لو فقد البطاقة.
- **الحضور والانصراف** (`/admin/attendance`): شغّل الكاميرا وامسح الكود: المسح الأول = حضور، الثاني = انصراف ومدة الزيارة. يشتغل كمان بماسح باركود USB أو بكتابة الكود/الهاتف. بعد المسح يظهر زر «بيع منتجات» للمشترك.
- الكاميرا تتطلب `localhost` أو `https`.
- صفحة تجربة مستقلة بدون سيرفر: `public/qr-demo.html`.

## المنتجات المباعة
- **المبيعات** تعرض لكل طلب: المشترك وماذا أخذ. صفحة المشترك فيها «المنتجات التي اشتراها».
- **تقرير المنتجات** (`/admin/sales-report`): لكل منتج مين اشتراه وكمية، ولكل مشترك ماذا أخذ، بفلتر تاريخ.

## اللغة
- زر «English / عربي» أعلى كل صفحة. الترجمة من ملف واحد `lang/en-phrases.json` (عبارة عربية ← إنجليزية) بدون تعديل الصفحات. أسماء المشتركين والبيانات المُدخلة تبقى كما كُتبت.
