<?php

namespace App\Services\Translation;

use App\Contracts\Translation\DeleteTranslationInterface;
use App\Helper;
use App\Models\Translation;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DeleteTranslationService implements DeleteTranslationInterface
{
    public function handle(mixed $request): array
    {
        try {
            return DB::transaction(function () use ($request): array {
                $translation = Translation::query()
                    ->with('translationKey')
                    ->find((int) $request['translation_id']);

                if (! $translation) {
                    return Helper::servicesResponse(
                        Response::HTTP_NOT_FOUND,
                        'Translation not found.'
                    );
                }

                $translationKey = $translation->translationKey;
                $translation->delete();

                if ($translationKey && $translationKey->translations()->count() === 0) {
                    $translationKey->tags()->detach();
                    $translationKey->delete();
                }

                return Helper::servicesResponse(
                    Response::HTTP_OK,
                    ['message' => 'Translation deleted successfully.']
                );
            });
        } catch (\Throwable $exception) {
            return Helper::exceptionResponse($exception);
        }
    }
}
