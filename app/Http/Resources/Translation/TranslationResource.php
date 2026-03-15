<?php

namespace App\Http\Resources\Translation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'key' => $this->translationKey?->key,
            'locale' => $this->locale?->code,
            'content' => $this->content,
            'tags' => $this->translationKey?->tags?->pluck('name')->values() ?? [],
            'updated_at' => $this->updated_at,
        ];
    }
}
