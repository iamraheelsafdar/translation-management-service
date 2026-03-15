<?php

namespace App\Services\Translation;

use App\Contracts\Translation\GetTranslationsInterface;
use App\Helper;
use App\Http\Resources\DataCollection;
use App\Http\Resources\Translation\TranslationResource;
use App\Models\Translation;
use Symfony\Component\HttpFoundation\Response;

class GetTranslationsService implements GetTranslationsInterface
{
    public function handle(mixed $request): array
    {
        try {
            $perPage = min((int) $request->query('per_page', 25), 100);

            $query = Translation::query()
                ->with([
                    'locale:id,code',
                    'translationKey:id,key',
                    'translationKey.tags:id,name',
                ])
                ->select(['id', 'translation_key_id', 'locale_id', 'content', 'updated_at']);

            if ($request->filled('key')) {
                $key = (string) $request->query('key');
                $query->whereHas('translationKey', function ($builder) use ($key): void {
                    $builder->where('key', 'like', "%{$key}%");
                });
            }

            if ($request->filled('content')) {
                $content = (string) $request->query('content');
                $query->where('content', 'like', "%{$content}%");
            }

            if ($request->filled('locale')) {
                $locale = strtolower((string) $request->query('locale'));
                $query->whereHas('locale', function ($builder) use ($locale): void {
                    $builder->where('code', $locale);
                });
            }

            if ($request->filled('tag')) {
                $tags = array_filter(array_map('trim', explode(',', (string) $request->query('tag'))));
                $query->whereHas('translationKey.tags', function ($builder) use ($tags): void {
                    $builder->whereIn('name', $tags);
                });
            }

            $translations = $query
                ->orderByDesc('id')
                ->paginate($perPage)
                ->appends($request->query());

            $translationCollection = new DataCollection($translations);
            $translationCollection->setResourceClass(TranslationResource::class);

            return Helper::servicesResponse(
                Response::HTTP_OK,
                $translationCollection->toArray($request)
            );
        } catch (\Throwable $exception) {
            return Helper::exceptionResponse($exception);
        }
    }
}
