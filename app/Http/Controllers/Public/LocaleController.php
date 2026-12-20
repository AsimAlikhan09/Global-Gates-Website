<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function __invoke(string $locale): RedirectResponse
    {
        if (in_array($locale, ['en', 'ur'], true)) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }
}
