<?php

namespace FlussiH\Validator\Http\Controllers;

use FlussiH\Validator\FlussiHValidator;
use FlussiH\Validator\Reports\XlsxReportExporter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller;

final class FlussiHController extends Controller
{
    public function brandLogo()
    {
        return response()->file(
            dirname(__DIR__, 3).'/resources/assets/software-engine-logo.webp',
            [
                'Content-Type' => 'image/webp',
                'Cache-Control' => 'public, max-age=604800',
            ]
        );
    }

    public function brandIcon()
    {
        return response()->file(
            dirname(__DIR__, 3).'/resources/assets/software-engine-icon.png',
            [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'public, max-age=604800',
            ]
        );
    }

    public function index()
    {
        $silenoLayout = 'template.page_sidebar_home';
        $layout = config('flussi-h.web.layout')
            ?: (view()->exists($silenoLayout) ? $silenoLayout : 'flussi-h-validator::layouts.standalone');
        $embedded = config('flussi-h.web.embedded');

        return view('flussi-h-validator::upload', [
            'layout' => $layout,
            'embedded' => $embedded === null ? $layout === $silenoLayout : (bool) $embedded,
        ]);
    }

    public function validateFiles(Request $request, FlussiHValidator $validator, XlsxReportExporter $exporter)
    {
        $max = (int) config('flussi-h.web.max_upload_kb', 51200);
        $validated = $request->validate([
            'h1' => ['bail', 'required', 'file', 'max:'.$max, $this->textFileRule('h1')],
            'h2' => ['bail', 'required', 'file', 'max:'.$max, $this->textFileRule('h2')],
        ], [
            'h1.required' => 'Seleziona il file H1 / ANA.',
            'h2.required' => 'Seleziona il file H2 / SAN.',
            'h1.file' => 'Il file H1 caricato non è valido.',
            'h2.file' => 'Il file H2 caricato non è valido.',
            'h1.max' => 'Il file H1 supera la dimensione massima consentita.',
            'h2.max' => 'Il file H2 supera la dimensione massima consentita.',
        ]);

        $h1 = $validated['h1'];
        $h2 = $validated['h2'];
        $result = $validator->validate($h1->getRealPath(), $h2->getRealPath());
        $report = $exporter->export(
            $result,
            $h1->getClientOriginalName(),
            $h2->getClientOriginalName(),
            $request->has('include_warnings')
        );
        $filename = 'report-errori-flusso-h-'.date('Ymd-His').'.xlsx';

        return response()->download(
            $report,
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                // Il riepilogo usa tutti i risultati, anche se il report esclude gli avvertimenti.
                'X-Flussi-H-Errors' => (string) $result->errorCount(),
                'X-Flussi-H-Warnings' => (string) $result->warningCount(),
                // ALL copre sia record mancanti sia campi diversi in record abbinati.
                // Solo i primi (senza campo specifico) suggeriscono una coppia errata;
                // gli altri restano errori gravi da correggere nel dettaglio.
                'X-Flussi-H-Pair-Errors' => (string) count(array_filter($result->issues(), static function ($issue): bool {
                    return $issue->code === 'ALL' && $issue->field === null;
                })),
            ],
        )->deleteFileAfterSend(true);
    }

    /**
     * Il filtro accept del browser non protegge trascinamenti e richieste dirette.
     * Controlla estensione e contenuto prima di leggere i record o creare il report:
     * anche uno ZIP rinominato .h1, .h2 o .txt deve essere rifiutato dal server.
     */
    private function textFileRule(string $extension): \Closure
    {
        return static function (string $attribute, UploadedFile $file, \Closure $fail) use ($extension): void {
            $message = 'Seleziona un file di testo .'.$extension."\nGli archivi ZIP non sono ammessi.";
            if (! in_array(strtolower($file->getClientOriginalExtension()), [$extension, 'txt'], true)) {
                $fail($message);
                return;
            }

            $handle = @fopen($file->getRealPath(), 'rb');
            if ($handle === false) {
                $fail($message);
                return;
            }
            try {
                // Legge a blocchi per non caricare tutto il file in memoria.
                // I controlli binari intercettano anche le firme ZIP; tab e fine
                // riga restano ammessi, così come i caratteri accentati del testo.
                while (! feof($handle)) {
                    $chunk = fread($handle, 8192);
                    if ($chunk === false || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $chunk) === 1) {
                        $fail($message);
                        return;
                    }
                }
            } finally {
                fclose($handle);
            }
        };
    }
}
