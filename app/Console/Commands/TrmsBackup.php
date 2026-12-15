<?php

namespace App\Console\Commands;

use App\Services\Trms\BackupService;
use Illuminate\Console\Command;

class TrmsBackup extends Command
{
    protected $signature = 'trms:backup
                            {--output= : Custom path for the backup file}
                            {--json : Print result as JSON}';

    protected $description = 'Create a JSON backup of TRMS tables (faculties, proposed_titles, trms_registrations)';

    public function handle(BackupService $service): int
    {
        $dir = storage_path('app/trms-backups');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $this->option('output')
            ?: $dir . '/trms-backup-' . now()->format('Ymd-His') . '.json';

        try {
            $result = $service->exportToFile($path);
        } catch (\Throwable $e) {
            $this->error('Backup failed: ' . $e->getMessage());
            return self::FAILURE;
        }

        if ($this->option('json')) {
            $this->line(json_encode($result, JSON_PRETTY_PRINT));
            return self::SUCCESS;
        }

        $this->info('✓ Backup created: ' . $result['path']);
        $this->table(['Metric', 'Count'], [
            ['Faculties',          $result['metadata']['faculties']],
            ['Proposed titles',    $result['metadata']['proposed_titles']],
            ['TRMS registrations', $result['metadata']['trms_registrations']],
            ['File size',          number_format($result['size'] / 1024, 1) . ' KB'],
        ]);

        return self::SUCCESS;
    }
}