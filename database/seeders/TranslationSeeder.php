<?php

namespace Database\Seeders;

use App\Models\Locale;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationSeeder extends Seeder
{
    public function run(): void
    {
        $count = max((int) env('TRANSLATION_SEED_COUNT', 100000), 1);
        $chunkSize = max((int) env('TRANSLATION_SEED_CHUNK', 2000), 100);

        $locales = collect([
            ['code' => 'en', 'name' => 'English'],
            ['code' => 'fr', 'name' => 'French'],
            ['code' => 'es', 'name' => 'Spanish'],
            ['code' => 'de', 'name' => 'German'],
            ['code' => 'ar', 'name' => 'Arabic'],
        ])->map(function (array $locale): array {
            $localeModel = Locale::query()->firstOrCreate(
                ['code' => $locale['code']],
                ['name' => $locale['name'], 'is_active' => true]
            );

            return [
                'id' => $localeModel->id,
                'code' => $localeModel->code,
            ];
        })->values();

        $tagIds = collect(['mobile', 'desktop', 'web', 'admin', 'public'])
            ->map(fn (string $tag): int => Tag::query()->firstOrCreate(['name' => $tag])->id)
            ->values();

        $createdRows = 0;
        $keyCounter = (int) DB::table('translation_keys')->count() + 1;

        while ($createdRows < $count) {
            $batch = min($chunkSize, $count - $createdRows);
            $now = now();

            $keyRows = [];
            for ($i = 0; $i < $batch; $i++) {
                $keyIndex = $keyCounter + $i;
                $keyRows[] = [
                    'key' => $this->buildKey($keyIndex),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('translation_keys')->insert($keyRows);

            $insertedKeyValues = array_column($keyRows, 'key');
            $insertedKeys = DB::table('translation_keys')
                ->whereIn('key', $insertedKeyValues)
                ->orderBy('id')
                ->get(['id', 'key'])
                ->values();

            $translationRows = [];
            $pivotRows = [];

            foreach ($insertedKeys as $index => $key) {
                $locale = $locales[$index % $locales->count()];
                $localeCode = $locale['code'];
                $localeId = $locale['id'];
                $globalIndex = $createdRows + $index;

                $translationRows[] = [
                    'translation_key_id' => $key->id,
                    'locale_id' => $localeId,
                    'content' => $this->buildContent($localeCode, $globalIndex),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $firstTag = $tagIds[$index % $tagIds->count()];
                $secondTag = $tagIds[($index + 1) % $tagIds->count()];

                $pivotRows[] = ['translation_key_id' => $key->id, 'tag_id' => $firstTag];
                if ($secondTag !== $firstTag) {
                    $pivotRows[] = ['translation_key_id' => $key->id, 'tag_id' => $secondTag];
                }
            }

            DB::table('translations')->insert($translationRows);
            DB::table('translation_key_tag')->insert($pivotRows);

            $createdRows += $batch;
            $keyCounter += $batch;
        }
    }

    private function buildKey(int $index): string
    {
        $modules = ['auth', 'profile', 'checkout', 'catalog', 'orders', 'notifications', 'settings'];
        $contexts = ['title', 'subtitle', 'button', 'message', 'label', 'hint', 'empty_state'];
        $events = ['success', 'error', 'warning', 'info', 'default'];

        $module = $modules[$index % count($modules)];
        $context = $contexts[$index % count($contexts)];
        $event = $events[$index % count($events)];

        return sprintf('%s.%s.%s.%08d', $module, $context, $event, $index);
    }

    private function buildContent(string $localeCode, int $index): string
    {
        $phrases = [
            'en' => [
                'Save changes to continue.',
                'Your request was completed successfully.',
                'Please check the highlighted fields.',
                'No records found for this filter.',
                'Session expired. Please login again.',
            ],
            'fr' => [
                'Enregistrez les modifications pour continuer.',
                'Votre demande a ete traitee avec succes.',
                'Veuillez verifier les champs en surbrillance.',
                'Aucun enregistrement trouve pour ce filtre.',
                'Session expiree. Veuillez vous reconnecter.',
            ],
            'es' => [
                'Guarde los cambios para continuar.',
                'Su solicitud se completo correctamente.',
                'Revise los campos resaltados.',
                'No se encontraron registros para este filtro.',
                'La sesion expiro. Inicie sesion nuevamente.',
            ],
            'de' => [
                'Speichern Sie die Anderungen, um fortzufahren.',
                'Ihre Anfrage wurde erfolgreich verarbeitet.',
                'Bitte prufen Sie die markierten Felder.',
                'Keine Eintrage fur diesen Filter gefunden.',
                'Sitzung abgelaufen. Bitte erneut anmelden.',
            ],
            'ar' => [
                'احفظ التغييرات للمتابعة.',
                'تم تنفيذ طلبك بنجاح.',
                'يرجى مراجعة الحقول المميزة.',
                'لا توجد نتائج لهذا الفلتر.',
                'انتهت الجلسة. يرجى تسجيل الدخول مرة اخرى.',
            ],
        ];

        $catalog = $phrases[$localeCode] ?? $phrases['en'];

        return $catalog[$index % count($catalog)];
    }
}
