# البوابة الرسمية للمكتب الإعلامي للشرطة الفلسطينية (Laravel 11 + Vue 3)

تم تحويل المشروع من ملف HTML أحادي إلى تطبيق متكامل يعتمد على **Laravel 11** كواجهة برمجية (RESTful API v1) وطبقة خدمات وقواعد بيانات، مع **Vue 3 (Composition API + `<script setup>`)** و **Pinia** و **Vite** و **Tailwind CSS**.

## الهندسة المعمارية للملفات

```text
palestine_police_laravel_vue/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   │   ├── PortalController.php         # نقطة التحميل الشاملة + البحث الموحد
│   │   │   ├── NewsController.php           # الأخبار والبيانات الصحفية
│   │   │   ├── FocusTopicController.php     # ملفات "تحت المجهر"
│   │   │   ├── MediaAssetController.php     # معرض الوسائط (صور/فيديو/حقائب صحفية)
│   │   │   └── PressInquiryController.php   # استلام وحفظ طلبات الصحفيين
│   │   ├── Requests/
│   │   │   └── StorePressInquiryRequest.php # التحقق من صحة بيانات نموذج الصحفيين
│   │   └── Resources/                       # API Resources لتنسيق مخرجات JSON
│   ├── Models/                              # Eloquent Models مع العلاقات والـ Scopes
│   └── Services/                            # طبقة منطق الأعمال (Service Layer)
├── database/
│   ├── migrations/                          # 5 جداول منظمة وعلائقية
│   └── seeders/                             # PortalContentSeeder بكامل المحتوى الرسمي
├── public/images/portal/                    # الصور المستخرجة كملفات أصول مستقلة
├── resources/
│   ├── css/app.css                          # Tailwind CSS + حركات المعاينة
│   ├── views/app.blade.php                  # نقطة ربط تطبيق Vue مع Vite
│   └── js/
│       ├── app.js                           # تهيئة Vue 3 و Pinia
│       ├── bootstrap.js                     # إعداد Axios مع CSRF
│       ├── App.vue                          # الهيكل الجذري للتطبيق
│       ├── i18n/translations.js             # قاموس الترجمة (عربي / إنجليزي)
│       ├── services/portalApi.js            # عميل الاتصال بالـ API
│       ├── stores/portalStore.js            # مخزن الحالة المركزي (Pinia)
│       ├── composables/                     # useScrollReveal & useClipboard
│       └── components/
│           ├── layout/                      # TopUtilityBar, AppHeader, AppFooter, Toast...
│           ├── sections/                    # HeroBanner, TopNewsCarousel, InFocusSection...
│           └── modals/                      # ArticleReader, FocusDossier, Lightbox, Search
└── routes/
    ├── web.php                              # توجيه SPA إلى Blade
    └── api.php                              # مسارات REST API تحت /api/v1
```

## خطوات التشغيل المحلي

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run dev
# في نافذة طرفية ثانية:
php artisan serve
```

## نقاط النهاية البرمجية (API Endpoints)

- `GET /api/v1/portal` — جلب كامل بيانات البوابة (الشرائح، الأخبار، الملفات، الوسائط، الهوية المؤسسية).
- `GET /api/v1/search?q=&scope=` — البحث الموحد عبر الأخبار والملفات ومعرض الوسائط.
- `GET /api/v1/news?category=` — جلب الأخبار مع التصفية حسب التصنيف.
- `GET /api/v1/news/{article}` — تفاصيل خبر محدد.
- `GET /api/v1/focus-topics` — جلب ملفات تحت المجهر.
- `GET /api/v1/media-assets?type=` — جلب معرض الوسائط مع التصفية.
- `POST /api/v1/press-inquiries` — إرسال وحفظ طلب صحفي مع توليد رقم مرجعي (`PMO-2026-XXXXXX`).
