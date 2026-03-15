<?php

namespace App\DTOs\Translation;

use App\DTOs\BaseDTO;

class StoreTranslationDTO extends BaseDTO
{
    public string $key;

    public string $locale_code;

    public string $content;

    public array $tags;

    public function __construct(object $request)
    {
        $this->key = (string) $request->key;
        $this->locale_code = (string) $request->locale_code;
        $this->content = (string) $request->content;
        $this->tags = array_values(array_unique($request->tags ?? []));
    }
}
