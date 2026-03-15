<?php

namespace App\Contracts\Translation;

interface DeleteTranslationInterface
{
    public function handle(mixed $request): array;
}
