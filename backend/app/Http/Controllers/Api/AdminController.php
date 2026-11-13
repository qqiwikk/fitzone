<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminFeedbackResource;
use App\Http\Resources\PhotoResource;
use App\Models\FeedbackMessage;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminController extends Controller
{
    public const FEEDBACK_PER_PAGE = 10;

    public const PHOTOS_PER_PAGE = 12;

    public const STATUSES = ['new' => false, 'processed' => true];

    public function stats(): JsonResponse
    {
        return response()->json(['data' => [
            'users' => User::count(),
            'photos' => Photo::count(),
            'feedback' => FeedbackMessage::count(),
            'feedback_new' => FeedbackMessage::where('is_processed', false)->count(),
        ]]);
    }

    public function feedback(Request $request): AnonymousResourceCollection
    {
        $status = $request->query('status');

        $messages = FeedbackMessage::query()
            ->when(array_key_exists((string) $status, self::STATUSES),
                fn ($query) => $query->where('is_processed', self::STATUSES[$status]))
            ->latest()
            ->paginate(self::FEEDBACK_PER_PAGE)
            ->withQueryString();

        return AdminFeedbackResource::collection($messages);
    }

    public function updateFeedback(Request $request, FeedbackMessage $message): AdminFeedbackResource
    {
        $message->update($request->validate(['is_processed' => ['required', 'boolean']]));

        return (new AdminFeedbackResource($message))->additional([
            'message' => $message->is_processed ? 'Заявка отмечена как обработанная.' : 'Заявка снова новая.',
        ]);
    }

    public function destroyFeedback(FeedbackMessage $message): JsonResponse
    {
        $message->delete();

        return response()->json(['message' => 'Заявка удалена.']);
    }

    public function photos(): AnonymousResourceCollection
    {
        return PhotoResource::collection(
            Photo::with('user')->latest()->paginate(self::PHOTOS_PER_PAGE)
        );
    }

    public function destroyPhoto(Photo $photo): JsonResponse
    {
        $photo->deleteWithImage();

        return response()->json(['message' => 'Фото удалено.']);
    }
}
