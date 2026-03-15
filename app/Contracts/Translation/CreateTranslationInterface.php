<?php

namespace App\Contracts\Translation;

interface CreateTranslationInterface
{
    public function handle(mixed $request): array;
}
