<?php

namespace App\Services\Translation;

use App\Contracts\Translation\UpdateTranslationInterface;
use App\DTOs\Translation\UpdateTranslationDTO;
use App\Helper;
use App\Http\Resources\Translation\TranslationResource;
use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class UpdateTranslationService implements UpdateTranslationInterface
{
    public function handle(mixed $request): array
    {
        try {
            $dto = new UpdateTranslationDTO($request['request']);

            return DB::transaction(function () use ($dto, $request): array {
                $translation = Translation::query()
                    ->with(['translationKey.tags'])
                    ->find((int) $request['translation_id']);

                if (! $translation) {
                    return Helper::servicesResponse(
                        Response::HTTP_NOT_FOUND,
                        ['message' => 'Translation not found.']
                    );
                }

                if ($dto->content !== null) {
                    $translation->update(['content' => $dto->content]);
                }

                if ($dto->tags !== null) {
                    $tagIds = collect($dto->tags)->map(function (string $tag): int {
                        return Tag::query()->firstOrCreate(['name' => strtolower($tag)])->id;
                    })->all();

                    $translation->translationKey->tags()->sync($tagIds);
                }

                $translation->load(['locale:id,code', 'translationKey:id,key', 'translationKey.tags:id,name']);

                return Helper::servicesResponse(
                    Response::HTTP_OK,
                    [
                        'message' => 'Translation updated successfully.',
                        'data' => new TranslationResource($translation),
                    ]
                );
            });
        } catch (\Throwable $exception) {
            return Helper::exceptionResponse($exception);
        }
    }
}
