<?php

namespace App\Services\Translation;

use App\Contracts\Translation\ExportTranslationsInterface;
use App\Models\Translation;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportTranslationsService implements ExportTranslationsInterface
{
    public function handle(mixed $request): StreamedResponse
    {
        $callback = static function (): void {
            $handle = fopen('php://output', 'wb');
            $currentLocale = null;
            $firstLocale = true;
            $firstKeyForLocale = true;

            fwrite($handle, '{');

            Translation::query()
                ->join('locales', 'locales.id', '=', 'translations.locale_id')
                ->join('translation_keys', 'translation_keys.id', '=', 'translations.translation_key_id')
                ->select([
                    'locales.code as locale_code',
                    'translation_keys.key as translation_key',
                    'translations.content as content',
                ])
                ->orderBy('locales.code')
                ->orderBy('translation_keys.key')
                ->cursor()
                ->each(function (object $row) use (&$currentLocale, &$firstLocale, &$firstKeyForLocale, $handle): void {
                    if ($currentLocale !== $row->locale_code) {
                        if ($currentLocale !== null) {
                            fwrite($handle, '}');
                        }

                        if (! $firstLocale) {
                            fwrite($handle, ',');
                        }

                        $currentLocale = $row->locale_code;
                        $firstLocale = false;
                        $firstKeyForLocale = true;

                        fwrite($handle, json_encode($currentLocale, JSON_THROW_ON_ERROR).':{');
                    }

                    if (! $firstKeyForLocale) {
                        fwrite($handle, ',');
                    }

                    $firstKeyForLocale = false;
                    fwrite(
                        $handle,
                        json_encode($row->translation_key, JSON_THROW_ON_ERROR)
                        .':'
                        .json_encode($row->content, JSON_THROW_ON_ERROR)
                    );
                });

            if ($currentLocale !== null) {
                fwrite($handle, '}');
            }

            fwrite($handle, '}');
            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ]);
    }
}
