<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CountryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private CountryService $countries) {}

    public function __invoke(Request $request): View
    {
        return view('public.home', [
            'countries' => $this->countries->index((int) $request->integer('per_page', 8)),
        ]);
    }
}
