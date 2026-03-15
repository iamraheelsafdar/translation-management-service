<?php

namespace App\Contracts\Auth;

interface RefreshInterface
{
    public function handle(mixed $request): array;
}
