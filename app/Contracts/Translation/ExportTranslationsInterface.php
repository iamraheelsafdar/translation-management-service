<?php

namespace App\Contracts\Translation;

interface ExportTranslationsInterface
{
    public function handle(mixed $request): mixed;
}
