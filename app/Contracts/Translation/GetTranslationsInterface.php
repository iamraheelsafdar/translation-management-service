<?php

namespace App\Contracts\Translation;

interface GetTranslationsInterface
{
    public function handle(mixed $request): array;
}
