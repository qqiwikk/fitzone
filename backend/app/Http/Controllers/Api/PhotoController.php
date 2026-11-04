<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePhotoRequest;
use App\Http\Resources\PhotoResource;
use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public const PER_PAGE = 6;

    public function index(Request $request): AnonymousResourceCollection
    {
        $category = $request->query('category');

        if (! array_key_exists((string) $category, Photo::CATEGORIES)) {
            $category = null;
        }

        $photos = Photo::inCategory($category)
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return PhotoResource::collection($photos);
    }

    public function categories(): JsonResponse
    {
        return response()->json(['data' => Photo::CATEGORIES]);
    }

    public function show(Photo $photo): PhotoResource
    {
        return new PhotoResource($photo->load('user'));
    }

    public function store(StorePhotoRequest $request): JsonResponse
    {
        $photo = $request->user()->photos()->create([
            'category' => $request->validated('category'),
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'image_path' => $request->file('image')->store('photos', 'public'),
        ]);

        return (new PhotoResource($photo->load('user')))
            ->additional(['message' => 'Фото добавлено в галерею.'])
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Request $request, Photo $photo): JsonResponse
    {
        abort_unless($photo->user_id === $request->user()->id, 403, 'Удалить можно только своё фото.');

        if (! str_starts_with($photo->image_path, 'images/')) {
            Storage::disk('public')->delete($photo->image_path);
        }

        $photo->delete();

        return response()->json(['message' => 'Фото удалено.']);
    }
}
