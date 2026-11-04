<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeedbackRequest;
use App\Http\Resources\FeedbackMessageResource;
use App\Models\FeedbackMessage;
use Illuminate\Http\JsonResponse;

class FeedbackController extends Controller
{
    public function subjects(): JsonResponse
    {
        return response()->json(['data' => FeedbackMessage::SUBJECTS]);
    }

    public function store(StoreFeedbackRequest $request): JsonResponse
    {
        $message = FeedbackMessage::create([
            ...$request->safe()->except('agreement'),
            'user_id' => $request->user('sanctum')?->id,
        ]);

        return (new FeedbackMessageResource($message))
            ->additional(['message' => 'Спасибо! Заявка отправлена, администратор свяжется с вами в течение дня.'])
            ->response()
            ->setStatusCode(201);
    }
}
