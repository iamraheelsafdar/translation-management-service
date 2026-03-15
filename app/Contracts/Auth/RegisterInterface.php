<?php

namespace App\Contracts\Auth;

interface RegisterInterface
{
    public function handle(mixed $request): array;
}
