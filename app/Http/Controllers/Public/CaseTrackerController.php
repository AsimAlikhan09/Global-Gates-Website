<?php

namespace App\Http\Controllers\Public;

use App\Helpers\ResponseHelper;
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
            ->with('status', __('site.tracker_status_sent'));
    }

    public function verify(VerifyCaseOtpRequest $request): RedirectResponse
    {
        $caseFile = $this->tracker->verifyOtp($request);

        if ($caseFile === null) {
            return back()
                ->with('otp_sent', true)
                ->withErrors(['code' => __('site.tracker_code_invalid')]);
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

        $caseFile = $this->tracker->timeline(CaseFile::query()->findOrFail($caseId));

        return view('public.tracker.show', [
            'caseFile' => $caseFile,
            'stages' => $this->tracker->stages($caseFile),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['tracker.case_id', 'tracker.pending']);

        return ResponseHelper::redirect('tracker.index', __('site.tracker_signed_out'));
    }
}
