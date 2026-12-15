<?php

namespace App\Console\Commands;

use App\Services\Trms\BackupService;
use Illuminate\Console\Command;

class TrmsRestore extends Command
{
    protected $signature = 'trms:restore
                            {file : Path to the backup JSON file}
                            {--mode=replace : replace | merge}';

    protected $description = 'Restore TRMS tables from a JSON backup';

    public function handle(BackupService $service): int
    {
        $path = $this->argument('file');
        $mode = $this->option('mode');

        if (! is_file($path)) {
            $this->error("File not found: {$path}");
            return self::FAILURE;
        }

        $json = file_get_contents($path);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('Invalid JSON: ' . json_last_error_msg());
            return self::FAILURE;
        }

        $metadata = $data['metadata'] ?? [];
        $this->info('Backup contents: ' . json_encode($metadata));
        $this->line("Restore mode: {$mode}");

        if ($mode === 'replace' &&
            ! $this->confirm('REPLACE mode will DELETE all current TRMS data first. Continue?', false)) {
            $this->warn('Aborted.');
            return self::FAILURE;
        }

        try {
            $counts = $service->restore($data, $mode);
        } catch (\Throwable $e) {
            $this->error('Restore failed: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->newLine();
        $this->info('✓ Restore complete.');
        $this->table(['Metric', 'Value'], [
            ['Faculties inserted',          $counts['faculties']],
            ['Proposed titles inserted',    $counts['proposed_titles']],
            ['Registrations inserted',      $counts['trms_registrations']],
            ['Skipped (existing rows)',     $counts['skipped']],
            ['Missing user refs nulled',    $counts['users_nulled']],
        ]);

        return self::SUCCESS;
    }
}