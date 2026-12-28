<?php

namespace App\Services;

use App\Models\NewsArticle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class NewsService
{
    public function listArticles(
        ?string $category = null,
        ?string $province = null,
        ?string $search = null,
        int $perPage = 12
    ): LengthAwarePaginator {
        return NewsArticle::active()
            ->category($category)
            ->province($province)
            ->when(trim((string) $search) !== '', fn ($q) => $q->search(trim((string) $search)))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(max(1, min(50, $perPage)));
    }

    public function getArticleDetails(NewsArticle $article): NewsArticle
    {
        $article->increment('views_count');
        $article->load(['mediaItems']);

        return $article;
    }

    public function getMostRead(int $limit = 5, ?int $excludeId = null): Collection
    {
        return NewsArticle::active()
            ->when($excludeId !== null, fn ($q) => $q->where('id', '!=', $excludeId))
            ->orderByDesc('views_count')
            ->orderBy('sort_order')
            ->take($limit)
            ->get();
    }

    public function getFiltersMetadata(): array
    {
        $categories = NewsArticle::active()
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        $provinces = NewsArticle::active()
            ->whereNotNull('province')
            ->select('province')
            ->distinct()
            ->pluck('province')
            ->filter()
            ->values();

        return [
            'categories' => $categories,
            'provinces' => $provinces,
        ];
    }
}
