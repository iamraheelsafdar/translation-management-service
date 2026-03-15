<?php

namespace App\Contracts\Translation;

interface GetTranslationInterface
{
    public function handle(mixed $request): array;
}
