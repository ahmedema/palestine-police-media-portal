<?php

namespace App\Services;

use App\Http\Resources\AlbumItemResource;
use App\Http\Resources\AlbumResource;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\FocusTopicResource;
use App\Http\Resources\HeroSlideResource;
use App\Http\Resources\MediaAssetResource;
use App\Http\Resources\NewsArticleResource;
use App\Http\Resources\PoliceMagazineResource;
use App\Models\Album;
use App\Models\AlbumItem;
use App\Models\Department;
use App\Models\FocusTopic;
use App\Models\HeroSlide;
use App\Models\MediaAsset;
use App\Models\NewsArticle;
use App\Models\PoliceMagazine;
use Illuminate\Support\Collection;

class PortalContentService
{
    public function getBootstrapPayload(): array
    {
        $latestMagazine = PoliceMagazine::active()->first();

        $featuredAlbums = Album::active()
            ->withCount(['photos', 'videos'])
            ->take(4)
            ->get();

        $featuredVideos = AlbumItem::active()
            ->where('media_type', 'video')
            ->take(4)
            ->get();

        $featuredDepartments = Department::active()
            ->with(['contacts'])
            ->take(4)
            ->get();

        return [
            'heroSlides' => HeroSlideResource::collection(HeroSlide::active()->get()),
            'newsItems' => NewsArticleResource::collection(
                NewsArticle::active()->orderBy('sort_order')->orderByDesc('id')->get()
            ),
            'focusTopics' => FocusTopicResource::collection(FocusTopic::orderBy('sort_order')->get()),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::orderBy('sort_order')->get()),
            'latestMagazine' => $latestMagazine ? new PoliceMagazineResource($latestMagazine) : null,
            'featuredAlbums' => AlbumResource::collection($featuredAlbums),
            'featuredVideos' => AlbumItemResource::collection($featuredVideos),
            'featuredDepartments' => DepartmentResource::collection($featuredDepartments),
            'institutional' => [
                'spokespersonImage' => asset('images/news/277458014_505942020898019_2458316484104094799_n.jpg'),
                'values' => $this->getInstitutionalValues(),
                'duties' => $this->getInstitutionalDuties(),
            ],
        ];
    }

    public function unifiedSearch(string $query, string $scope = 'بحث شامل'): Collection
    {
        $term = trim($query);
        $results = collect();

        if (in_array($scope, ['بحث شامل', 'أهم الأخبار'], true)) {
            $articles = NewsArticle::active()
                ->when($term !== '', fn ($q) => $q->search($term))
                ->orderBy('sort_order')
                ->get();

            foreach ($articles as $article) {
                $results->push([
                    'uid' => 'n-'.$article->id,
                    'kind' => 'news',
                    'id' => $article->id,
                    'scope' => $article->category,
                    'date' => $article->published_date,
                    'title' => $article->title,
                    'snippet' => $article->excerpt,
                    'resource' => new NewsArticleResource($article),
                ]);
            }
        }

        if (in_array($scope, ['بحث شامل', 'تحت المجهر'], true)) {
            $topics = FocusTopic::query()
                ->when($term !== '', fn ($q) => $q->search($term))
                ->orderBy('sort_order')
                ->get();

            foreach ($topics as $topic) {
                $results->push([
                    'uid' => 'f-'.$topic->code,
                    'kind' => 'focus',
                    'id' => $topic->code,
                    'scope' => 'تحت المجهر',
                    'date' => $topic->department,
                    'title' => $topic->title,
                    'snippet' => $topic->summary,
                    'resource' => new FocusTopicResource($topic),
                ]);
            }
        }

        if (in_array($scope, ['بحث شامل', 'معرض الوسائط'], true)) {
            $media = MediaAsset::query()
                ->when($term !== '', fn ($q) => $q->search($term))
                ->orderBy('sort_order')
                ->get();

            foreach ($media as $asset) {
                $results->push([
                    'uid' => 'm-'.$asset->code,
                    'kind' => 'media',
                    'id' => $asset->code,
                    'scope' => $asset->type,
                    'date' => $asset->published_date,
                    'title' => $asset->title,
                    'snippet' => $asset->meta,
                    'resource' => new MediaAssetResource($asset),
                ]);
            }
        }

        if (in_array($scope, ['بحث شامل', 'الإدارات'], true)) {
            $departments = Department::active()
                ->when($term !== '', fn ($q) => $q->search($term))
                ->get();

            foreach ($departments as $department) {
                $results->push([
                    'uid' => 'd-'.$department->id,
                    'kind' => 'department',
                    'id' => $department->id,
                    'scope' => 'الإدارات الشرطية',
                    'date' => 'إدارة متخصصة',
                    'title' => $department->name,
                    'snippet' => $department->description,
                    'resource' => new DepartmentResource($department),
                ]);
            }
        }

        if (in_array($scope, ['بحث شامل', 'الألبومات'], true)) {
            $albums = Album::active()
                ->when($term !== '', fn ($q) => $q->search($term))
                ->get();

            foreach ($albums as $album) {
                $results->push([
                    'uid' => 'a-'.$album->id,
                    'kind' => 'album',
                    'id' => $album->id,
                    'scope' => 'ألبومات الصور',
                    'date' => $album->published_date ?? 'أرشيف الصور',
                    'title' => $album->title,
                    'snippet' => 'ألبوم صور رسمي موثق',
                    'resource' => new AlbumResource($album),
                ]);
            }
        }

        if (in_array($scope, ['بحث شامل', 'مجلة الشرطة'], true)) {
            $magazines = PoliceMagazine::active()
                ->when($term !== '', fn ($q) => $q->search($term))
                ->get();

            foreach ($magazines as $magazine) {
                $results->push([
                    'uid' => 'mag-'.$magazine->id,
                    'kind' => 'magazine',
                    'id' => $magazine->id,
                    'scope' => 'مجلة الشرطة',
                    'date' => $magazine->published_date ?? 'إصدار رسمي',
                    'title' => $magazine->issue_title,
                    'snippet' => 'نسخة إلكترونية PDF قابلة للعرض والتحميل',
                    'resource' => new PoliceMagazineResource($magazine),
                ]);
            }
        }

        return $term === '' ? $results->take(8)->values() : $results->values();
    }

    public function getInstitutionalValues(): array
    {
        return [
            ['title' => 'الصدق والأمانة', 'desc' => 'الالتزام بأعلى معايير الدقة والموثوقية في نقل الحقائق الأمنية للجمهور.'],
            ['title' => 'العدل والمساواة', 'desc' => 'تقديم الخدمة الشرطية والإعلامية لكافة فئات المجتمع دون تمييز.'],
            ['title' => 'صون الحقوق والحريات', 'desc' => 'احترام سيادة القانون وحماية كرامة المواطن وحقوقه في كافة الإجراءات.'],
            ['title' => 'التعاون والشراكة', 'desc' => 'بناء جسور الثقة مع المؤسسات الوطنية والجامعات ووسائل الإعلام المحلية.'],
            ['title' => 'الجودة والتميز', 'desc' => 'تطوير الأدوات الإعلامية الرقمية لمواكبة التطور التكنولوجي والإلكتروني.'],
            ['title' => 'الشفافية والمساءلة والسرية', 'desc' => 'توازن مهني بين حق الجمهور في المعرفة وحماية خصوصية التحقيقات.'],
        ];
    }

    public function getInstitutionalDuties(): array
    {
        return [
            'تقديم الحقائق الأمنية إلى المجتمع ووسائل الإعلام بطريقة مهنية تواكب التطور التكنولوجي والإلكتروني.',
            'كسب ثقة الجمهور وتعزيز الشراكة المجتمعية من خلال المبادرات الميدانية والندوات التوعوية.',
            'توعية المجتمع بمخاطر الجريمة وتعزيز دور الشرطة الوقائي في المدارس والجامعات.',
            'إصدار البيانات الصحفية والكتيبات والنشرات التوعوية الأمنية بالتعاون مع الإدارات المتخصصة.',
            'توحيد السردية الإعلامية وتنسيق التواصل مع المؤسسات والوزارات والهيئات المحلية.',
        ];
    }
}
