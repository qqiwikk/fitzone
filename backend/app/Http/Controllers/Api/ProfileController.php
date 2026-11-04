<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FeedbackMessageResource;
use App\Http\Resources\PhotoResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProfileController extends Controller
{
    public function show(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function feedback(Request $request): AnonymousResourceCollection
    {
        return FeedbackMessageResource::collection(
            $request->user()->feedbackMessages()->latest()->paginate(5)
        );
    }

    public function photos(Request $request): AnonymousResourceCollection
    {
        return PhotoResource::collection(
            $request->user()->photos()->latest()->paginate(6)
        );
    }
}
