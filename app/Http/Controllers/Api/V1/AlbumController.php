<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlbumItemResource;
use App\Http\Resources\AlbumResource;
use App\Models\Album;
use App\Services\AlbumService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AlbumController extends Controller
{
    public function __construct(
        private readonly AlbumService $albumService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $albums = $this->albumService->listAlbums($request->query('q'));

        return AlbumResource::collection($albums);
    }

    public function show(Album $album): JsonResponse
    {
        $detailed = $this->albumService->getAlbumDetails($album);

        return response()->json([
            'status' => 'ok',
            'data' => new AlbumResource($detailed),
        ]);
    }

    public function videos(Request $request): AnonymousResourceCollection
    {
        $videos = $this->albumService->listVideos((int) $request->query('limit', 12));

        return AlbumItemResource::collection($videos);
    }
}
