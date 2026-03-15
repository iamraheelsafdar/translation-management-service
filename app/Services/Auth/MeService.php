<?php

namespace App\Services\Auth;

use App\Contracts\Auth\MeInterface;
use App\Helper;
use App\Http\Resources\Auth\UserResource;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\JWTGuard;

class MeService implements MeInterface
{
    public function handle(mixed $request): array
    {
        try {
            $user = $this->guard()->user();

            if (! $user) {
                return Helper::servicesResponse(
                    Response::HTTP_UNAUTHORIZED,
                    ['message' => 'You are logged out. Please login to continue.']
                );
            }

            return Helper::servicesResponse(
                Response::HTTP_OK,
                ['data' => new UserResource($user)]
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
