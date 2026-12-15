<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\ProposedTitle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProposedTitleController extends Controller
{
    public function index(Request $request): View
    {
        $faculties = Faculty::withCount('titles')
            ->orderBy('name_en')
            ->get();

        $facultyId = $request->integer('faculty_id') ?: null;

        $titles = ProposedTitle::query()
            ->when($facultyId, fn ($q) => $q->where('faculty_id', $facultyId))
            ->orderBy('id')
            ->paginate(30)
            ->withQueryString();

        return view('website.trms.proposed-titles', compact('faculties', 'titles', 'facultyId'));
    }
}