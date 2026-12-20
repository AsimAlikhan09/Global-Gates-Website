<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ServiceService;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private ServiceService $services) {}

    public function index(): View
    {
        return view('public.services.index', ['services' => $this->services->catalogue()]);
    }

    public function show(string $slug): View
    {
        return view('public.services.show', ['service' => $this->services->show($slug)]);
    }
}
