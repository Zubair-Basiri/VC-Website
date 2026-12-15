<?php

namespace App\Http\Controllers\Dashboard\Trms;

use App\Http\Controllers\Controller;
use App\Services\ProposedTitles\DocxParserService;
use App\Services\ProposedTitles\ImportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProposedTitlesImportController extends Controller
{
    public function showForm(): View
    {
        return view('dashboard.trms.proposed-titles.import', [
            'report' => session('import_report'),
        ]);
    }

    public function handleUpload(Request $request, DocxParserService $parser, ImportService $importer)
    {
        $request->validate([
            'docx'      => ['required', 'file', 'mimes:docx', 'max:51200'], // 50 MB
            'dry_run'   => ['nullable', 'boolean'],
            'update'    => ['nullable', 'boolean'],
        ]);

        set_time_limit(300);

        $file = $request->file('docx');
        $path = $file->getRealPath();

        $parsed = $parser->parse($path);

        if ($parsed['stats']['faculties_found'] === 0 && $parsed['stats']['titles_found'] > 0) {
            return back()
                ->withErrors(['docx' => 'Titles found but no faculty headings detected — aborted to prevent orphan titles.'])
                ->with('import_report', [
                    'dry_run' => true,
                    'error'   => 'No faculty headings detected. Check the parser keywords.',
                ]);
        }

        $report = $importer->import($parsed, [
            'dry_run' => (bool) $request->boolean('dry_run'),
            'update'  => (bool) $request->boolean('update'),
        ]);

        return redirect()
            ->route('dashboard.trms.proposed-titles.import.form')
            ->with('import_report', $report)
            ->with('success', $report['dry_run'] ? 'Preview ready — nothing was written.' : 'Import complete.');
    }
}