<?php

namespace App\Contracts\Auth;

interface MeInterface
{
    public function handle(mixed $request): array;
}
