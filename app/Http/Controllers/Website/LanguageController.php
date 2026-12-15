<?php
namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, config('app.supported_locales', [])), 404);

        session(['locale' => $locale]);
        app()->setLocale($locale);

        return redirect()->back(fallback: route('trms.home'));
    }
}