<?php

namespace App\Services\ProposedTitles;

use App\Models\Faculty;
use App\Models\ProposedTitle;
use Illuminate\Support\Facades\DB;

class ImportService
{
    public const EXPECTED_FACULTIES = 33;
    public const EXPECTED_TITLES    = 6246;

    /**
     * @param array $parsed  output of DocxParserService::parse()
     * @param array $options ['dry_run' => bool, 'update' => bool]
     */
    public function import(array $parsed, array $options = []): array
    {
        $dryRun = (bool) ($options['dry_run'] ?? false);
        $update = (bool) ($options['update']  ?? false);

        $report = [
            'dry_run'    => $dryRun,
            'faculties'  => ['inserted' => 0, 'matched' => 0, 'errors' => []],
            'titles'     => ['inserted' => 0, 'skipped' => 0, 'updated' => 0, 'failed' => 0, 'errors' => []],
            'warnings'   => $parsed['warnings'] ?? [],
            'parser_errors' => array_slice($parsed['errors'] ?? [], 0, 50),
            'parser_errors_total' => count($parsed['errors'] ?? []),
        ];

        DB::beginTransaction();

        try {
            // 1. Faculties
            $existing = Faculty::all()->keyBy('name_en');
            $facultyMap = [];   // name_en => id (or null in dry run)

            foreach ($parsed['faculties'] as $f) {
                $nameEn = $f['name_en'] ?? null;
                if (! $nameEn) {
                    $report['faculties']['errors'][] = 'Missing name_en: ' . json_encode($f);
                    continue;
                }

                if (isset($existing[$nameEn])) {
                    $facultyMap[$nameEn] = $existing[$nameEn]->id;
                    $report['faculties']['matched']++;
                } else {
                    if ($dryRun) {
                        $facultyMap[$nameEn] = null;
                    } else {
                        $faculty = Faculty::create([
                            'name_en' => $nameEn,
                            'name_ps' => $f['name_ps'] ?? $nameEn,
                            'name_dr' => $f['name_dr'] ?? $nameEn,
                            'name_ar' => $f['name_ar'] ?? $nameEn,
                        ]);
                        $facultyMap[$nameEn] = $faculty->id;
                    }
                    $report['faculties']['inserted']++;
                }
            }

            // 2. Titles
            $existingCodes = ProposedTitle::pluck('id', 'title_code')->toArray();

            $toInsert = [];
            $toUpdate = [];
            $now      = now();

            foreach ($parsed['titles'] as $t) {
                $code        = $t['title_code'];
                $facultyKey  = $t['faculty_key'];

                if (! array_key_exists($facultyKey, $facultyMap)) {
                    $report['titles']['failed']++;
                    $report['titles']['errors'][] = "Title {$code}: faculty '{$facultyKey}' not found";
                    continue;
                }

                $facultyId = $facultyMap[$facultyKey];

                if (isset($existingCodes[$code])) {
                    if ($update) {
                        $toUpdate[$existingCodes[$code]] = [
                            'faculty_id' => $facultyId,
                            'title_ps'   => $t['title_ps'],
                            'title_dr'   => $t['title_dr'],
                            'title_ar'   => $t['title_ar'],
                            'title_en'   => $t['title_en'],
                            'updated_at' => $now,
                        ];
                        $report['titles']['updated']++;
                    } else {
                        $report['titles']['skipped']++;
                    }
                    continue;
                }

                $toInsert[] = [
                    'title_code' => $code,
                    'faculty_id' => $facultyId,
                    'title_ps'   => $t['title_ps'],
                    'title_dr'   => $t['title_dr'],
                    'title_ar'   => $t['title_ar'],
                    'title_en'   => $t['title_en'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (! $dryRun) {
                foreach (array_chunk($toInsert, 500) as $chunk) {
                    ProposedTitle::insert($chunk);
                }
                foreach ($toUpdate as $id => $data) {
                    ProposedTitle::where('id', $id)->update($data);
                }
            }

            $report['titles']['inserted'] = count($toInsert);

            if ($dryRun) {
                DB::rollBack();
            } else {
                DB::commit();
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        // 3. Validation against expected totals
        $report['validation'] = [
            'faculties_expected'          => self::EXPECTED_FACULTIES,
            'faculties_extracted'         => count($parsed['faculties']),
            'titles_expected'             => self::EXPECTED_TITLES,
            'titles_extracted'            => count($parsed['titles']),
            'faculties_in_db_after'       => Faculty::count(),
            'titles_in_db_after'          => ProposedTitle::count(),
        ];

        // Trim error lists for display
        $report['titles']['errors'] = array_slice($report['titles']['errors'], 0, 50);
        $report['faculties']['errors'] = array_slice($report['faculties']['errors'], 0, 50);

        return $report;
    }
}