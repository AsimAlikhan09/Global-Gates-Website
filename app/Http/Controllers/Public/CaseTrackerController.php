<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendCaseOtpRequest;
use App\Http\Requests\VerifyCaseOtpRequest;
use App\Models\CaseFile;
use App\Services\CaseTrackerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaseTrackerController extends Controller
{
    public function __construct(private CaseTrackerService $tracker) {}

    public function index(): View
    {
        return view('public.tracker.index');
    }

    public function sendOtp(SendCaseOtpRequest $request): RedirectResponse
    {
        $this->tracker->requestOtp($request);

        $request->session()->put('tracker.pending', [
            'case_code' => $request->validated('case_code'),
            'phone' => $request->validated('phone'),
        ]);

        return back()
            ->with('otp_sent', true)
            ->with('status', 'If those details match a case, a 6-digit code is on its way. It expires in 5 minutes.');
    }

    public function verify(VerifyCaseOtpRequest $request): RedirectResponse
    {
        $caseFile = $this->tracker->verifyOtp($request);

        if ($caseFile === null) {
            return back()
                ->with('otp_sent', true)
                ->withErrors(['code' => 'That code is invalid or has expired. Please request a new one.']);
        }

        $request->session()->forget('tracker.pending');
        $request->session()->put('tracker.case_id', $caseFile->id);

        return redirect()->route('tracker.show');
    }

    public function show(Request $request): View|RedirectResponse
    {
        $caseId = $request->session()->get('tracker.case_id');

        if ($caseId === null) {
            return redirect()->route('tracker.index');
        }

        return view('public.tracker.show', [
            'caseFile' => $this->tracker->timeline(CaseFile::query()->findOrFail($caseId)),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['tracker.case_id', 'tracker.pending']);

        return redirect()->route('tracker.index')->with('status', 'You have signed out of the case tracker.');
    }
}
