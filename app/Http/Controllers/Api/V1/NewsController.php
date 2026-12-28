<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\NewsArticleResource;
use App\Models\NewsArticle;
use App\Services\NewsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsService $newsService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $articles = $this->newsService->listArticles(
            category: $request->query('category'),
            province: $request->query('province'),
            search: $request->query('q'),
            perPage: (int) $request->query('per_page', 12),
        );

        return NewsArticleResource::collection($articles)->additional([
            'filters' => $this->newsService->getFiltersMetadata(),
            'mostRead' => NewsArticleResource::collection($this->newsService->getMostRead(5)),
        ]);
    }

    public function show(NewsArticle $article): JsonResponse
    {
        $detailed = $this->newsService->getArticleDetails($article);
        $mostRead = $this->newsService->getMostRead(5, $article->id);

        return response()->json([
            'status' => 'ok',
            'data' => new NewsArticleResource($detailed),
            'mostRead' => NewsArticleResource::collection($mostRead),
        ]);
    }
}
