<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\TrmsRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Str;

class TrmsController extends Controller
{
    public function home(): View
    {
        $kpis = [
            ['key' => 'registered',   'value' => TrmsRegistration::count(), 'tone' => 'green'],
            ['key' => 'approved',     'value' => TrmsRegistration::where('review_status', 'Approved')->count(), 'tone' => 'gold'],
            ['key' => 'under_review', 'value' => TrmsRegistration::whereIn('review_status', ['Submitted','Under Initial Screening','Under Technical Review'])->count(), 'tone' => 'green'],
            ['key' => 'manuscripts',  'value' => TrmsRegistration::whereNotNull('manuscript_received_date')->count(), 'tone' => 'gold'],
            ['key' => 'provinces',    'value' => TrmsRegistration::distinct('province')->count('province'), 'tone' => 'green'],
            ['key' => 'institutions', 'value' => TrmsRegistration::distinct('institution_name')->count('institution_name'), 'tone' => 'gold'],
        ];

        $recent = TrmsRegistration::latest()->limit(5)->get()->map(fn ($r) => [
            'id'          => $r->registration_id,
            'title'       => Str::limit($r->approved_title ?? $r->proposed_title, 80),
            'theme'       => __('trms.opt.themes.' . $r->theme),
            'province'    => __('trms.opt.provinces.' . $r->province),
            'status'      => $r->review_status,          // ← must exist for badge
            'date'        => $r->created_at->format('Y-m-d'),
        ])->all();

        return view('website.trms.home', compact('kpis', 'recent'));
    }

    public function register(): View
    {
        return view('website.trms.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'              => ['required', 'string', 'max:150'],
            'academic_rank'          => ['required', 'in:' . implode(',', config('trms.options.ranks'))],
            'qualification'          => ['required', 'in:' . implode(',', config('trms.options.qualifications'))],
            'email'                  => ['required', 'email', 'max:150'],
            'mobile'                 => ['required', 'string', 'max:40'],
            'country'                => ['required', 'in:' . implode(',', array_keys(config('countries.list')))],
            'province'               => ['required', 'in:' . implode(',', config('trms.options.provinces'))],
            'region'                 => ['nullable', 'string', 'max:100'],
            'designation'            => ['nullable', 'string', 'max:100'],
            'department'             => ['required', 'string', 'max:100'],

            'institution_category'   => ['required', 'in:' . implode(',', config('trms.options.institution_categories'))],
            'institution_name'       => ['required', 'string', 'max:200'],
            'institution_ownership'  => ['required', 'in:' . implode(',', config('trms.options.ownership'))],
            'institution_country'    => ['required', 'in:' . implode(',', array_keys(config('countries.list')))],
            'institution_province'   => ['nullable', 'in:' . implode(',', config('trms.options.provinces'))],
            'faculty'                => ['nullable', 'string', 'max:150'],

            'title'                  => ['required', 'string', 'max:300'],
            'title_language'         => ['required', 'in:' . implode(',', config('trms.options.title_languages'))],
            'theme'                  => ['required', 'in:' . implode(',', config('trms.options.themes'))],
            'subtheme'               => ['required', 'in:' . implode(',', config('trms.options.subthemes'))],
            'category'               => ['required', 'in:' . implode(',', config('trms.options.categories'))],
            'authors'                => ['required', 'integer', 'min:1', 'max:20'],
            'coauthor_names'         => ['nullable', 'string', 'max:500'],
            'coauthor_institutions'  => ['nullable', 'string', 'max:500'],
            'keywords'               => ['required', 'string', 'max:300'],
            // 'rationale'              => ['required', 'string', 'max:2000'],

            'maqasid'                => ['nullable', 'array'],
            'maqasid.*'              => ['in:' . implode(',', config('trms.options.maqasid'))],

            'declarations'           => ['required', 'array', 'size:5'],
            'declarations.*'         => ['in:decl_accurate,decl_title,decl_acceptance,decl_revision,decl_consent'],
        ]);

        $data = [
            'full_name' => $validated['full_name'],
            'academic_rank' => $validated['academic_rank'],
            'qualification' => $validated['qualification'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'country' => $validated['country'],
            'province' => $validated['province'],
            'region' => $validated['region'] ?? null,
            'designation' => $validated['designation'] ?? null,
            'department' => $validated['department'],

            'institution_category' => $validated['institution_category'],
            'institution_name' => $validated['institution_name'],
            'institution_ownership' => $validated['institution_ownership'],
            'institution_country' => $validated['institution_country'],
            'institution_province' => $validated['institution_province'] ?? null,
            'faculty' => $validated['faculty'] ?? null,

            'proposed_title' => $validated['title'],
            'title_language' => $validated['title_language'],
            'theme' => $validated['theme'],
            'subtheme' => $validated['subtheme'],
            'category' => $validated['category'],
            'number_of_authors' => $validated['authors'],
            'coauthor_names' => $validated['coauthor_names'] ?? null,
            'coauthor_institutions' => $validated['coauthor_institutions'] ?? null,
            'keywords' => $validated['keywords'],
            'rationale' => 'NULL', // $validated['rationale'],

            'maqasid_din'  => in_array('DIN',  $validated['maqasid'] ?? [], true),
            'maqasid_nafs' => in_array('NAFS', $validated['maqasid'] ?? [], true),
            'maqasid_aql'  => in_array('AQL',  $validated['maqasid'] ?? [], true),
            'maqasid_nasl' => in_array('NASL', $validated['maqasid'] ?? [], true),
            'maqasid_mal'  => in_array('MAL',  $validated['maqasid'] ?? [], true),

            'decl_accurate'   => in_array('decl_accurate',   $validated['declarations'], true),
            'decl_title'      => in_array('decl_title',      $validated['declarations'], true),
            'decl_acceptance' => in_array('decl_acceptance', $validated['declarations'], true),
            'decl_revision'   => in_array('decl_revision',   $validated['declarations'], true),
            'decl_consent'    => in_array('decl_consent',    $validated['declarations'], true),

            'review_status' => 'Submitted',
            'interface_language' => app()->getLocale(),
        ];

        $maxAttempts = 3;
        $attempt = 0;

        while (true) {
            try {
                $registrationId = DB::transaction(function () use ($data) {
                    $year = now()->format('Y');
                    $prefix = "TRMS-{$year}-";

                    $last = TrmsRegistration::where('registration_id', 'like', $prefix . '%')
                        ->orderByDesc('registration_id')
                        ->lockForUpdate()
                        ->first();

                    $next = $last ? ((int) substr($last->registration_id, -6)) + 1 : 1;
                    $data['registration_id'] = $prefix . str_pad($next, 6, '0', STR_PAD_LEFT);

                    TrmsRegistration::create($data);
                    return $data['registration_id'];
                });

                return redirect()
                    ->route('trms.register')
                    ->with('registration_success', $registrationId);
            } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                if (++$attempt >= $maxAttempts) throw $e;
            }
        }
    }

        public function find(Request $request): View
    {
        $q = trim($request->string('q')->toString());

        $query = TrmsRegistration::query()->latest();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('proposed_title', 'like', "%{$q}%")
                  ->orWhere('approved_title', 'like', "%{$q}%")
                  ->orWhere('revised_title', 'like', "%{$q}%")
                  ->orWhere('keywords', 'like', "%{$q}%")
                  ->orWhere('registration_id', 'like', "%{$q}%");
            });
        }

        $results = $query->paginate(10)->withQueryString()->through(fn ($r) => [
            'id'          => $r->registration_id,
            'title'       => Str::limit($r->approved_title ?? $r->revised_title ?? $r->proposed_title, 90),
            'researcher'  => $r->full_name,
            'institution' => $r->institution_name,
            'theme'       => __('trms.opt.themes.' . $r->theme),
            'status'      => $r->review_status,
        ]);

        return view('website.trms.find', compact('results', 'q'));
    }

    public function status(Request $request): View
    {
        $ref = trim($request->string('ref')->toString());
        $email = trim($request->string('email')->toString());

        $record = null;
        $notFound = false;
        $needsEmail = false;

        if ($ref !== '') {
            if ($email === '') {
                $needsEmail = true;
            } else {
                $record = TrmsRegistration::where('registration_id', $ref)
                    ->where('email', $email)
                    ->first();
                if (! $record) $notFound = true;
            }
        }

        $recent = TrmsRegistration::latest()->limit(10)->get();

        return view('website.trms.status', compact('ref', 'email', 'record', 'notFound', 'needsEmail', 'recent'));
    }

        public function province(Request $request): View
    {
        $rows = TrmsRegistration::query()
            ->select('province', DB::raw('COUNT(*) as registrations'))
            ->groupBy('province')
            ->orderByDesc('registrations')
            ->get()
            ->map(fn ($r) => [
                'code'          => $r->province,
                'name'          => __('trms.opt.provinces.' . $r->province),
                'registrations' => $r->registrations,
                'researchers'   => $r->registrations,
                'approved'      => TrmsRegistration::where('province', $r->province)->where('review_status', 'Approved')->count(),
                'pending'       => TrmsRegistration::where('province', $r->province)->whereIn('review_status', ['Submitted','Under Initial Screening','Under Technical Review','Revision Required','Revised Title Received'])->count(),
                'institutions'  => TrmsRegistration::where('province', $r->province)->distinct('institution_name')->count('institution_name'),
                'share'         => 0,
            ])
            ->values()
            ->all();

        $total = array_sum(array_column($rows, 'registrations')) ?: 1;
        foreach ($rows as $i => &$r) {
            $r['share'] = round($r['registrations'] / $total * 100, 1);
            $r['rank']  = $i + 1;
        }
        unset($r);

        // Chart data (all rows — not paginated)
        $top = array_slice($rows, 0, 10);
        $chart = [
            'labels'   => array_column($top, 'name'),
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => array_column($top, 'registrations'),
            ]],
        ];

        // Share chart (top 6 + Other)
        $top6        = array_slice($rows, 0, 6);
        $rest        = array_sum(array_column(array_slice($rows, 6), 'registrations'));
        $shareLabels = array_column($top6, 'name');
        $shareValues = array_column($top6, 'registrations');
        if ($rest > 0) {
            $shareLabels[] = __('trms.analysis.other');
            $shareValues[] = $rest;
        }
        $shareChart = [
            'labels'   => $shareLabels,
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => $shareValues,
            ]],
        ];

        return view('website.trms.province', [
            'rows'       => $this->paginate($rows, $request),
            'chart'      => $chart,
            'shareChart' => $shareChart,
        ]);
    }

    public function academic(Request $request): View
    {
        $ranks = $this->groupBy('academic_rank', 'ranks');
        $quals = $this->groupBy('qualification', 'qualifications');

        $ranksChart = [
            'labels'   => array_column($ranks, 'name'),
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => array_column($ranks, 'registrations'),
            ]],
        ];
        $qualsChart = [
            'labels'   => array_column($quals, 'name'),
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => array_column($quals, 'registrations'),
            ]],
        ];

        return view('website.trms.academic', [
            'ranks'          => $this->paginate($ranks, $request, 'ranks_page'),
            'qualifications' => $this->paginate($quals, $request, 'quals_page'),
            'ranksChart'     => $ranksChart,
            'qualsChart'     => $qualsChart,
        ]);
    }

    public function institutional(Request $request): View
    {
        $categories = $this->groupBy('institution_category', 'institution_categories');
        $ownership  = $this->groupBy('institution_ownership', 'ownership');

        $catChart = [
            'labels'   => array_column($categories, 'name'),
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => array_column($categories, 'registrations'),
            ]],
        ];
        $ownChart = [
            'labels'   => array_column($ownership, 'name'),
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => array_column($ownership, 'registrations'),
            ]],
        ];

        return view('website.trms.institutional', [
            'categories' => $this->paginate($categories, $request, 'categories_page'),
            'ownership'  => $this->paginate($ownership, $request, 'ownership_page'),
            'catChart'   => $catChart,
            'ownChart'   => $ownChart,
        ]);
    }

    public function thematic(Request $request): View
    {
        $themes     = $this->groupBy('theme', 'themes');
        $subthemes  = $this->groupBy('subtheme', 'subthemes');
        $languages  = $this->groupBy('title_language', 'title_languages');
        $categories = $this->groupBy('category', 'categories');

        $themesChart = [
            'labels'   => array_column($themes, 'name'),
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => array_column($themes, 'registrations'),
            ]],
        ];

        $maqasid = [
            'DIN'  => TrmsRegistration::where('maqasid_din', true)->count(),
            'NAFS' => TrmsRegistration::where('maqasid_nafs', true)->count(),
            'AQL'  => TrmsRegistration::where('maqasid_aql', true)->count(),
            'NASL' => TrmsRegistration::where('maqasid_nasl', true)->count(),
            'MAL'  => TrmsRegistration::where('maqasid_mal', true)->count(),
        ];
        $maqasidChart = [
            'labels' => [
                __('trms.opt.maqasid.DIN'),
                __('trms.opt.maqasid.NAFS'),
                __('trms.opt.maqasid.AQL'),
                __('trms.opt.maqasid.NASL'),
                __('trms.opt.maqasid.MAL'),
            ],
            'datasets' => [[
                'label' => __('trms.analysis.registrations'),
                'data'  => array_values($maqasid),
            ]],
        ];

        return view('website.trms.thematic', [
            'themes'       => $this->paginate($themes, $request, 'themes_page'),
            'subthemes'    => $this->paginate($subthemes, $request, 'subthemes_page'),
            'languages'    => $languages,
            'categories'   => $categories,
            'themesChart'  => $themesChart,
            'maqasidChart' => $maqasidChart,
        ]);
    }

//Helper

    private function groupBy(string $column, string $labelGroup): array
    {
        $total = TrmsRegistration::count() ?: 1;

        return TrmsRegistration::query()
            ->select($column . ' as code', DB::raw('COUNT(*) as registrations'))
            ->groupBy($column)
            ->orderByDesc('registrations')
            ->get()
            ->map(fn ($r) => [
                'code' => $r->code,
                'name' => __('trms.opt.' . $labelGroup . '.' . $r->code),
                'registrations' => $r->registrations,
                'share' => round($r->registrations / $total * 100, 1),
                'researchers' => $r->registrations,
                'approved' => TrmsRegistration::where($column, $r->code)->where('review_status', 'Approved')->count(),
            ])
            ->all();
    }

    private function paginate(array $items, Request $request, string $pageName = 'page'): \Illuminate\Pagination\LengthAwarePaginator
    {
        $perPage = 10;
        $total = count($items);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $request->query($pageName, 1), $lastPage));
        $slice = array_slice($items, ($page - 1) * $perPage, $perPage);

        return new \Illuminate\Pagination\LengthAwarePaginator($slice, $total, $perPage, $page, [
            'path' => $request->url(),
            'pageName' => $pageName,
        ]);
    }
}