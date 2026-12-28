<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaAssetResource;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaAssetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $assets = MediaAsset::query()
            ->ofType($request->query('type'))
            ->orderBy('sort_order')
            ->get();

        return MediaAssetResource::collection($assets);
    }
}
