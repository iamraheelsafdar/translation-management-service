<?php

namespace App\Services\Auth;

use App\Contracts\Auth\RefreshInterface;
use App\Helper;
use App\Http\Resources\Auth\UserResource;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\JWTGuard;

class RefreshService implements RefreshInterface
{
    public function handle(mixed $request): array
    {
        try {
            $token = $this->guard()->refresh();

            return Helper::servicesResponse(
                Response::HTTP_OK,
                [
                    'message' => 'Token refreshed successfully.',
                    'data' => [
                        'access_token' => $token,
                        'token_type' => 'bearer',
                        'expires_in' => $this->guard()->factory()->getTTL() * 60,
                        'user' => new UserResource($this->guard()->user()),
                    ],
                ]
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
