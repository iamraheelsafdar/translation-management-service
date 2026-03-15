<?php

namespace App\Services\Auth;

use App\Contracts\Auth\RegisterInterface;
use App\DTOs\Auth\RegisterUserDTO;
use App\Helper;
use App\Http\Resources\Auth\UserResource;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\JWTGuard;

class RegisterService implements RegisterInterface
{
    public function handle(mixed $request): array
    {
        try {
            $dto = new RegisterUserDTO($request);
            $user = User::query()->create($dto->toArray());
            $token = $this->guard()->login($user);

            if (! is_string($token) || $token === '') {
                return Helper::servicesResponse(
                    Response::HTTP_INTERNAL_SERVER_ERROR,
                    ['message' => 'Unable to generate access token.']
                );
            }

            return Helper::servicesResponse(
                Response::HTTP_CREATED,
                [
                    'message' => 'User registered successfully.',
                    'data' => $this->tokenPayload($token, $user),
                ]
            );
        } catch (\Throwable $exception) {
            return Helper::exceptionResponse($exception);
        }
    }

    private function tokenPayload(string $token, User $user): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
            'user' => new UserResource($user),
        ];
    }

    private function guard(): JWTGuard
    {
        /** @var JWTGuard $guard */
        $guard = auth('api');

        return $guard;
    }
}
