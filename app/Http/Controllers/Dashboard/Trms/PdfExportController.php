<?php

namespace App\Http\Controllers\Dashboard\Trms;

use App\Http\Controllers\Controller;
use App\Models\TrmsRegistration;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class PdfExportController extends Controller
{
    private const LANGS = ['en', 'ps', 'fa', 'ar'];

    public function province(string $lang = 'en')
    {
        $lang = $this->resolveLang($lang);
        $rows = TrmsRegistration::query()
            ->select('province', DB::raw('COUNT(*) as registrations'))
            ->groupBy('province')
            ->orderByDesc('registrations')
            ->get()
            ->map(fn ($r) => [
                'label' => __('trms.opt.provinces.' . $r->province, [], $lang),
                'value' => $r->registrations,
            ]);

        $top = $rows->take(10);
        $top6 = $rows->take(6);
        $rest = $rows->slice(6)->sum('value');
        
        $shareLabels = $top6->pluck('label')->toArray();
        $shareValues = $top6->pluck('value')->toArray();
        if ($rest > 0) {
            $shareLabels[] = __('trms.analysis.other', [], $lang);
            $shareValues[] = $rest;
        }

        return $this->renderPdf('province', $lang, [
            'title' => __('trms.analysis.province.title', [], $lang),
            'rows'  => $rows,
            'chart1' => $this->fetchChartPng('bar', $top->pluck('label')->toArray(), $top->pluck('value')->toArray(), ['indexAxis' => 'y']),
            'chart2' => $this->fetchChartPng('doughnut', $shareLabels, $shareValues),
        ], 'province-analysis');
    }

    public function academic(string $lang = 'en')
    {
        $lang = $this->resolveLang($lang);
        $ranks = TrmsRegistration::query()
            ->select('academic_rank as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('academic_rank')->orderByDesc('registrations')->get()
            ->map(fn ($r) => ['label' => __('trms.opt.ranks.' . $r->code, [], $lang), 'value' => $r->registrations]);
            
        $quals = TrmsRegistration::query()
            ->select('qualification as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('qualification')->orderByDesc('registrations')->get()
            ->map(fn ($r) => ['label' => __('trms.opt.qualifications.' . $r->code, [], $lang), 'value' => $r->registrations]);

        return $this->renderPdf('academic', $lang, [
            'title' => __('trms.analysis.academic.title', [], $lang),
            'ranks' => $ranks,
            'quals' => $quals,
            'chart1' => $this->fetchChartPng('bar', $ranks->pluck('label')->toArray(), $ranks->pluck('value')->toArray(), ['indexAxis' => 'y']),
            'chart2' => $this->fetchChartPng('doughnut', $quals->pluck('label')->toArray(), $quals->pluck('value')->toArray()),
        ], 'academic-analysis');
    }

    public function institutional(string $lang = 'en')
    {
        $lang = $this->resolveLang($lang);
        $cats = TrmsRegistration::query()
            ->select('institution_category as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('institution_category')->orderByDesc('registrations')->get()
            ->map(fn ($r) => ['label' => __('trms.opt.institution_categories.' . $r->code, [], $lang), 'value' => $r->registrations]);
            
        $owns = TrmsRegistration::query()
            ->select('institution_ownership as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('institution_ownership')->orderByDesc('registrations')->get()
            ->map(fn ($r) => ['label' => __('trms.opt.ownership.' . $r->code, [], $lang), 'value' => $r->registrations]);

        return $this->renderPdf('institutional', $lang, [
            'title' => __('trms.analysis.institutional.title', [], $lang),
            'categories' => $cats,
            'ownership' => $owns,
            'chart1' => $this->fetchChartPng('doughnut', $cats->pluck('label')->toArray(), $cats->pluck('value')->toArray()),
            'chart2' => $this->fetchChartPng('bar', $owns->pluck('label')->toArray(), $owns->pluck('value')->toArray(), ['indexAxis' => 'y']),
        ], 'institutional-analysis');
    }

    public function thematic(string $lang = 'en')
    {
        $lang = $this->resolveLang($lang);
        $themes = TrmsRegistration::query()
            ->select('theme as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('theme')->orderByDesc('registrations')->get()
            ->map(fn ($r) => ['label' => __('trms.opt.themes.' . $r->code, [], $lang), 'value' => $r->registrations]);

        $maqasidLabels = [
            __('trms.opt.maqasid.DIN', [], $lang), __('trms.opt.maqasid.NAFS', [], $lang),
            __('trms.opt.maqasid.AQL', [], $lang), __('trms.opt.maqasid.NASL', [], $lang), __('trms.opt.maqasid.MAL', [], $lang),
        ];
        $maqasidValues = [
            TrmsRegistration::where('maqasid_din', true)->count(),
            TrmsRegistration::where('maqasid_nafs', true)->count(),
            TrmsRegistration::where('maqasid_aql', true)->count(),
            TrmsRegistration::where('maqasid_nasl', true)->count(),
            TrmsRegistration::where('maqasid_mal', true)->count(),
        ];

        return $this->renderPdf('thematic', $lang, [
            'title' => __('trms.analysis.thematic.title', [], $lang),
            'themes' => $themes,
            'chart1' => $this->fetchChartPng('bar', $themes->pluck('label')->toArray(), $themes->pluck('value')->toArray(), ['indexAxis' => 'y']),
            'chart2' => $this->fetchChartPng('radar', $maqasidLabels, $maqasidValues),
        ], 'thematic-analysis');
    }

    // Helper methods

    private function resolveLang(string $lang): string
    {
        return in_array($lang, self::LANGS, true) ? $lang : 'en';
    }

    private function renderPdf(string $view, string $lang, array $data, string $filename)
    {
        $isRtl = in_array($lang, ['ps', 'fa', 'ar'], true);
        $dates = $this->formatDates($lang);

        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $fontPath = storage_path('fonts/bahijtitr.ttf'); 
        
        if (file_exists($fontPath)) {
            $fontDirs[] = storage_path('fonts');
            $fontData['bahijtitr'] = [
                'R' => 'bahijtitr.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ];
        }

        $mpdf = new Mpdf([
            'mode'              => 'utf-8',
            'format'            => 'A4-L',
            'default_font'      => 'xbriyaz',
            'autoScriptToLang'  => true,
            'autoLangToFont'    => false,
            'margin_left'       => 15,
            'margin_right'      => 15,
            'margin_top'        => 15,
            'margin_bottom'     => 15,
            'margin_header'     => 0,
            'margin_footer'     => 0,
            'tempDir'           => storage_path('app/mpdf'),
            'fontDir'           => $fontDirs,
            'fontdata'          => $fontData,
        ]);

        if ($isRtl) {
            $mpdf->SetDirectionality('rtl');
        }

        if (file_exists($fontPath)) {
            $mpdf->SetFont('bahijtitr');
        }

        $body = view('dashboard.trms.pdf.' . $view, array_merge($data, compact('lang', 'isRtl', 'dates')))->render();

        $mpdf->WriteHTML($body);

        return response($mpdf->Output($filename . '.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '-' . now()->format('Ymd') . '.pdf"');
    }

    private function formatDates(string $lang): array
    {
        $now = time();
        $shamsi = '—';
        $qamari = '—';

        if (class_exists(\IntlCalendar::class)) {
            try {
                $cal = \IntlCalendar::createInstance('Asia/Kabul', 'fa_IR@calendar=persian');
                $cal->setTime($now * 1000);
                $shamsi = \IntlDateFormatter::formatObject($cal, 'yyyy/M/d', 'fa_IR');
            } catch (\Throwable) {}

            try {
                $cal = \IntlCalendar::createInstance('Asia/Kabul', 'ar_SA@calendar=islamic');
                $cal->setTime($now * 1000);
                $qamari = \IntlDateFormatter::formatObject($cal, 'yyyy/M/d', 'ar_SA');
            } catch (\Throwable) {}
        }

        return [
            'shamsi'    => $shamsi,
            'qamari'    => $qamari,
            'gregorian' => date('Y/m/d', $now),
        ];
    }

    private function fetchChartPng(string $type, array $labels, array $data, array $options = []): ?string
    {
        if (empty($labels) || array_sum($data) === 0) return null;

        $config = [
            'type' => $type,
            'data' => [
                'labels'   => $labels,
                'datasets' => [[
                    'data'            => $data,
                    'backgroundColor' => ['#0b5d4b', '#c19a2b', '#2a7d68', '#d4b155', '#4a9a86', '#a8841f', '#1a6d5b', '#e0c778', '#3b8a76', '#b89940'],
                    'borderColor'     => $type === 'bar' ? '#0b5d4b' : '#ffffff',
                    'borderWidth'     => $type === 'doughnut' ? 2 : 0,
                    'borderRadius'    => $type === 'bar' ? 6 : 0,
                ]],
            ],
            'options' => array_merge([
                'plugins' => [
                    'legend' => ['display' => in_array($type, ['doughnut', 'radar']), 'position' => 'bottom'],
                    'datalabels' => ['display' => false]
                ],
                'scales' => $type === 'bar' ? [
                    (isset($options['indexAxis']) && $options['indexAxis'] === 'y' ? 'x' : 'y') => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]
                ] : (object)[]
            ], $options),
        ];

        $url = 'https://quickchart.io/chart?w=600&h=280&bkg=white&c=' . urlencode(json_encode($config));

        try {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_USERAGENT      => 'TRMS/1.0',
            ]);
            $png = curl_exec($ch);
            $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return ($http === 200 && $png) ? 'data:image/png;base64,' . base64_encode($png) : null;
        } catch (\Throwable $e) {
            \Log::warning('QuickChart error: ' . $e->getMessage());
            return null;
        }
    }
}