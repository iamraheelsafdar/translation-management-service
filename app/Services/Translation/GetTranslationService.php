<?php

namespace App\Services\Translation;

use App\Contracts\Translation\GetTranslationInterface;
use App\Helper;
use App\Http\Resources\Translation\TranslationResource;
use App\Models\Translation;
use Symfony\Component\HttpFoundation\Response;

class GetTranslationService implements GetTranslationInterface
{
    public function handle(mixed $request): array
    {
        try {
            $translation = Translation::query()
                ->with([
                    'locale:id,code',
                    'translationKey:id,key',
                    'translationKey.tags:id,name',
                ])
                ->find((int) $request['translation_id']);

            if (! $translation) {
                return Helper::servicesResponse(
                    Response::HTTP_NOT_FOUND,
                    ['message' => 'Translation not found.']
                );
            }

            return Helper::servicesResponse(
                Response::HTTP_OK,
                ['data' => new TranslationResource($translation)]
            );
        } catch (\Throwable $exception) {
            return Helper::exceptionResponse($exception);
        }
    }
}
