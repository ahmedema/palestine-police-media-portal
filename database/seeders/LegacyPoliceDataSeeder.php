<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Department;
use App\Models\HeroSlide;
use App\Models\NewsArticle;
use App\Models\PoliceMagazine;
use Illuminate\Database\Seeder;

class LegacyPoliceDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedLegacyNews();
        $this->seedLegacyHeroSlides();
        $this->seedDepartments();
        $this->seedAlbumsAndVideos();
        $this->seedMagazines();
    }

    private function seedLegacyHeroSlides(): void
    {
        $slides = [
            [
                'code' => 'h1',
                'slug' => 'riot-control-military-drill-gaza',
                'short_tag' => 'تغطية ميدانية',
                'short_tag_en' => 'Field Coverage',
                'short_title' => 'قوات التدخل وحفظ النظام تنفّذ مناورة عسكرية',
                'short_title_en' => 'Riot Control Forces Military Drill',
                'eyebrow' => 'المكتب الإعلامي — الشرطة الفلسطينية',
                'eyebrow_en' => 'Media Office — Palestinian Police',
                'title' => 'قوات التدخل وحفظ النظام بمحافظة غزة تنفّذ مناورةً عسكرية',
                'title_en' => 'Riot Control Forces Conduct Field Drill in Gaza',
                'summary' => 'مناورة عسكرية لقوات التدخل وحفظ النظام بمدينة عرفات للشرطة بحضور مدير عام الشرطة وقادة الإدارات والوحدات.',
                'summary_en' => 'Field tactical drill showcasing readiness and security discipline.',
                'image_path' => 'images/news/321517757_718551339912160_7198024017932327714_n.jpg',
                'sort_order' => 1,
            ],
            [
                'code' => 'h2',
                'slug' => 'police-and-youth-open-dialogue',
                'short_tag' => 'الشرطة المجتمعية',
                'short_tag_en' => 'Community Policing',
                'short_title' => 'انطلاق فعاليات اللقاء المفتوح «الشرطة والشباب»',
                'short_title_en' => 'Police and Youth Open Dialogue',
                'eyebrow' => 'الشراكة المجتمعية والحوار',
                'eyebrow_en' => 'Community Partnership',
                'title' => 'انطلاق فعاليات اللقاء المفتوح «الشرطة والشباب» بمشاركة واسعة',
                'title_en' => 'Open Dialogue Between Police and Youth Initiatives',
                'summary' => 'لقاء حواري مفتوح نظمته قيادة الشرطة بالتعاون مع الاتحاد العام للهيئات الشبابية والنشطاء والإعلاميين.',
                'summary_en' => 'Open dialogue fostering trust between youth, media, and police leadership.',
                'image_path' => 'images/news/356068894_739925324800274_6278066020968867087_n.jpg',
                'sort_order' => 2,
            ],
            [
                'code' => 'h3',
                'slug' => 'traffic-police-field-inspection',
                'short_tag' => 'المرور والنجدة',
                'short_tag_en' => 'Traffic Police',
                'short_title' => 'مدير عام شرطة المرور يتفقد عمل الضباط والأفراد',
                'short_title_en' => 'Traffic Police Field Inspection',
                'eyebrow' => 'السلامة المرورية والميدان',
                'eyebrow_en' => 'Traffic Safety & Field Work',
                'title' => 'مدير عام شرطة المرور والنجدة يتفقد عمل الضباط على الحواجز المرورية',
                'title_en' => 'Traffic Police Director Inspects Field Checkpoints',
                'summary' => 'جولة تفقدية لنقاط المرور في محافظتي غزة والوسطى والاستماع إلى ملاحظات السائقين والمواطنين.',
                'summary_en' => 'Field inspection ensuring smooth traffic flow and citizen feedback.',
                'image_path' => 'images/news/274184491_321191063371615_6710062782702568977_n.jpg',
                'sort_order' => 3,
            ],
            [
                'code' => 'h4',
                'slug' => 'officer-honored-for-returning-lost-wallet',
                'short_tag' => 'نماذج الأمانة',
                'short_tag_en' => 'Integrity & Honor',
                'short_title' => 'مدير عام الشرطة يُكرّم ضابطاً لأمانته المهنية',
                'short_title_en' => 'Police Chief Honors Officer Integrity',
                'eyebrow' => 'مديرية الشرطة — تكريم',
                'eyebrow_en' => 'Police Directorate — Honoring',
                'title' => 'مدير عام الشرطة يُكرّم ضابطاً لعثوره على مبلغ مالي وإعادته لصاحبه',
                'title_en' => 'Police Chief Honors Officer for Returning Lost Wallet',
                'summary' => 'تكريم النقيب عبد الحميد خضير من مرتبات المكتب الإعلامي للشرطة تقديراً لأمانته وردّه الأمانات لأهلها.',
                'summary_en' => 'Recognizing exemplary integrity and public service in the police force.',
                'image_path' => 'images/news/191257305_4531123793598545_8560947899734741165_n.jpg',
                'sort_order' => 4,
            ],
        ];

        foreach ($slides as $slide) {
            $article = NewsArticle::where('slug', $slide['slug'])->first();
            if (! $article) {
                continue;
            }

            unset($slide['slug']);
            $slide['article_id'] = $article->id;
            $slide['is_active'] = true;

            HeroSlide::updateOrCreate(['code' => $slide['code']], $slide);
        }
    }

    private function seedLegacyNews(): void
    {
        $articles = [
            [
                'slug' => 'riot-control-military-drill-gaza',
                'category' => 'تصريحات',
                'published_date' => '26 يونيو 2023',
                'location' => 'مدينة عرفات للشرطة — غزة',
                'province' => 'الشمال',
                'news_type' => 'مقال',
                'image_path' => 'images/news/321517757_718551339912160_7198024017932327714_n.jpg',
                'title' => 'قوات التدخل وحفظ النظام بمحافظة غزة تنفّذ مناورةً عسكرية',
                'excerpt' => 'قوات التدخل وحفظ النظام تنفّذ مناورةً عسكرية لقواتها بمدينة عرفات للشرطة بحضور مدير عام الشرطة وقادة الإدارات والوحدات.',
                'body' => [
                    'نفّذت قوات التدخل وحفظ النظام بمحافظة غزة مناورةً عسكرية لقواتها صباح اليوم بمدينة عرفات للشرطة، بحضور مدير عام الشرطة اللواء محمود صلاح وقائد قوات التدخل وحفظ النظام العقيد إسماعيل أبو راشد، وعدد من مدراء الإدارات والوحدات.',
                    'وشهدت المناورة عروضاً ميدانية وتكتيكية تحاكي فرض الأمن والنظام العام والجاهزية العالية للاستجابة السريعة في مختلف الظروف.',
                    'المكتب الإعلامي – الشرطة الفلسطينية.',
                ],
                'is_featured' => true,
                'views_count' => 1420,
                'sort_order' => 1,
                'photos' => ['images/media/321517757_718551339912160_7198024017932327714_n.jpg'],
                'links' => [
                    ['title' => 'تغطية مرئية: قوات التدخل وحفظ النظام', 'url' => 'https://www.youtube.com/watch?v=x8kAPKw2Dm0'],
                ],
            ],
            [
                'slug' => 'police-national-solidarity-stand',
                'category' => 'إدارات',
                'published_date' => '26 يونيو 2023',
                'location' => 'كافة المحافظات',
                'province' => 'خانيونس',
                'news_type' => 'مقال',
                'image_path' => 'images/news/301611418_601130608045826_8608302446571769286_n.jpg',
                'title' => 'الشرطة تشارك في الوقفة التضامنية الوطنية وتنظيم الحركة المرورية',
                'excerpt' => 'الشرطة تشارك في الوقفة التضامنية التي دعت لها القوى الوطنية والإسلامية وتنظم الحركة المرورية على الطرقات.',
                'body' => [
                    'شاركت الشرطة الفلسطينية في الوقفة التضامنية التي دعت لها القوى الوطنية والإسلامية في مختلف الميادين والمحاور الرئيسية.',
                    'وتخلل الفعالية إيقاف مؤقت للحركة المرورية على الطرقات وتأمين محيط المشاركين بما يحفظ السلامة العامة والانضباط.',
                    'المكتب الإعلامي - الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 980,
                'sort_order' => 2,
                'photos' => [
                    'images/media/347408464_665955865561798_4810994038534435340_n.jpg',
                    'images/media/347255103_665955838895134_3874347976773963723_n.jpg',
                    'images/media/347436428_665955858895132_4213266862588636800_n.jpg',
                    'images/media/347424249_665955775561807_7382478285962144307_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'hospital-security-police-services',
                'category' => 'مدير عام الشرطة',
                'published_date' => '26 يونيو 2023',
                'location' => 'محافظة غزة',
                'province' => 'غزة',
                'news_type' => 'تغطية مصورة',
                'image_path' => 'images/news/356221005_222039664094959_8047411953087793488_n.jpg',
                'title' => 'شرطة أمن المستشفيات تُقدم خدماتها للمواطنين وتُسهّل عمل الطواقم الطبية',
                'excerpt' => 'شرطة أمن المستشفيات تواصل تأمين المرافق الصحية وتسهيل حركة الإسعاف والطواقم الطبية والمراجعين.',
                'body' => [
                    'تواصل شرطة أمن المستشفيات تقديم خدماتها الميدانية للمواطنين في المراكز والمستشفيات، بما يضمن انسيابية دخول الحالات الطارئة.',
                    'كما تعمل الطواقم الشرطية على تسهيل عمل الطواقم الطبية والإسعافية والحفاظ على الهدوء والنظام داخل الأقسام.',
                    'المكتب الإعلامي - الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 1120,
                'sort_order' => 3,
                'photos' => [
                    'images/media/311592463_487740606716659_8821129268033603436_n.jpg',
                    'images/media/356221005_222039664094959_8047411953087793488_n.jpg',
                    'images/media/356206657_222039257428333_9141681141423697137_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'traffic-police-field-inspection',
                'category' => 'السلامة المرورية',
                'published_date' => '26 يونيو 2023',
                'location' => 'محافظة غزة والوسطى',
                'province' => 'غزة',
                'news_type' => 'مقال',
                'image_path' => 'images/news/274184491_321191063371615_6710062782702568977_n.jpg',
                'title' => 'مدير عام شرطة المرور والنجدة يتفقد عمل الضباط والأفراد على الحواجز المرورية',
                'excerpt' => 'جولة تفقدية شملت نقاط المرور في غزة والوسطى والاستماع إلى ملاحظات السائقين والمواطنين حول انسيابية السير.',
                'body' => [
                    'تفقد العميد تامر شحادة مدير عام شرطة المرور والنجدة عمل الضباط والأفراد على نقاط المرور الرئيسية في محافظتي غزة والوسطى.',
                    'واستمع خلال الجولة لملاحظات واستفسارات عدد من السائقين، مؤكداً على أولوية تسهيل حركة المواطنين وتطبيق معايير السلامة المرورية.',
                    'المكتب الإعلامي - الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 890,
                'sort_order' => 4,
                'photos' => [
                    'images/media/274184491_321191063371615_6710062782702568977_n.jpg',
                    'images/media/274161002_321191100038278_4103005325686952687_n.jpg',
                    'images/media/274220958_321191126704942_8821029968021651597_n.jpg',
                    'images/media/274463309_321190946704960_8129435567281549461_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'police-chief-receives-moral-guidance-delegation',
                'category' => 'مدير عام الشرطة',
                'published_date' => '26 يونيو 2023',
                'location' => 'مقر قيادة الشرطة',
                'province' => 'غزة',
                'news_type' => 'بيان رسمي',
                'image_path' => 'images/news/301611418_601130608045826_8608302446571769286_n (2).jpg',
                'title' => 'اللواء صلاح يستقبل وفداً من هيئة التوجيه السياسي والمعنوي ويؤكد استمرار البرامج التدريبية',
                'excerpt' => 'مدير عام الشرطة يؤكد العمل المستمر على رفع كفاءة المنتسبين عبر برامج تدريبية متخصصة وتعزيز الشراكة المؤسسية.',
                'body' => [
                    'أكد مدير عام الشرطة اللواء محمود صلاح أن الشرطة تعمل بشكل مستمر على رفع كفاءة منتسبيها من خلال إلحاقهم ببرامج تدريبية متخصصة.',
                    'جاء ذلك خلال استقباله وفداً من هيئة التوجيه السياسي والمعنوي في وزارة الداخلية ممثلاً برئيس الهيئة عميد دكتور محمد الجريسي.',
                    'وأطلع اللواء صلاح الوفد على جهود الشرطة ودورها في تعزيز الأمن والاستقرار، بدوره أشاد العميد الجريسي بدور مراكز الشرطة في متابعة شكاوى المواطنين ورد الحقوق لأصحابها.',
                ],
                'is_featured' => true,
                'views_count' => 1650,
                'sort_order' => 5,
                'photos' => [
                    'images/media/301611418_601130608045826_8608302446571769286_n (2).jpg',
                    'images/media/301715551_601130641379156_4768474839782503121_n.jpg',
                    'images/media/300384726_601130668045820_298877368472279272_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'jabalia-fire-police-emergency-response',
                'category' => 'تصريحات',
                'published_date' => '17 نوفمبر 2022',
                'location' => 'مخيم جباليا — شمال غزة',
                'province' => 'الوسطى',
                'news_type' => 'تغطية مصورة',
                'image_path' => 'images/news/316158989_510761421081244_7796397247759945270_n.jpg',
                'title' => 'توثيق ميداني لاستجابة الشرطة وإداراتها المختصة مع الحريق الكبير في جباليا',
                'excerpt' => 'أطقم الشرطة وطواقم الطوارئ باشرت فور وقوع الحادث بتأمين الموقع وتسهيل عمل مركبات الدفاع المدني والإسعاف.',
                'body' => [
                    'باشرت طواقم الشرطة الفلسطينية وإداراتها المختصة التعامل الفوري مع الحريق الكبير الذي اندلع في بناية سكنية بمخيم جباليا.',
                    'وعملت الوحدات الميدانية على تطويق محيط الحادث وتسهيل وصول سيارات الإطفاء والإسعاف وفتح تحقيق فني لمعرفة ملابساته.',
                    'المكتب الإعلامي – الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 1310,
                'sort_order' => 6,
                'photos' => [
                    'images/media/316158989_510761421081244_7796397247759945270_n.jpg',
                    'images/media/316110285_510761457747907_5064968523961467285_n.jpg',
                    'images/media/316162687_510761501081236_7132854962832296718_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'police-and-youth-open-dialogue',
                'category' => 'الشرطة المجتمعية',
                'published_date' => '26 يونيو 2023',
                'location' => 'غرب مدينة غزة',
                'province' => 'الوسطى',
                'news_type' => 'مقال',
                'image_path' => 'images/news/356068894_739925324800274_6278066020968867087_n.jpg',
                'title' => 'انطلاق فعاليات اللقاء المفتوح «الشرطة والشباب» بمشاركة واسعة من النشطاء والإعلاميين',
                'excerpt' => 'لقاء حواري مفتوح نظمته قيادة الشرطة بالتعاون مع الاتحاد العام للهيئات الشبابية لتعزيز التواصل المجتمعي.',
                'body' => [
                    'انطلقت فعاليات اللقاء المفتوح «الشرطة والشباب» الذي تنظمه قيادة الشرطة الفلسطينية غرب مدينة غزة بالتعاون مع الاتحاد العام للهيئات الشبابية.',
                    'وشارك في اللقاء شريحة واسعة من الشباب والنشطاء والإعلاميين لمناقشة قضايا الأمن المجتمعي والشراكة المدنية.',
                ],
                'is_featured' => false,
                'views_count' => 760,
                'sort_order' => 7,
                'photos' => [
                    'images/media/356068894_739925324800274_6278066020968867087_n.jpg',
                    'images/media/355149298_739925401466933_47973318400953010_n.jpg',
                    'images/media/356243187_739925224800284_7259910271875072432_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'police-chief-follows-public-safety-measures',
                'category' => 'مدير عام الشرطة',
                'published_date' => '28 مارس 2021',
                'location' => 'محافظات الوطن',
                'province' => 'الوسطى',
                'news_type' => 'مقال',
                'image_path' => 'images/news/166233771_4339507382760188_4827940540791836061_n.jpg',
                'title' => 'مدير عام الشرطة اللواء محمود صلاح يتابع إجراءات السلامة الميدانية في المحافظات',
                'excerpt' => 'جولات متابعة ميدانية للوقوف على جاهزية الدوريات وتطبيق الإجراءات الوقائية المعتمدة لحماية المواطنين.',
                'body' => [
                    'تابع مدير عام الشرطة اللواء محمود صلاح ميدانياً تنفيذ إجراءات السلامة والانتشار الشرطي في المحافظات.',
                    'وأثنى على التزام الضباط والأفراد ومستوى التعاون الإيجابي من المواطنين في الالتزام بالتعليمات العامة.',
                    'المكتب الإعلامي - الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 640,
                'sort_order' => 8,
                'photos' => [
                    'images/media/166233771_4339507382760188_4827940540791836061_n.jpg',
                    'images/media/166668815_4339507372760189_515413112448778774_n.jpg',
                    'images/media/166398556_4339507376093522_6559977113365638951_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'guards-department-organization-meeting',
                'category' => 'إدارات',
                'published_date' => '26 يونيو 2023',
                'location' => 'غزة',
                'province' => 'غزة',
                'news_type' => 'مقال',
                'image_path' => 'images/news/347238067_663636402460411_8043368215286955706_n.jpg',
                'title' => 'هيئة التنظيم والإدارة تستقبل وفداً من إدارة شرطة الحراسات وأمن المؤسسات',
                'excerpt' => 'بحث سبل تعزيز التعاون المشترك وتكاملية الأدوار في حماية المؤسسات وسرعة إنجاز معاملات المواطنين.',
                'body' => [
                    'استقبلت هيئة التنظيم والإدارة بوزارة الداخلية وفداً من إدارة شرطة الحراسات وأمن المؤسسات لتعزيز سبل التعاون المشترك.',
                    'وضم الوفد العقيد علي قنديل مدير إدارة شرطة الحراسات وعدداً من الضباط، حيث استقبلهم العميد بهجت أبو سلطان رئيس الهيئة.',
                    'وأكد الجانبان على الدور المفصلي لجهاز الشرطة في إنفاذ القانون وتحقيق السلم والأمن المجتمعي.',
                ],
                'is_featured' => false,
                'views_count' => 590,
                'sort_order' => 9,
                'photos' => [
                    'images/media/347238067_663636402460411_8043368215286955706_n.jpg',
                    'images/media/347408464_665955865561798_4810994038534435340_n.jpg',
                ],
                'links' => [
                    ['title' => 'البيان الرسمي — هيئة التنظيم والإدارة', 'url' => 'https://oaab.gov.ps/Pages/Details.aspx?NID=894'],
                ],
            ],
            [
                'slug' => 'officer-honored-for-returning-lost-wallet',
                'category' => 'تصريحات',
                'published_date' => '26 يونيو 2023',
                'location' => 'مقر قيادة الشرطة — غزة',
                'province' => 'غزة',
                'news_type' => 'مقال',
                'image_path' => 'images/news/191257305_4531123793598545_8560947899734741165_n.jpg',
                'title' => 'مدير عام الشرطة يُكرّم ضابطاً لعثوره على مبلغ مالي ومستندات شخصية وإعادتها لصاحبها',
                'excerpt' => 'تكريم النقيب عبد الحميد خضير من مرتبات المكتب الإعلامي للشرطة تقديراً لأمانته وردّه المحفظة ومحتوياتها كاملة للمواطن.',
                'body' => [
                    'كرّم مدير عام الشرطة الفلسطينية اللواء محمود صلاح في مكتبه بمدينة عرفات للشرطة أحد الضباط لعثوره على مبلغ مالي ومستندات شخصية داخل محفظة لأحد المواطنين في حي النصر غرب غزة.',
                    'واستقبل اللواء صلاح بمكتبه المواطن صاحب المحفظة التي عثر عليها النقيب عبد الحميد خضير من مرتبات المكتب الإعلامي للشرطة، حيث استلم المواطن المبلغ المالي والشيكات البنكية والمستندات كاملة.',
                    'وأعرب المواطن عن خالص شكره لقيادة الشرطة ولكافة ضباطها، فيما دعا اللواء صلاح إلى تعميم هذا النموذج المتميز من الأمانة والانضباط.',
                ],
                'is_featured' => true,
                'views_count' => 1840,
                'sort_order' => 10,
                'photos' => [
                    'images/media/191257305_4531123793598545_8560947899734741165_n.jpg',
                    'images/media/190270092_4531123796931878_4055370985331485347_n.jpg',
                    'images/media/189681328_4531123923598532_6194145942442588071_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'police-chief-inspects-riot-control-hq',
                'category' => 'مدير عام الشرطة',
                'published_date' => '26 يونيو 2023',
                'location' => 'مدينة عرفات للشرطة — غزة',
                'province' => 'الوسطى',
                'news_type' => 'تقرير',
                'image_path' => 'images/news/277458014_505942020898019_2458316484104094799_n.jpg',
                'title' => 'مدير عام الشرطة يتفقد مقر قيادة قوات التدخل وحفظ النظام',
                'excerpt' => 'التقى قيادة القوات وأشاد بدورهم البارز في حماية الجبهة الداخلية ومساندة إدارات الشرطة المختلفة.',
                'body' => [
                    'تفقد مدير عام الشرطة الفلسطينية مقر قيادة قوات التدخل وحفظ النظام في مدينة عرفات للشرطة غرب غزة.',
                    'والتقى قيادة القوات مثمناً دورهم البارز والكبير في حماية الجبهة الداخلية ومساندة إدارات الشرطة المختلفة.',
                    'وشدد خلال كلمته أمام وحدة المهام الخاصة على أهمية الضبط والربط العسكري والجهوزية الدائمة لخدمة المواطنين.',
                ],
                'is_featured' => false,
                'views_count' => 810,
                'sort_order' => 11,
                'photos' => [
                    'images/media/277458014_505942020898019_2458316484104094799_n.jpg',
                    'images/media/191257305_4531123793598545_8560947899734741165_n.jpg',
                ],
                'links' => [],
            ],
            [
                'slug' => 'supply-investigation-livestock-inspection',
                'category' => 'إدارات',
                'published_date' => '30 يونيو 2023',
                'location' => 'كافة المحافظات',
                'province' => 'غزة',
                'news_type' => 'مقال',
                'image_path' => 'images/news/m1.jpg',
                'title' => 'المباحث العامة تتفقد عمل مزارع المواشي والأسواق قبيل عيد الأضحى المبارك',
                'excerpt' => 'جولات تفتيشية لدائرة مباحث التموين والمعادن الثمينة لضبط الأسعار ومتابعة شروط السلامة وصلاحية الموازين.',
                'body' => [
                    'تابعت دائرة مباحث التموين والمعادن الثمينة في المباحث العامة تنفيذ جولاتها التفقدية لمزارع المواشي والأبقار قبيل عيد الأضحى المبارك، لضمان التزام التجار بشروط السلامة والأسعار الرسمية.',
                    'ونفذت الدائرة سلسلة جولات بالتعاون مع وزارتي الزراعة والاقتصاد الوطني لفحص الأعلاف ومتابعة ترخيص الموازين والقبانات ومنع أي تلاعب في الأوزان.',
                ],
                'is_featured' => false,
                'views_count' => 720,
                'sort_order' => 12,
                'photos' => ['images/news/m1.jpg'],
                'links' => [],
            ],
            [
                'slug' => 'eid-al-adha-police-deployment',
                'category' => 'الشرطة المجتمعية',
                'published_date' => '30 يونيو 2023',
                'location' => 'محافظة غزة',
                'province' => 'غزة',
                'news_type' => 'مقال',
                'image_path' => 'images/news/a1.jpg',
                'title' => 'أجواء استقبال عيد الأضحى المبارك وانتشار الشرطة لتسهيل حركة المواطنين',
                'excerpt' => 'انتشار ميداني منظم لدوريات الشرطة وأجهزة وزارة الداخلية في الأسواق والمفترقات لتأمين أجواء العيد.',
                'body' => [
                    'تواصل الشرطة الفلسطينية انتشارها المنظم في الأسواق والميادين العامة لتسهيل حركة المواطنين وتهيئة الأجواء الآمنة والملائمة خلال استقبال عيد الأضحى المبارك.',
                    'المكتب الإعلامي - الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 680,
                'sort_order' => 13,
                'photos' => ['images/news/a1.jpg'],
                'links' => [],
            ],
            [
                'slug' => 'police-leadership-holiday-visits',
                'category' => 'مدير عام الشرطة',
                'published_date' => '28 يونيو 2023',
                'location' => 'محافظة غزة',
                'province' => 'غزة',
                'news_type' => 'مقال',
                'image_path' => 'images/news/n1.jpg',
                'title' => 'قيادة الشرطة تنظم سلسلة زيارات لعوائل شهداء الواجب وتهنئ العناصر المنتشرين في الميدان',
                'excerpt' => 'زيارات ميدانية لعائلات شهداء الواجب من أفراد وضباط الشرطة وتفقد العناصر المناوبين على المفترقات.',
                'body' => [
                    'نظمت قيادة الشرطة سلسلة زيارات لعوائل وأبناء شهداء الواجب من أفراد وضباط الشرطة، وقدمت التهاني لأفراد الشرطة المنتشرين في الميدان الذين يحافظون على الأمن والاستقرار خلال عيد الأضحى المبارك.',
                    'المكتب الإعلامي - الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 910,
                'sort_order' => 14,
                'photos' => ['images/news/n1.jpg'],
                'links' => [],
            ],
            [
                'slug' => 'police-shares-eid-with-duty-martyrs-families',
                'category' => 'الشرطة المجتمعية',
                'published_date' => '29 يونيو 2023',
                'location' => 'محافظة غزة',
                'province' => 'غزة',
                'news_type' => 'مقال',
                'image_path' => 'images/news/n2.jpg',
                'title' => 'الشرطة تشارك أبناء شهداء الواجب فرحة اليوم الأول من عيد الأضحى المبارك',
                'excerpt' => 'لفتة وفاء وتقدير لأسر وعائلات شهداء الواجب في أول أيام عيد الأضحى المبارك.',
                'body' => [
                    'شاركت قيادة الشرطة أبناء شهداء الواجب من أفراد وضباط الشرطة فرحة اليوم الأول من عيد الأضحى المبارك وقدمت التهاني لهم ولعائلاتهم.',
                    'المكتب الإعلامي - الشرطة الفلسطينية.',
                ],
                'is_featured' => false,
                'views_count' => 845,
                'sort_order' => 15,
                'photos' => ['images/news/n2.jpg'],
                'links' => [],
            ],
        ];

        foreach ($articles as $data) {
            $photos = $data['photos'];
            $links = $data['links'];
            unset($data['photos'], $data['links']);

            $article = NewsArticle::updateOrCreate(['slug' => $data['slug']], $data);

            $article->mediaItems()->delete();
            $order = 1;
            foreach ($photos as $photoPath) {
                $article->mediaItems()->create([
                    'kind' => 'photo',
                    'title' => $article->title,
                    'url_or_path' => $photoPath,
                    'sort_order' => $order++,
                ]);
            }
            foreach ($links as $link) {
                $article->mediaItems()->create([
                    'kind' => 'link',
                    'title' => $link['title'],
                    'url_or_path' => $link['url'],
                    'sort_order' => $order++,
                ]);
            }
        }
    }

    private function seedDepartments(): void
    {
        $departments = [
            [
                'slug' => 'communications-and-it',
                'name' => 'إدارة الاتصالات وتكنولوجيا المعلومات',
                'description' => 'بناء وتطوير التطبيقات المحوسبة وما يلزمها من بنية تحتية داخل الإدارات الشرطية، واعتماد البرمجيات الحديثة وتوحيد إجراءات العمل في كافة مجالات الشرطة لتسريع التحول الرقمي وخدمة المواطنين.',
                'tasks' => 'تصميم وبرمجة الأنظمة المحوسبة، إدارة الشبكات والاتصالات السلكية واللاسلكية، وتأمين البنية التحتية الرقمية.',
                'cover_image_path' => 'images/media/191957571_4531123806931877_8474124098961179416_n.png',
                'sort_order' => 1,
                'images' => [
                    'images/media/191957571_4531123806931877_8474124098961179416_n.png',
                    'images/media/190270092_4531123796931878_4055370985331485347_n.jpg',
                    'images/media/189681328_4531123923598532_6194145942442588071_n.jpg',
                ],
                'contacts' => [
                    ['type' => 'email', 'label' => 'البريد الإلكتروني', 'value' => 'it.dept@police.sec.ps'],
                    ['type' => 'phone', 'label' => 'الهاتف المباشر', 'value' => '0596544477'],
                ],
            ],
            [
                'slug' => 'research-planning-development',
                'name' => 'إدارة البحوث والتخطيط والتطوير',
                'description' => 'تعتبر إدارة البحوث والتخطيط والتطوير إحدى الركائز الأساسية للمديرية العامة للشرطة، حيث تشكل النقطة العقدية المكلفة بالتخطيط الاستراتيجي والتطوير المؤسسي في الشرطة المدنية الفلسطينية.',
                'tasks' => 'إعداد الخطط الاستراتيجية، إصدار النشرات الإحصائية الدورية، ودراسة مؤشرات الأداء وتطوير جودة الخدمة الشرطية.',
                'cover_image_path' => 'images/media/356243187_739925224800284_7259910271875072432_n.jpg',
                'sort_order' => 2,
                'images' => [
                    'images/media/356243187_739925224800284_7259910271875072432_n.jpg',
                    'images/media/166398556_4339507376093522_6559977113365638951_n.jpg',
                    'images/media/166284281_4339507332760193_610200550994508799_n.jpg',
                    'images/media/356068894_739925324800274_6278066020968867087_n.jpg',
                    'images/media/355149298_739925401466933_47973318400953010_n.jpg',
                ],
                'contacts' => [
                    ['type' => 'phone', 'label' => 'هاتف الإدارة', 'value' => '082829393'],
                    ['type' => 'email', 'label' => 'البريد الرسمي', 'value' => 'planning@police.sec.ps'],
                ],
            ],
            [
                'slug' => 'police-training-department',
                'name' => 'إدارة التدريب',
                'description' => 'يحتل التدريب الصدارة في أولويات المؤسسة الشرطية للقناعة بأن التدريب أحد المقومات الأساسية التي تزود العاملين بالمعارف والمهارات والسلوكيات التي تساهم في رفع مستوى الأداء الوظيفي.',
                'tasks' => 'إعداد المناهج التأهيلية، تنظيم الدورات التخصصية والمهنية، والإشراف على الأكاديمية والتدريب الميداني.',
                'cover_image_path' => 'images/media/274184491_321191063371615_6710062782702568977_n.jpg',
                'sort_order' => 3,
                'images' => [
                    'images/media/274184491_321191063371615_6710062782702568977_n.jpg',
                    'images/media/316127163_510761181081268_245961130082856902_n.jpg',
                    'images/media/301611418_601130608045826_8608302446571769286_n (2).jpg',
                    'images/media/301715551_601130641379156_4768474839782503121_n.jpg',
                    'images/media/300384726_601130668045820_298877368472279272_n.jpg',
                ],
                'contacts' => [
                    ['type' => 'phone', 'label' => 'هاتف التنسيق', 'value' => '082843240'],
                    ['type' => 'email', 'label' => 'البريد الرسمي', 'value' => 'training@police.sec.ps'],
                ],
            ],
            [
                'slug' => 'guards-and-facilities-security',
                'name' => 'إدارة الحراسات وأمن المؤسسات',
                'description' => 'تتولى إدارة الحراسات وأمن المؤسسات توفير الحماية الأمنية المتكاملة للمقرات الحكومية والمنشآت العامة والمؤسسات الحيوية وضمان بيئة عمل آمنة ومنظمة.',
                'tasks' => 'تأمين المؤسسات والوزارات والمقرات الرسمية، وتنظيم الحراسات الميدانية والدوريات الوقائية.',
                'cover_image_path' => 'images/media/189681328_4531123923598532_6194145942442588071_n.jpg',
                'sort_order' => 4,
                'images' => [
                    'images/media/189681328_4531123923598532_6194145942442588071_n.jpg',
                    'images/media/191257305_4531123793598545_8560947899734741165_n.jpg',
                    'images/media/190270092_4531123796931878_4055370985331485347_n.jpg',
                ],
                'contacts' => [
                    ['type' => 'email', 'label' => 'البريد الرسمي', 'value' => 'guards@police.sec.ps'],
                    ['type' => 'phone', 'label' => 'غرفة العمليات', 'value' => '100'],
                ],
            ],
        ];

        foreach ($departments as $data) {
            $images = $data['images'];
            $contacts = $data['contacts'];
            unset($data['images'], $data['contacts']);

            $department = Department::updateOrCreate(['slug' => $data['slug']], $data);

            $department->images()->delete();
            foreach ($images as $idx => $path) {
                $department->images()->create([
                    'image_path' => $path,
                    'is_primary' => $idx === 0,
                    'sort_order' => $idx + 1,
                ]);
            }

            $department->contacts()->delete();
            foreach ($contacts as $idx => $contact) {
                $department->contacts()->create([
                    'type' => $contact['type'],
                    'label' => $contact['label'],
                    'value' => $contact['value'],
                    'sort_order' => $idx + 1,
                ]);
            }
        }
    }

    private function seedAlbumsAndVideos(): void
    {
        $albums = [
            [
                'slug' => 'police-official-album',
                'title' => 'ألبوم الشرطة الرسمي — الميدان والخدمة المجتمعية',
                'cover_image_path' => 'images/media/312014209_487740906716629_5707000796507393470_n.jpg',
                'published_date' => '26 يونيو 2023',
                'sort_order' => 1,
                'items' => [
                    ['media_type' => 'photo', 'title' => 'التواجد الشرطي الميداني', 'file_path' => 'images/media/191257305_4531123793598545_8560947899734741165_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'تأمين الفعاليات الوطنية', 'file_path' => 'images/media/190270092_4531123796931878_4055370985331485347_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'تنظيم الحركة المرورية', 'file_path' => 'images/media/189681328_4531123923598532_6194145942442588071_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'الانتشار الشرطي في المحافظات', 'file_path' => 'images/media/166233771_4339507382760188_4827940540791836061_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'لقاءات الشرطة المجتمعية', 'file_path' => 'images/media/356068894_739925324800274_6278066020968867087_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'مبادرة الحوار المفتوح', 'file_path' => 'images/media/355149298_739925401466933_47973318400953010_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'video', 'title' => 'إصدار مرئي: جاهزية الدوريات والانضباط الميداني', 'file_path' => 'videos/portal/s1.mp4', 'thumbnail_path' => 'images/media/321517757_718551339912160_7198024017932327714_n.jpg', 'mime_type' => 'video/mp4'],
                    ['media_type' => 'video', 'title' => 'إصدار مرئي: التوعية المرورية والسلامة العامة', 'file_path' => 'videos/portal/s2.mp4', 'thumbnail_path' => 'images/media/274184491_321191063371615_6710062782702568977_n.jpg', 'mime_type' => 'video/mp4'],
                    ['media_type' => 'video', 'title' => 'إصدار مرئي: الشراكة المجتمعية مع المؤسسات', 'file_path' => 'videos/portal/s3.mp4', 'thumbnail_path' => 'images/media/356068894_739925324800274_6278066020968867087_n.jpg', 'mime_type' => 'video/mp4'],
                    ['media_type' => 'video', 'title' => 'لقطات من الأنشطة الميدانية والتوعوية', 'file_path' => 'videos/portal/clip-community.mp4', 'thumbnail_path' => 'images/media/312014209_487740906716629_5707000796507393470_n.jpg', 'mime_type' => 'video/mp4'],
                ],
            ],
            [
                'slug' => 'police-honoring-ceremonies',
                'title' => 'الشرطة تُكرّم — نماذج الأمانة والتميز الوظيفي',
                'cover_image_path' => 'images/media/191257305_4531123793598545_8560947899734741165_n.jpg',
                'published_date' => '26 يونيو 2023',
                'sort_order' => 2,
                'items' => [
                    ['media_type' => 'photo', 'title' => 'تكريم الضباط المتميزين', 'file_path' => 'images/media/309020374_442266011330909_4032164945411725947_n.png', 'mime_type' => 'image/png'],
                    ['media_type' => 'photo', 'title' => 'تقدير الجهود الميدانية', 'file_path' => 'images/media/277458014_505942020898019_2458316484104094799_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'مراسم التكريم الرسمية', 'file_path' => 'images/media/191257305_4531123793598545_8560947899734741165_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'لقاء قيادة الشرطة', 'file_path' => 'images/media/190270092_4531123796931878_4055370985331485347_n.jpg', 'mime_type' => 'image/jpeg'],
                ],
            ],
            [
                'slug' => 'womens-police-leadership-activities',
                'title' => 'نشاطات إدارة الشرطة النسائية والعمل التخصصي',
                'cover_image_path' => 'images/media/347260702_666945848796133_1803954307452897476_n.jpg',
                'published_date' => '26 يونيو 2023',
                'sort_order' => 3,
                'items' => [
                    ['media_type' => 'photo', 'title' => 'فعاليات الشرطة النسائية', 'file_path' => 'images/media/347260702_666945848796133_1803954307452897476_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'جلسات الحوار والتوعية الأسرية', 'file_path' => 'images/media/347376410_666945805462804_5152424527540553470_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'المشاركة المجتمعية والنسائية', 'file_path' => 'images/media/347398231_666945858796132_111463066110855023_n.jpg', 'mime_type' => 'image/jpeg'],
                ],
            ],
            [
                'slug' => 'specialized-training-courses',
                'title' => 'الدورات التدريبية التخصصية وتطوير الكادر الشرطي',
                'cover_image_path' => 'images/media/347413458_666945865462798_5412607245795147916_n.jpg',
                'published_date' => '26 يونيو 2023',
                'sort_order' => 4,
                'items' => [
                    ['media_type' => 'photo', 'title' => 'محاضرات التدريب التخصصي', 'file_path' => 'images/media/347413458_666945865462798_5412607245795147916_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'ورش العمل التطبيقية', 'file_path' => 'images/media/347430063_666945815462803_5818902292835368550_n.jpg', 'mime_type' => 'image/jpeg'],
                    ['media_type' => 'photo', 'title' => 'اختتام الدورة التدريبية', 'file_path' => 'images/media/347443869_666945868796131_4844359172148974141_n.jpg', 'mime_type' => 'image/jpeg'],
                ],
            ],
        ];

        foreach ($albums as $data) {
            $items = $data['items'];
            unset($data['items']);

            $album = Album::updateOrCreate(['slug' => $data['slug']], $data);
            $album->items()->delete();

            foreach ($items as $idx => $item) {
                $album->items()->create([
                    'media_type' => $item['media_type'],
                    'title' => $item['title'],
                    'file_path' => $item['file_path'],
                    'thumbnail_path' => $item['thumbnail_path'] ?? $item['file_path'],
                    'mime_type' => $item['mime_type'],
                    'is_active' => true,
                    'sort_order' => $idx + 1,
                ]);
            }
        }
    }

    private function seedMagazines(): void
    {
        $issues = [
            [
                'slug' => 'police-magazine-issue-2',
                'issue_title' => 'مجلة الشرطة — الإصدار التوثيقي الثاني',
                'issue_number' => 'العدد الثاني',
                'published_date' => '26 يونيو 2023',
                'cover_image_path' => 'images/media/355149298_739925401466933_47973318400953010_n.jpg',
                'pdf_path' => 'documents/magazines/police-magazine-2022.pdf',
                'sort_order' => 1,
            ],
            [
                'slug' => 'police-magazine-issue-1',
                'issue_title' => 'مجلة الشرطة — العدد السنوي الشامل',
                'issue_number' => 'العدد الأول',
                'published_date' => '26 يونيو 2023',
                'cover_image_path' => 'images/media/309020374_442266011330909_4032164945411725947_n.png',
                'pdf_path' => 'documents/magazines/police-magazine-2022.pdf',
                'sort_order' => 2,
            ],
        ];

        foreach ($issues as $issue) {
            PoliceMagazine::updateOrCreate(['slug' => $issue['slug']], $issue);
        }
    }
}
