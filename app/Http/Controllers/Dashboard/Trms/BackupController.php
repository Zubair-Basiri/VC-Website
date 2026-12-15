<?php

namespace App\Http\Controllers\Dashboard\Trms;

use App\Http\Controllers\Controller;
use App\Services\Trms\BackupService;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index(BackupService $service)
    {
        return view('dashboard.trms.backup.index', [
            'currentCounts' => $service->currentCounts(),
        ]);
    }

    /**
     * Stream a fresh backup straight to the browser as a download.
     * Nothing is written to the server — the JSON goes directly to the client.
     */
    public function download(BackupService $service)
    {
        $data = $service->export();
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            throw new \RuntimeException('Failed to encode backup: ' . json_last_error_msg());
        }

        $filename = 'trms-backup-' . now()->format('Ymd-His') . '.json';

        return response()->streamDownload(function () use ($json) {
            echo $json;
        }, $filename, [
            'Content-Type'  => 'application/json',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Accept an uploaded backup JSON file and restore it into the DB.
     */
    public function restore(Request $request, BackupService $service)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:102400',// 100 MB
                function ($attribute, $value, $fail) {
                    // 1) Extension check (reliable, MIME-independent)
                    if (strtolower($value->getClientOriginalExtension()) !== 'json') {
                        return $fail('The uploaded file must have a .json extension.');
                    }

                    // 2) Content check — must be valid JSON
                    $content = file_get_contents($value->getRealPath());
                    json_decode($content);

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        return $fail('The uploaded file does not contain valid JSON: ' . json_last_error_msg());
                    }
                },
            ],
            'mode' => ['required', 'in:replace,merge'],
        ]);

        $json = file_get_contents($request->file('file')->getRealPath());
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['file' => 'Invalid JSON: ' . json_last_error_msg()]);
        }

        try {
            $counts = $service->restore($data, $request->input('mode'));
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => 'Restore failed: ' . $e->getMessage()]);
        }

        $extra = $counts['skipped'] > 0 ? ", {$counts['skipped']} skipped" : '';
        $nulled = $counts['users_nulled'] > 0
            ? " ({$counts['users_nulled']} missing user references nulled)"
            : '';

        return redirect()
            ->route('dashboard.trms.backup.index')
            ->with('success', sprintf(
                'Restore complete — %d faculties, %d proposed titles, %d registrations inserted%s%s.',
                $counts['faculties'],
                $counts['proposed_titles'],
                $counts['trms_registrations'],
                $extra,
                $nulled
            ));
    }
}