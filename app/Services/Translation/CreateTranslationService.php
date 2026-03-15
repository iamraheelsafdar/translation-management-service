<?php

namespace App\Services\Translation;

use App\Contracts\Translation\CreateTranslationInterface;
use App\DTOs\Translation\StoreTranslationDTO;
use App\Helper;
use App\Http\Resources\Translation\TranslationResource;
use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CreateTranslationService implements CreateTranslationInterface
{
    public function handle(mixed $request): array
    {
        try {
            $dto = new StoreTranslationDTO($request);

            return DB::transaction(function () use ($dto): array {
                $localeCode = strtolower($dto->locale_code);
                $locale = Locale::query()->firstOrCreate(
                    ['code' => $localeCode],
                    ['name' => strtoupper($localeCode), 'is_active' => true]
                );

                $translationKey = TranslationKey::query()->firstOrCreate(['key' => $dto->key]);

                $translation = Translation::query()->updateOrCreate(
                    [
                        'translation_key_id' => $translationKey->id,
                        'locale_id' => $locale->id,
                    ],
                    ['content' => $dto->content]
                );

                if ($dto->tags !== []) {
                    $tagIds = collect($dto->tags)->map(function (string $tag): int {
                        return Tag::query()->firstOrCreate(['name' => strtolower($tag)])->id;
                    })->all();

                    $translationKey->tags()->syncWithoutDetaching($tagIds);
                }

                $translation->load(['locale:id,code', 'translationKey:id,key', 'translationKey.tags:id,name']);

                return Helper::servicesResponse(
                    Response::HTTP_CREATED,
                    [
                        'message' => 'Translation stored successfully.',
                        'data' => new TranslationResource($translation),
                    ]
                );
            });
        } catch (\Throwable $exception) {
            return Helper::exceptionResponse($exception);
        }
    }
}
