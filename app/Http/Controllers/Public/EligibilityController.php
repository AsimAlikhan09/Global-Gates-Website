<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEligibilityRequest;
use App\Models\Lead;
use App\Models\Program;
use App\Services\EligibilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class EligibilityController extends Controller
{
    public function __construct(private EligibilityService $eligibility) {}

    public function create(Program $program): View
    {
        return view('public.eligibility.create', [
            'program' => $program->load('country:id,name,slug,flag'),
            'form' => $this->eligibility->formFor($program),
        ]);
    }

    public function store(StoreEligibilityRequest $request, Program $program): RedirectResponse
    {
        $lead = $this->eligibility->evaluate($request, $this->eligibility->formFor($program));

        return redirect()->to(
            URL::signedRoute('eligibility.result', ['program' => $program->slug, 'lead' => $lead->id])
        );
    }

    public function result(Program $program, Lead $lead): View
    {
        return view('public.eligibility.result', [
            'program' => $program,
            'lead' => $lead,
            'form' => $this->eligibility->formAnswered($program, $lead),
        ]);
    }
}
