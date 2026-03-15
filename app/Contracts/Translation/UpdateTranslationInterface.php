<?php

namespace App\Contracts\Translation;

interface UpdateTranslationInterface
{
    public function handle(mixed $request): array;
}
