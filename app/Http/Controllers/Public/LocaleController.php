<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * Keeps older language links working now that Urdu lives under /ur.
 */
class LocaleController extends Controller
{
    public function __invoke(string $locale): RedirectResponse
    {
        return redirect()->to(request()->attributes->get('site_root').($locale === 'ur' ? '/ur' : '/'));
    }
}
