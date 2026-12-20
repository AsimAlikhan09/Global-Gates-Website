<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function privacy(): View
    {
        return view('public.legal', ['section' => 'privacy']);
    }

    public function terms(): View
    {
        return view('public.legal', ['section' => 'terms']);
    }

    public function disclaimer(): View
    {
        return view('public.legal', ['section' => 'disclaimer']);
    }
}
