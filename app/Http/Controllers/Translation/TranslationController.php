<?php

namespace App\Http\Controllers\Translation;

use App\Contracts\Translation\CreateTranslationInterface;
use App\Contracts\Translation\DeleteTranslationInterface;
use App\Contracts\Translation\GetTranslationInterface;
use App\Contracts\Translation\GetTranslationsInterface;
use App\Contracts\Translation\UpdateTranslationInterface;
use App\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Translation\StoreTranslationRequest;
use App\Http\Requests\Translation\UpdateTranslationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function __construct(
        protected GetTranslationsInterface $getTranslations,
        protected GetTranslationInterface $getTranslation,
        protected CreateTranslationInterface $createTranslation,
        protected UpdateTranslationInterface $updateTranslation,
        protected DeleteTranslationInterface $deleteTranslation
    ) {}

    public function getTranslations(Request $request): JsonResponse|array
    {
        return Helper::handleResponse([$this->getTranslations, 'handle'], $request);
    }

    public function getTranslation(int $translationId): JsonResponse|array
    {
        return Helper::handleResponse([$this->getTranslation, 'handle'], ['translation_id' => $translationId]);
    }

    public function createTranslation(StoreTranslationRequest $request): JsonResponse|array
    {
        return Helper::handleResponse([$this->createTranslation, 'handle'], $request);
    }

    public function updateTranslation(UpdateTranslationRequest $request, int $translationId): JsonResponse|array
    {
        return Helper::handleResponse(
            [$this->updateTranslation, 'handle'],
            ['request' => $request, 'translation_id' => $translationId]
        );
    }

    public function deleteTranslation(int $translationId): JsonResponse|array
    {
        return Helper::handleResponse([$this->deleteTranslation, 'handle'], ['translation_id' => $translationId]);
    }
}
