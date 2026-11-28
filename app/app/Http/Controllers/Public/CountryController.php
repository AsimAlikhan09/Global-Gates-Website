<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Services\CountryService;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function __construct(private CountryService $countries) {}

    public function __invoke(Country $country): View
    {
        return view('public.country', [
            'country' => $this->countries->show($country),
        ]);
    }
}
