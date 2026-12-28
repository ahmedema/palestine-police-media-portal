<?php

namespace App\Services;

use App\Models\Album;
use App\Models\AlbumItem;
use Illuminate\Database\Eloquent\Collection;

class AlbumService
{
    public function listAlbums(?string $search = null): Collection
    {
        return Album::active()
            ->withCount(['photos', 'videos'])
            ->when(trim((string) $search) !== '', fn ($q) => $q->search(trim((string) $search)))
            ->get();
    }

    public function getAlbumDetails(Album $album): Album
    {
        return $album->loadCount(['photos', 'videos'])->load('items');
    }

    public function listVideos(int $limit = 12): Collection
    {
        return AlbumItem::active()
            ->where('media_type', 'video')
            ->take($limit)
            ->get();
    }
}
