<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Services\ProgramService;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function __construct(private ProgramService $programs) {}

    public function __invoke(Program $program): View
    {
        return view('public.program', [
            'program' => $this->programs->show($program),
        ]);
    }
}
