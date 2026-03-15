<?php

namespace App\Services\Auth;

use App\Contracts\Auth\LoginInterface;
use App\Helper;
use App\Http\Resources\Auth\UserResource;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\JWTGuard;

class LoginService implements LoginInterface
{
    public function handle(mixed $request): array
    {
        try {
            $credentials = $request->only(['email', 'password']);
            $token = $this->guard()->attempt($credentials);

            if (! is_string($token) || $token === '') {
                return Helper::servicesResponse(
                    Response::HTTP_UNAUTHORIZED,
                    ['message' => 'Invalid credentials.']
                );
            }

            return Helper::servicesResponse(
                Response::HTTP_OK,
                [
                    'message' => 'Login successful.',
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
