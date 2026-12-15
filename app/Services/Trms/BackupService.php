<?php

namespace App\Services\Trms;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class BackupService
{
    public const VERSION = 1;
    public const TABLES  = ['faculties', 'proposed_titles', 'trms_registrations'];

    /* ═══════════════════ Export ═══════════════════ */

    public function export(): array
    {
        $tables = [];

        foreach (self::TABLES as $table) {
            // DB::table() returns raw MySQL values (dates as "Y-m-d H:i:s",
            // no Carbon casting) — so restore can insert them back verbatim.
            $tables[$table] = DB::table($table)
                ->orderBy('id')
                ->get()
                ->map(fn ($r) => (array) $r)
                ->all();
        }

        return [
            'version'      => self::VERSION,
            'generated_at' => now()->toIso8601String(),
            'app'          => config('app.name', 'VC Research'),
            'tables'       => $tables,
            'metadata'     => [
                'faculties'          => count($tables['faculties']),
                'proposed_titles'    => count($tables['proposed_titles']),
                'trms_registrations' => count($tables['trms_registrations']),
            ],
        ];
    }

    public function exportToFile(string $path): array
    {
        $data = $this->export();
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            throw new \RuntimeException('Failed to encode backup: ' . json_last_error_msg());
        }

        file_put_contents($path, $json);

        return [
            'path'     => $path,
            'filename' => basename($path),
            'size'     => filesize($path),
            'metadata' => $data['metadata'],
        ];
    }

    /* ═══════════════════ Restore ═══════════════════ */

    /**
     * @param  array  $data  decoded backup JSON
     * @param  string $mode  'replace' | 'merge'
     * @return array{faculties:int, proposed_titles:int, trms_registrations:int, skipped:int, users_nulled:int}
     */
    public function restore(array $data, string $mode = 'replace'): array
    {
        if (! isset($data['version']) || ! isset($data['tables'])) {
            throw new \InvalidArgumentException('Invalid backup file: missing version or tables.');
        }

        if ((int) $data['version'] > self::VERSION) {
            throw new \InvalidArgumentException(
                'This backup was created with a newer version of TRMS (v' . $data['version'] . ').'
            );
        }

        if (! in_array($mode, ['replace', 'merge'], true)) {
            throw new \InvalidArgumentException('Unknown restore mode: ' . $mode);
        }

        $counts = [
            'faculties'          => 0,
            'proposed_titles'    => 0,
            'trms_registrations' => 0,
            'skipped'            => 0,
            'users_nulled'       => 0,
        ];

        // Pre-flight: which user IDs exist in the target DB?
        // trms_registrations references users via updated_by / assigned_reviewer_id.
        // If a referenced user is missing (e.g. restoring into a fresh environment),
        // null the FK instead of failing the INSERT.
        $existingUserIds = User::pluck('id')->all();

        DB::transaction(function () use ($data, $mode, &$counts, $existingUserIds) {
            if ($mode === 'replace') {
                // DELETE (not TRUNCATE) — DELETE is rollback-able inside the transaction.
                // TRUNCATE is DDL in MySQL and would force an implicit commit,
                // leaving the DB empty if a later step fails.
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
                DB::table('proposed_titles')->delete();
                DB::table('trms_registrations')->delete();
                DB::table('faculties')->delete();
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }

            /* ─────── 1. Faculties (parent table — must go first) ─────── */
            foreach ($data['tables']['faculties'] ?? [] as $row) {
                if ($mode === 'merge' && DB::table('faculties')->where('id', $row['id'])->exists()) {
                    $counts['skipped']++;
                    continue;
                }
                DB::table('faculties')->insert($row);
                $counts['faculties']++;
            }

            /* ─────── 2. Proposed titles ─────── */
            foreach ($data['tables']['proposed_titles'] ?? [] as $row) {
                if ($mode === 'merge' && DB::table('proposed_titles')->where('id', $row['id'])->exists()) {
                    $counts['skipped']++;
                    continue;
                }
                DB::table('proposed_titles')->insert($row);
                $counts['proposed_titles']++;
            }

            /* ─────── 3. TRMS registrations ─────── */
            foreach ($data['tables']['trms_registrations'] ?? [] as $row) {
                if ($mode === 'merge' && DB::table('trms_registrations')->where('id', $row['id'])->exists()) {
                    $counts['skipped']++;
                    continue;
                }

                // Null out missing user references so FK insert succeeds
                foreach (['updated_by', 'assigned_reviewer_id'] as $col) {
                    if (! empty($row[$col]) && ! in_array($row[$col], $existingUserIds, true)) {
                        $row[$col] = null;
                        $counts['users_nulled']++;
                    }
                }

                DB::table('trms_registrations')->insert($row);
                $counts['trms_registrations']++;
            }
        });

        // After commit — reset AUTO_INCREMENT (DDL, outside transaction is fine).
        foreach (self::TABLES as $table) {
            $max = (int) (DB::table($table)->max('id') ?? 0);
            DB::statement("ALTER TABLE `{$table}` AUTO_INCREMENT = " . ($max + 1));
        }

        return $counts;
    }

    /* ═══════════════════ Helpers ═══════════════════ */

    public function listBackups(string $dir): array
    {
        if (! is_dir($dir)) {
            return [];
        }

        $files   = glob($dir . '/trms-backup-*.json') ?: [];
        $backups = [];

        foreach ($files as $file) {
            $size = filesize($file);
            $backups[] = [
                'filename'   => basename($file),
                'size'       => $size,
                'size_human' => $this->formatBytes($size),
                'created_at' => date('Y-m-d H:i:s', filemtime($file)),
                'path'       => $file,
            ];
        }

        usort($backups, fn ($a, $b) => strcmp($b['filename'], $a['filename']));

        return $backups;
    }

    public function currentCounts(): array
    {
        return [
            'faculties'          => DB::table('faculties')->count(),
            'proposed_titles'    => DB::table('proposed_titles')->count(),
            'trms_registrations' => DB::table('trms_registrations')->count(),
        ];
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
}