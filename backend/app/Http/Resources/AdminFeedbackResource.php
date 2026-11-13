<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class AdminFeedbackResource extends FeedbackMessageResource
{
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'email' => $this->email,
            'phone' => $this->phone,
            'user_id' => $this->user_id,
        ];
    }
}
