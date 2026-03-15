<?php

namespace App\Providers;

use App\Contracts\Auth\LoginInterface;
use App\Contracts\Auth\LogoutInterface;
use App\Contracts\Auth\MeInterface;
use App\Contracts\Auth\RefreshInterface;
use App\Contracts\Auth\RegisterInterface;
use App\Contracts\Translation\CreateTranslationInterface;
use App\Contracts\Translation\DeleteTranslationInterface;
use App\Contracts\Translation\ExportTranslationsInterface;
use App\Contracts\Translation\GetTranslationInterface;
use App\Contracts\Translation\GetTranslationsInterface;
use App\Contracts\Translation\UpdateTranslationInterface;
use App\Services\Auth\LoginService;
use App\Services\Auth\LogoutService;
use App\Services\Auth\MeService;
use App\Services\Auth\RefreshService;
use App\Services\Auth\RegisterService;
use App\Services\Translation\CreateTranslationService;
use App\Services\Translation\DeleteTranslationService;
use App\Services\Translation\ExportTranslationsService;
use App\Services\Translation\GetTranslationService;
use App\Services\Translation\GetTranslationsService;
use App\Services\Translation\UpdateTranslationService;
use Illuminate\Support\ServiceProvider;

class BindServicesProvider extends ServiceProvider
{
    public function register(): void
    {
        // Auth bindings
        $this->app->bind(RegisterInterface::class, RegisterService::class);
        $this->app->bind(LoginInterface::class, LoginService::class);
        $this->app->bind(MeInterface::class, MeService::class);
        $this->app->bind(RefreshInterface::class, RefreshService::class);
        $this->app->bind(LogoutInterface::class, LogoutService::class);

        // Translation bindings
        $this->app->bind(GetTranslationsInterface::class, GetTranslationsService::class);
        $this->app->bind(GetTranslationInterface::class, GetTranslationService::class);
        $this->app->bind(CreateTranslationInterface::class, CreateTranslationService::class);
        $this->app->bind(UpdateTranslationInterface::class, UpdateTranslationService::class);
        $this->app->bind(DeleteTranslationInterface::class, DeleteTranslationService::class);
        $this->app->bind(ExportTranslationsInterface::class, ExportTranslationsService::class);
    }

    public function boot(): void {}
}
