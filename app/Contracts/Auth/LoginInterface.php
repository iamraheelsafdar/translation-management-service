<?php

namespace App\Contracts\Auth;

interface LoginInterface
{
    public function handle(mixed $request): array;
}
