<?php

namespace App\Services\ProposedTitles;

use PhpOffice\PhpWord\Element\Cell;
use PhpOffice\PhpWord\Element\LineBreak;
use PhpOffice\PhpWord\Element\ListItem;
use PhpOffice\PhpWord\Element\Row;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\Text;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\Element\Title;
use PhpOffice\PhpWord\IOFactory;

class DocxParserService
{
    private array $faculties = [];
    private array $titles    = [];
    private array $errors    = [];
    private array $warnings  = [];
    private ?string $currentFacultyKey = null;
    private ?array $pendingFaculty = null;
    private array $config;
    private array $elementCounts = [];

    public function __construct(array $config = [])
    {
        $this->config = array_merge([
            'title_code_pattern' => '/^[A-Z]{2,6}(?:-[A-Z]{2,6})*-\d{1,6}$/',
            'faculty_keywords'   => ['Faculty of', 'faculty of', 'پوهنځی', 'پوهنځي', 'كلية', 'الكلية', 'فاکولته'],
            'header_tokens'      => ['ID', 'Code', 'Title', 'پښتو', 'دری', 'العربية', 'English', 'Pashto', 'Dari', 'Arabic'],
        ], $config);
    }

    public function getElementCounts(): array
    {
        return $this->elementCounts;
    }

    public function getFacultyKeywords(): array
    {
        return $this->config['faculty_keywords'];
    }

    public function parse(string $path): array
    {
        ini_set('memory_limit', '1024M');

        $phpWord = IOFactory::load($path);

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $this->processElement($element);
            }
        }

        $this->commitPendingFaculty();

        return [
            'faculties' => array_values($this->faculties),
            'titles'    => $this->titles,
            'errors'    => $this->errors,
            'warnings'  => $this->warnings,
            'stats'     => [
                'faculties_found' => count($this->faculties),
                'titles_found'    => count($this->titles),
                'errors_count'    => count($this->errors),
                'warnings_count'  => count($this->warnings),
            ],
        ];
    }

    // Element dispatch 

    private function processElement($element): void
    {
        $short = (new \ReflectionClass($element))->getShortName();
        $this->elementCounts[$short] = ($this->elementCounts[$short] ?? 0) + 1;

        if ($element instanceof Table) {
            $this->processTable($element);
        } elseif ($element instanceof Title) {
            $this->processText((string) $element->getText());
        } elseif ($element instanceof TextRun) {
            $this->processText($this->extractTextRun($element));
        } elseif ($element instanceof Text) {
            $this->processText((string) $element->getText());
        } elseif ($element instanceof ListItem) {
            $this->processText($this->listItemText($element));
        }
    }

    private function processText(string $text): void
    {
        $text = trim($text);
        if ($text === '') {
            return;
        }

        if (str_contains($text, "\n")) {
            foreach (explode("\n", $text) as $line) {
                $line = trim($line);
                if ($line !== '') {
                    $this->processText($line);
                }
            }
            return;
        }

        $clean = trim(preg_replace('/^#{1,6}\s+/', '', $text));

        if ($this->looksLikeHeaderRow([$clean])) {
            return;
        }

        // 1) Attach language line to pending faculty
        if ($this->pendingFaculty !== null && empty($this->pendingFaculty['ps'])) {
            if ($this->looksLikeLanguageLine($clean)) {
                $this->attachLanguagesToFaculty($clean);
                return;
            }
        }

        // 2) Numbered classification heading (01 Sharia, 02 Economics, ...)
        if ($this->isClassificationHeading($clean)) {
            $this->commitPendingFaculty();
            $this->pendingFaculty = ['en' => $this->extractEnglishName($clean)];
            return;
        }

        // 3) Fallback keyword-based faculty
        if ($this->pendingFaculty === null && $this->looksLikeFaculty($clean)) {
            $this->registerFaculty($clean);
        }
    }

    private function processTable(Table $table): void
    {
        $rowIndex = 0;
        foreach ($table->getRows() as $row) {
            $cells = $this->rowCells($row);
            $rowIndex++;
            if ($rowIndex === 1 && $this->looksLikeHeaderRow($cells)) {
                continue;
            }
            $this->processRow($cells);
        }
    }

    private function processRow(array $cells): void
    {
        $codeIndex = null;
        foreach ($cells as $i => $cell) {
            if (preg_match($this->config['title_code_pattern'], $cell)) {
                $codeIndex = $i;
                break;
            }
        }

        if ($codeIndex !== null) {
            $this->processTitleRow($cells, $codeIndex);
            return;
        }

        $joined = implode(' ', array_filter($cells));
        if ($this->looksLikeFaculty($joined)) {
            $this->registerFacultyRow($cells);
        }
    }

    private function processTitleRow(array $cells, int $codeIndex): void
    {
        $this->commitPendingFaculty();

        $code = $cells[$codeIndex];
        $langCells = [];
        foreach ($cells as $i => $c) {
            if ($i !== $codeIndex) $langCells[] = $c;
        }

        if (count($langCells) < 4) {
            $this->errors[] = ['type' => 'missing_languages', 'title_code' => $code,
                'message' => 'Expected 4 language cells, found ' . count($langCells)];
            return;
        }

        $title = [
            'title_code'  => $code,
            'faculty_key' => $this->currentFacultyKey,
            'title_ps'    => $langCells[0],
            'title_dr'    => $langCells[1],
            'title_ar'    => $langCells[2],
            'title_en'    => $langCells[3],
        ];

        foreach (['title_ps', 'title_dr', 'title_ar', 'title_en'] as $lang) {
            if ($title[$lang] === '') {
                $this->errors[] = ['type' => 'empty_language', 'title_code' => $code,
                    'language' => $lang, 'message' => "Missing {$lang}"];
                return;
            }
        }

        if ($this->currentFacultyKey === null) {
            $this->errors[] = ['type' => 'no_faculty', 'title_code' => $code,
                'message' => 'No faculty heading was seen before this title.'];
            return;
        }

        $this->titles[] = $title;
    }

    // Classification heading

    private function isClassificationHeading(string $text): bool
    {
        if (str_contains($text, '/') || str_contains($text, '|') || str_contains($text, '·')) {
            return false;
        }
        if (! preg_match('/^\d{1,2}\s+\S+/', $text)) {
            return false;
        }
        if (preg_match('/\d[\d,]*\s+(proposed|titles)/i', $text)) {
            return false;
        }
        if (mb_strlen($text) > 80) {
            return false;
        }
        return true;
    }

    private function extractEnglishName(string $text): string
    {
        if (str_contains($text, '|')) {
            $text = explode('|', $text)[0];
        }
        $text = preg_replace('/^\d{1,2}\s+/', '', trim($text));
        if (preg_match('/^([A-Za-z].*?)(?=[\x{0600}-\x{06FF}]|$)/u', $text, $m)) {
            $text = $m[1];
        }
        return rtrim(trim($text), ".,;:!?()[]{}—–-");
    }

    private function looksLikeLanguageLine(string $text): bool
    {
        $sep = str_contains($text, '|') ? '|' : (str_contains($text, "\t") ? "\t" : null);
        if ($sep === null) return false;

        $parts = array_filter(array_map('trim', explode($sep, $text)), fn ($p) => $p !== '');
        if (count($parts) < 2) return false;

        $arabicCount = 0;
        foreach ($parts as $p) {
            if (preg_match('/[\x{0600}-\x{06FF}]/u', $p)) $arabicCount++;
        }
        return $arabicCount >= 2;
    }

    private function attachLanguagesToFaculty(string $text): void
    {
        if ($this->pendingFaculty === null) return;

        $parts = array_values(array_filter(
            array_map('trim', explode('|', $text)),
            fn ($p) => $p !== ''
        ));

        $this->pendingFaculty['ps'] = $parts[0] ?? null;
        $this->pendingFaculty['dr'] = $parts[1] ?? $parts[0] ?? null;
        $this->pendingFaculty['ar'] = $parts[2] ?? $parts[1] ?? $parts[0] ?? null;
    }

    private function commitPendingFaculty(): void
    {
        if ($this->pendingFaculty === null) return;

        $en = $this->pendingFaculty['en'] ?? null;
        if (! $en) {
            $this->pendingFaculty = null;
            return;
        }

        if (! isset($this->faculties[$en])) {
            $this->faculties[$en] = [
                'name_en' => $en,
                'name_ps' => $this->pendingFaculty['ps'] ?? $en,
                'name_dr' => $this->pendingFaculty['dr'] ?? $en,
                'name_ar' => $this->pendingFaculty['ar'] ?? $en,
                'key'     => $en,
            ];
        }

        $this->currentFacultyKey = $en;
        $this->pendingFaculty = null;
    }

    // Fallback keyword-based faculty

    private function looksLikeFaculty(string $text): bool
    {
        $toc = ['لړلیک', 'فهرست', 'فهرس', 'Index', 'Table of Contents', 'Contents'];
        foreach ($toc as $m) {
            if (mb_stripos($text, $m) !== false) return false;
        }
        foreach ($this->config['faculty_keywords'] as $kw) {
            if (mb_stripos($text, $kw) !== false) return true;
        }
        return false;
    }

    private function looksLikeHeaderRow(array $cells): bool
    {
        $joined = implode(' ', $cells);
        foreach ($cells as $c) {
            if (preg_match($this->config['title_code_pattern'], $c)) return false;
        }
        $hits = 0;
        foreach ($this->config['header_tokens'] as $tok) {
            if (mb_stripos($joined, $tok) !== false) $hits++;
        }
        return $hits >= 2;
    }

    private function registerFaculty(string $text): void
    {
        $this->registerFacultyRow($this->splitLanguages($text));
    }

    private function registerFacultyRow(array $segments): void
    {
        $segments = array_values(array_filter(array_map('trim', $segments), fn ($s) => $s !== ''));
        if (empty($segments)) return;

        [$nameEn, $namePs, $nameDr, $nameAr] = $this->classifyFacultySegments($segments);
        if ($nameEn === null) {
            $this->warnings[] = 'Faculty heading without English segment: ' . implode(' | ', $segments);
            $nameEn = $segments[0];
        }

        if (! isset($this->faculties[$nameEn])) {
            $this->faculties[$nameEn] = [
                'name_en' => $nameEn,
                'name_ps' => $namePs ?? $nameEn,
                'name_dr' => $nameDr ?? $nameEn,
                'name_ar' => $nameAr ?? $nameEn,
                'key'     => $nameEn,
            ];
        }
        $this->currentFacultyKey = $nameEn;
    }

    private function classifyFacultySegments(array $segments): array
    {
        $latin  = null;
        $arabic = [];
        foreach ($segments as $seg) {
            if (preg_match('/[A-Za-z]/', $seg)) $latin ??= $seg;
            else $arabic[] = $seg;
        }
        return [$latin, $arabic[0] ?? null, $arabic[1] ?? $arabic[0] ?? null, $arabic[2] ?? $arabic[0] ?? null];
    }

    private function splitLanguages(string $text): array
    {
        foreach (['|', ' / ', '/', "\t", ' — ', ' – '] as $sep) {
            if (str_contains($text, $sep)) {
                $parts = array_map('trim', explode($sep, $text));
                if (count($parts) >= 2) return $parts;
            }
        }
        return [$text];
    }

    // Element to text

    private function extractTextRun(TextRun $run): string
    {
        $text = '';
        foreach ($run->getElements() as $el) {
            if ($el instanceof Text) $text .= $el->getText();
            elseif ($el instanceof LineBreak) $text .= "\n";
        }
        return trim($text);
    }

    private function listItemText(ListItem $item): string
    {
        $text = '';
        foreach ($item->getElements() as $el) {
            if ($el instanceof Text) $text .= $el->getText();
            elseif ($el instanceof TextRun) {
                foreach ($el->getElements() as $inner) {
                    if ($inner instanceof Text) $text .= $inner->getText();
                }
            }
        }
        return trim($text);
    }

    private function rowCells(Row $row): array
    {
        $out = [];
        foreach ($row->getCells() as $cell) {
            $out[] = $this->cellText($cell);
        }
        return $out;
    }

    private function cellText(Cell $cell): string
    {
        $text = '';
        foreach ($cell->getElements() as $el) {
            if ($el instanceof Text) $text .= $el->getText();
            elseif ($el instanceof TextRun) {
                foreach ($el->getElements() as $inner) {
                    if ($inner instanceof Text) $text .= $inner->getText();
                    elseif ($inner instanceof LineBreak) $text .= "\n";
                }
            } elseif ($el instanceof LineBreak) $text .= "\n";
        }
        return trim($text);
    }
}