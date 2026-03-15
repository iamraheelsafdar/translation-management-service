<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\Auth\LoginInterface;
use App\Contracts\Auth\LogoutInterface;
use App\Contracts\Auth\MeInterface;
use App\Contracts\Auth\RefreshInterface;
use App\Contracts\Auth\RegisterInterface;
use App\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        protected RegisterInterface $register,
        protected LoginInterface $login,
        protected MeInterface $me,
        protected RefreshInterface $refresh,
        protected LogoutInterface $logout
    ) {}

    public function register(RegisterRequest $request): JsonResponse|array
    {
        return Helper::handleResponse([$this->register, 'handle'], $request);
    }

    public function login(LoginRequest $request): JsonResponse|array
    {
        return Helper::handleResponse([$this->login, 'handle'], $request);
    }

    public function me(Request $request): JsonResponse|array
    {
        return Helper::handleResponse([$this->me, 'handle'], $request);
    }

    public function refresh(Request $request): JsonResponse|array
    {
        return Helper::handleResponse([$this->refresh, 'handle'], $request);
    }

    public function logout(Request $request): JsonResponse|array
    {
        return Helper::handleResponse([$this->logout, 'handle'], $request);
    }
}
