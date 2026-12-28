<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\FocusTopicResource;
use App\Models\FocusTopic;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FocusTopicController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return FocusTopicResource::collection(
            FocusTopic::orderBy('sort_order')->get()
        );
    }

    public function show(FocusTopic $topic): FocusTopicResource
    {
        return new FocusTopicResource($topic);
    }
}
