<?php

namespace App\Http\Controllers\Translation;

use App\Contracts\Translation\ExportTranslationsInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TranslationExportController extends Controller
{
    public function __construct(protected ExportTranslationsInterface $exportTranslations) {}

    public function exportJson(Request $request): StreamedResponse
    {
        return $this->exportTranslations->handle($request);
    }
}
