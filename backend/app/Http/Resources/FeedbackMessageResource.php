<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeedbackMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'subject' => $this->subject,
            'message' => $this->message,
            'is_processed' => $this->is_processed,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
