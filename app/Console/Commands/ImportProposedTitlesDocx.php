<?php

namespace App\Console\Commands;

use App\Services\ProposedTitles\DocxParserService;
use App\Services\ProposedTitles\ImportService;
use Illuminate\Console\Command;

class ImportProposedTitlesDocx extends Command
{
    protected $signature = 'trms:import-docx
                            {file : Absolute path to the .docx file}
                            {--dry-run : Parse and preview without writing to DB}
                            {--update : Update existing titles when title_code matches}';

    protected $description = 'Import proposed research titles from a Word document (.docx)';

    public function handle(DocxParserService $parser, ImportService $importer): int
    {
        $path = $this->argument('file');

        if (! is_file($path)) {
            $this->error("File not found: {$path}");
            return self::FAILURE;
        }

        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'docx') {
            $this->error('Only .docx files are supported.');
            return self::FAILURE;
        }

        $this->info('Parsing document…');
        $parsed = $parser->parse($path);

        $this->table(['Parsed', 'Count'], [
            ['Faculties',    $parsed['stats']['faculties_found']],
            ['Titles',       $parsed['stats']['titles_found']],
            ['Parser errors', $parsed['stats']['errors_count']],
            ['Parser warnings', $parsed['stats']['warnings_count']],
        ]);

        $counts = $parser->getElementCounts();
        ksort($counts);
        $this->table(['Element Type', 'Count'], collect($counts)
            ->map(fn ($c, $t) => [$t, $c])->values()->all());

        $titlesFound    = $parsed['stats']['titles_found'];
        $facultiesFound = $parsed['stats']['faculties_found'];

        if ($titlesFound > 100 && $facultiesFound < 20) {
            $this->error("Safety abort: {$titlesFound} titles found but only {$facultiesFound} faculties detected. Refusing to run — titles would be orphaned.");
            $this->line('Expected ~33 faculties. Check the parser pattern — do NOT run without --dry-run until this is fixed.');
            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $update = (bool) $this->option('update');

        $this->info($dryRun ? 'Dry run — nothing will be written.' : 'Importing into database…');

        $report = $importer->import($parsed, ['dry_run' => $dryRun, 'update' => $update]);

        $this->newLine();
        $this->info('═══ Import Report ═══');

        $this->table(['Section', 'Metric', 'Value'], [
            ['Faculties', 'Inserted', $report['faculties']['inserted']],
            ['Faculties', 'Matched',  $report['faculties']['matched']],
            ['Faculties', 'Errors',   count($report['faculties']['errors'])],
            ['Titles', 'Inserted', $report['titles']['inserted']],
            ['Titles', 'Skipped',  $report['titles']['skipped']],
            ['Titles', 'Updated',  $report['titles']['updated']],
            ['Titles', 'Failed',   $report['titles']['failed']],
        ]);

        $v = $report['validation'];
        $this->newLine();
        $this->info('═══ Validation vs Expected Totals ═══');
        $this->table(['Metric', 'Expected', 'Extracted', 'In DB After'], [
            ['Faculties', $v['faculties_expected'], $v['faculties_extracted'], $v['faculties_in_db_after']],
            ['Titles',    $v['titles_expected'],    $v['titles_extracted'],    $v['titles_in_db_after']],
        ]);

        if ($v['faculties_extracted'] !== $v['faculties_expected']) {
            $this->warn("⚠ Faculty count mismatch: expected {$v['faculties_expected']}, extracted {$v['faculties_extracted']}");
        }
        if ($v['titles_extracted'] !== $v['titles_expected']) {
            $this->warn("⚠ Title count mismatch: expected {$v['titles_expected']}, extracted {$v['titles_extracted']}");
        }

        if ($report['parser_errors_total'] > 0) {
            $this->newLine();
            $this->warn('First 10 parser errors:');
            foreach (array_slice($report['parser_errors'], 0, 10) as $err) {
                $this->line('  • ' . ($err['message'] ?? json_encode($err)) . (isset($err['title_code']) ? " [{$err['title_code']}]" : ''));
            }
        }

        if (! empty($report['warnings'])) {
            $this->newLine();
            $this->warn('Warnings:');
            foreach (array_slice($report['warnings'], 0, 10) as $w) {
                $this->line('  • ' . $w);
            }
        }

        $this->newLine();
        $this->info($dryRun ? '✓ Dry run complete (no data written).' : '✓ Import complete.');
        return self::SUCCESS;
    }
}