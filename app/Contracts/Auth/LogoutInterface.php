<?php

namespace App\Contracts\Auth;

interface LogoutInterface
{
    public function handle(mixed $request): array;
}
