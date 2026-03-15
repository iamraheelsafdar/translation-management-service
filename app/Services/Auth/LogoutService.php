<?php

namespace App\Services\Auth;

use App\Contracts\Auth\LogoutInterface;
use App\Helper;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\JWTGuard;

class LogoutService implements LogoutInterface
{
    public function handle(mixed $request): array
    {
        try {
            $this->guard()->logout();

            return Helper::servicesResponse(
                Response::HTTP_OK,
                ['message' => 'Logged out successfully.']
            );
        } catch (\Throwable $exception) {
            return Helper::exceptionResponse($exception);
        }
    }

    private function guard(): JWTGuard
    {
        /** @var JWTGuard $guard */
        $guard = auth('api');

        return $guard;
    }
}
