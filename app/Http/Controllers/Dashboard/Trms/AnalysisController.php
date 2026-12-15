<?php

namespace App\Http\Controllers\Dashboard\Trms;

use App\Http\Controllers\Controller;
use App\Models\TrmsRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalysisController extends Controller
{
    public function province(): View
    {
        $rows = TrmsRegistration::query()
            ->select('province', DB::raw('COUNT(*) as registrations'))
            ->groupBy('province')
            ->orderByDesc('registrations')
            ->get()
            ->map(function ($r) {
                $r->name = __('trms.opt.provinces.' . $r->province);
                return $r;
            });

        $chartLabels = $rows->take(10)->pluck('name')->toArray();
        $chartData   = $rows->take(10)->pluck('registrations')->toArray();

        return view('dashboard.trms.analysis.province', compact('rows', 'chartLabels', 'chartData'));
    }

    public function academic(): View
    {
        $ranks = TrmsRegistration::query()
            ->select('academic_rank as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('academic_rank')
            ->orderByDesc('registrations')
            ->get()
            ->map(function ($r) {
                $r->name = __('trms.opt.ranks.' . $r->code);
                return $r;
            });

        $quals = TrmsRegistration::query()
            ->select('qualification as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('qualification')
            ->orderByDesc('registrations')
            ->get()
            ->map(function ($r) {
                $r->name = __('trms.opt.qualifications.' . $r->code);
                return $r;
            });

        return view('dashboard.trms.analysis.academic', compact('ranks', 'quals'));
    }

    public function institutional(): View
    {
        $categories = TrmsRegistration::query()
            ->select('institution_category as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('institution_category')
            ->orderByDesc('registrations')
            ->get()
            ->map(function ($r) {
                $r->name = __('trms.opt.institution_categories.' . $r->code);
                return $r;
            });

        $ownership = TrmsRegistration::query()
            ->select('institution_ownership as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('institution_ownership')
            ->orderByDesc('registrations')
            ->get()
            ->map(function ($r) {
                $r->name = __('trms.opt.ownership.' . $r->code);
                return $r;
            });

        return view('dashboard.trms.analysis.institutional', compact('categories', 'ownership'));
    }

    public function thematic(): View
    {
        $themes = TrmsRegistration::query()
            ->select('theme as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy('theme')
            ->orderByDesc('registrations')
            ->get()
            ->map(function ($r) {
                $r->name = __('trms.opt.themes.' . $r->code);
                return $r;
            });

        $maqasid = [
            'DIN'  => TrmsRegistration::where('maqasid_din', true)->count(),
            'NAFS' => TrmsRegistration::where('maqasid_nafs', true)->count(),
            'AQL'  => TrmsRegistration::where('maqasid_aql', true)->count(),
            'NASL' => TrmsRegistration::where('maqasid_nasl', true)->count(),
            'MAL'  => TrmsRegistration::where('maqasid_mal', true)->count(),
        ];

        return view('dashboard.trms.analysis.thematic', compact('themes', 'maqasid'));
    }
}