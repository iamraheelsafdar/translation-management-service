<?php

namespace App\DTOs\Translation;

use App\DTOs\BaseDTO;

class UpdateTranslationDTO extends BaseDTO
{
    public ?string $content = null;

    public ?array $tags = null;

    public function __construct(object $request)
    {
        if (isset($request->content)) {
            $this->content = (string) $request->content;
        }

        if (isset($request->tags)) {
            $this->tags = array_values(array_unique($request->tags));
        }
    }
}
